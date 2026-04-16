<?php
/**
 * One-time installer: encrypts and stores the cPanel API token.
 * Run once, then delete this file.
 *
 * Usage: php install.php --token=YOUR_API_TOKEN
 *    or: http://domain/ssl-renew/install.php?key=RENEWAL_SECRET&token=YOUR_TOKEN
 */

require_once __DIR__ . '/config.php';

// Auth check
$key = $_GET['key'] ?? ($argv[2] ?? '');
if (php_sapi_name() !== 'cli') {
    if (!isset($_GET['key']) || $_GET['key'] !== RENEWAL_SECRET) {
        http_response_code(403);
        die('Forbidden');
    }
    $token = $_GET['token'] ?? '';
} else {
    // CLI: parse --token=VALUE
    $token = '';
    foreach ($argv as $arg) {
        if (strpos($arg, '--token=') === 0) {
            $token = substr($arg, 8);
        }
    }
}

if (empty($token)) {
    die("Usage: php install.php --token=YOUR_CPANEL_API_TOKEN\n");
}

// Create data directory
$dataDir = DATA_DIR;
if (!is_dir($dataDir)) {
    mkdir($dataDir, 0700, true);
}

// Generate encryption key from server-specific values
$encryptionKey = hash('sha256', CPANEL_USER . ':' . __DIR__ . ':' . php_uname('n'), true);

// Encrypt the API token
$iv = random_bytes(16);
$encrypted = openssl_encrypt($token, 'aes-256-cbc', $encryptionKey, OPENSSL_RAW_DATA, $iv);
$stored = base64_encode($iv . $encrypted);

// Save to file (not in config.php — separate protected file)
file_put_contents($dataDir . '/api_token.enc', $stored);
chmod($dataDir . '/api_token.enc', 0600);

// Write .htaccess to protect data directory
file_put_contents($dataDir . '/.htaccess', "Deny from all\n");

echo "API token encrypted and stored successfully.\n";
echo "Token file: {$dataDir}/api_token.enc\n";
echo "DELETE THIS INSTALL FILE NOW: rm install.php\n";
