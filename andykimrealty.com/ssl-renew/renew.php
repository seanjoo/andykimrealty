<?php
/**
 * SSL Certificate Auto-Renewal Script
 *
 * Checks cert expiry for all configured domains.
 * Renews via Let's Encrypt ACME v2 if expiring within threshold.
 * Installs new certs via cPanel UAPI.
 * Sends email notification with results.
 *
 * Usage:
 *   Cron:  /usr/local/bin/php /home/USER/public_html/ssl-renew/renew.php --key=SECRET
 *   Web:   https://andykimrealty.com/ssl-renew/renew.php?key=SECRET
 *   Force: Add --force or &force=1 to renew even if not expiring
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/acme-client.php';

// ── Auth ──
$isCli = php_sapi_name() === 'cli';
$key = '';
$force = false;

if ($isCli) {
    foreach ($argv ?? [] as $arg) {
        if (strpos($arg, '--key=') === 0) $key = substr($arg, 6);
        if ($arg === '--force') $force = true;
    }
} else {
    $key = $_GET['key'] ?? '';
    $force = isset($_GET['force']);
    header('Content-Type: text/plain');
}

if ($key !== RENEWAL_SECRET) {
    http_response_code(403);
    die("Forbidden\n");
}

// ── Decrypt API token ──
function decryptApiToken(): string {
    $tokenFile = DATA_DIR . '/api_token.enc';
    if (!file_exists($tokenFile)) {
        throw new RuntimeException("API token not found. Run install.php first.");
    }
    $stored = base64_decode(file_get_contents($tokenFile));
    $iv = substr($stored, 0, 16);
    $encrypted = substr($stored, 16);
    $encryptionKey = hash('sha256', CPANEL_USER . ':' . __DIR__ . ':' . php_uname('n'), true);
    $token = openssl_decrypt($encrypted, 'aes-256-cbc', $encryptionKey, OPENSSL_RAW_DATA, $iv);
    if ($token === false) {
        throw new RuntimeException("Failed to decrypt API token.");
    }
    return $token;
}

// ── Check cert expiry ──
function getCertExpiry(string $domain): ?int {
    $context = stream_context_create(['ssl' => [
        'capture_peer_cert' => true,
        'verify_peer'       => false,
        'verify_peer_name'  => false,
    ]]);

    $client = @stream_socket_client(
        "ssl://{$domain}:443",
        $errno, $errstr, 10,
        STREAM_CLIENT_CONNECT,
        $context
    );

    if (!$client) return null;

    $params = stream_context_get_params($client);
    $cert = $params['options']['ssl']['peer_certificate'] ?? null;
    fclose($client);

    if (!$cert) return null;

    $info = openssl_x509_parse($cert);
    return $info['validTo_time_t'] ?? null;
}

// ── Install cert via cPanel UAPI ──
function installCert(string $domain, string $cert, string $key, string $cabundle, string $apiToken): array {
    $url = "https://" . CPANEL_HOST . ":" . CPANEL_PORT . "/execute/SSL/install_ssl";

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_HTTPHEADER     => [
            'Authorization: cpanel ' . CPANEL_USER . ':' . $apiToken,
        ],
        CURLOPT_POSTFIELDS     => http_build_query([
            'domain'   => $domain,
            'cert'     => $cert,
            'key'      => $key,
            'cabundle' => $cabundle,
        ]),
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        return ['success' => false, 'error' => "cURL error: {$error}"];
    }

    $decoded = json_decode($response, true);

    if ($httpCode !== 200 || empty($decoded['status'])) {
        return [
            'success' => false,
            'error'   => "HTTP {$httpCode}: " . ($decoded['errors'][0] ?? $response),
        ];
    }

    return ['success' => true];
}

// ── Main ──
$results = [];
$hasError = false;
$startTime = date('Y-m-d H:i:s');

output("=== SSL Auto-Renewal Started: {$startTime} ===\n");

try {
    $apiToken = decryptApiToken();
    output("API token decrypted OK\n");
} catch (RuntimeException $e) {
    output("FATAL: " . $e->getMessage() . "\n");
    sendNotification(false, ["FATAL: " . $e->getMessage()], $results);
    exit(1);
}

foreach (SSL_DOMAINS as $domainConfig) {
    $primaryDomain = $domainConfig['domain'];
    $allDomains = array_merge([$primaryDomain], $domainConfig['aliases']);
    $webroot = $domainConfig['webroot'];

    output("\n--- Processing: {$primaryDomain} ---\n");

    // Check current cert expiry
    $expiry = getCertExpiry($primaryDomain);
    if ($expiry) {
        $daysLeft = (int) (($expiry - time()) / 86400);
        $expiryDate = date('Y-m-d', $expiry);
        output("Current cert expires: {$expiryDate} ({$daysLeft} days left)\n");

        if ($daysLeft > RENEWAL_THRESHOLD_DAYS && !$force) {
            output("Skipping — still valid for {$daysLeft} days (threshold: " . RENEWAL_THRESHOLD_DAYS . ")\n");
            $results[] = [
                'domain'  => $primaryDomain,
                'action'  => 'skipped',
                'message' => "Valid for {$daysLeft} more days (expires {$expiryDate})",
            ];
            continue;
        }

        output("Cert needs renewal (within threshold or forced)\n");
    } else {
        output("No valid cert found — will issue new one\n");
    }

    // Request new certificate
    try {
        $acme = new AcmeClient(LE_DIRECTORY, LE_ACCOUNT_EMAIL, DATA_DIR);
        $certData = $acme->requestCertificate($allDomains, $webroot);

        // Log ACME progress
        foreach ($acme->getLog() as $logLine) {
            output("  [ACME] {$logLine}\n");
        }

        // Install for primary domain
        output("Installing cert for {$primaryDomain}...\n");
        $installResult = installCert($primaryDomain, $certData['cert'], $certData['key'], $certData['chain'], $apiToken);

        if ($installResult['success']) {
            output("SUCCESS: Cert installed for {$primaryDomain}\n");
            $results[] = [
                'domain'  => $primaryDomain,
                'action'  => 'renewed',
                'message' => 'Certificate renewed and installed successfully',
            ];
        } else {
            output("ERROR installing cert: " . $installResult['error'] . "\n");
            $hasError = true;
            $results[] = [
                'domain'  => $primaryDomain,
                'action'  => 'error',
                'message' => 'Cert generated but install failed: ' . $installResult['error'],
            ];

            // Save cert files as fallback for manual install
            $backupDir = DATA_DIR . '/backup-' . date('Y-m-d');
            if (!is_dir($backupDir)) mkdir($backupDir, 0700, true);
            file_put_contents($backupDir . '/' . $primaryDomain . '-cert.pem', $certData['cert']);
            file_put_contents($backupDir . '/' . $primaryDomain . '-key.pem', $certData['key']);
            file_put_contents($backupDir . '/' . $primaryDomain . '-chain.pem', $certData['chain']);
            output("Cert files saved to {$backupDir}/ for manual install\n");
        }

    } catch (Exception $e) {
        output("ERROR: " . $e->getMessage() . "\n");
        $hasError = true;
        $results[] = [
            'domain'  => $primaryDomain,
            'action'  => 'error',
            'message' => $e->getMessage(),
        ];
    }
}

output("\n=== Renewal Complete ===\n");

// Send notification
sendNotification(!$hasError, [], $results);

// ── Helpers ──

function output(string $msg): void {
    echo $msg;
}

function sendNotification(bool $success, array $errors, array $results): void {
    $subject = $success
        ? 'SSL Renewed Successfully - andykimrealty.com'
        : 'SSL RENEWAL ISSUE - andykimrealty.com';

    $body = "SSL Certificate Auto-Renewal Report\n";
    $body .= "Date: " . date('Y-m-d H:i:s') . "\n";
    $body .= str_repeat('=', 50) . "\n\n";

    foreach ($results as $r) {
        $status = strtoupper($r['action']);
        $body .= "[{$status}] {$r['domain']}\n";
        $body .= "  {$r['message']}\n\n";
    }

    if (!empty($errors)) {
        $body .= "ERRORS:\n";
        foreach ($errors as $err) {
            $body .= "  - {$err}\n";
        }
        $body .= "\n";
    }

    if (!$success) {
        $body .= "ACTION REQUIRED:\n";
        $body .= "  1. Check the error details above\n";
        $body .= "  2. If cert files were saved, install manually via cPanel > SSL/TLS\n";
        $body .= "  3. Or run the renewal again: https://andykimrealty.com/ssl-renew/renew.php?key=" . RENEWAL_SECRET . "&force=1\n";
    }

    $body .= str_repeat('=', 50) . "\n";
    $body .= "Automated by SSL Auto-Renewal Script\n";

    $headers = "From: " . NOTIFY_FROM . "\r\nContent-Type: text/plain; charset=UTF-8";
    mail(NOTIFY_EMAIL, $subject, $body, $headers);
}
