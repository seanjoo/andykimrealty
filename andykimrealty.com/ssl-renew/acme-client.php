<?php
/**
 * Minimal ACME v2 client for Let's Encrypt.
 * Implements HTTP-01 challenge for domain validation.
 * Pure PHP — no certbot or acme.sh needed.
 */

class AcmeClient
{
    private string $directoryUrl;
    private string $accountEmail;
    private string $dataDir;
    private ?string $accountKeyPath = null;
    private array $directory = [];
    private ?string $nonce = null;
    private ?string $accountUrl = null;
    private array $log = [];

    public function __construct(string $directoryUrl, string $accountEmail, string $dataDir)
    {
        $this->directoryUrl = $directoryUrl;
        $this->accountEmail = $accountEmail;
        $this->dataDir = $dataDir;
        $this->accountKeyPath = $dataDir . '/account.key';

        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0700, true);
        }
    }

    public function getLog(): array
    {
        return $this->log;
    }

    private function log(string $msg): void
    {
        $this->log[] = date('Y-m-d H:i:s') . ' ' . $msg;
    }

    /**
     * Request a certificate for the given domains.
     * Returns ['cert' => ..., 'key' => ..., 'chain' => ..., 'fullchain' => ...] on success.
     */
    public function requestCertificate(array $domains, string $webroot): array
    {
        $this->log("Starting certificate request for: " . implode(', ', $domains));

        // 1. Load ACME directory
        $this->loadDirectory();

        // 2. Ensure we have an account key
        $this->ensureAccountKey();

        // 3. Register/find account
        $this->registerAccount();

        // 4. Create order
        $order = $this->createOrder($domains);
        $this->log("Order created: " . ($order['status'] ?? 'unknown'));

        // 5. Process authorizations (HTTP-01 challenges)
        foreach ($order['authorizations'] as $authzUrl) {
            $this->processAuthorization($authzUrl, $webroot);
        }

        // 6. Generate domain key + CSR
        $domainKey = $this->generateDomainKey($domains[0]);
        $csr = $this->generateCSR($domains, $domainKey);

        // 7. Finalize order
        $this->log("Finalizing order...");
        $finalizeResponse = $this->signedRequest($order['finalize'], ['csr' => $this->base64url($csr)]);

        // 8. Wait for cert to be ready
        $orderUrl = $finalizeResponse['headers']['location'] ?? $order['url'] ?? '';
        $cert = $this->waitForCertificate($orderUrl, $finalizeResponse);

        // 9. Download certificate
        $certPem = $this->downloadCertificate($cert['certificate']);

        // 10. Split cert and chain
        $certs = $this->splitCertChain($certPem);

        $this->log("Certificate obtained successfully!");

        return [
            'cert'      => $certs['cert'],
            'chain'     => $certs['chain'],
            'fullchain' => $certPem,
            'key'       => $domainKey,
        ];
    }

    private function loadDirectory(): void
    {
        $this->log("Loading ACME directory from {$this->directoryUrl}");
        $response = $this->httpGet($this->directoryUrl);
        $this->directory = json_decode($response['body'], true);
        $this->nonce = $response['headers']['replay-nonce'] ?? null;
    }

    private function ensureAccountKey(): void
    {
        if (file_exists($this->accountKeyPath)) {
            $this->log("Using existing account key");
            return;
        }

        $this->log("Generating new account key...");
        $config = ['private_key_bits' => 4096, 'private_key_type' => OPENSSL_KEYTYPE_RSA];
        $key = openssl_pkey_new($config);
        openssl_pkey_export($key, $pem);
        file_put_contents($this->accountKeyPath, $pem);
        chmod($this->accountKeyPath, 0600);
    }

    private function registerAccount(): void
    {
        $this->log("Registering/finding ACME account for {$this->accountEmail}");
        $response = $this->signedRequest($this->directory['newAccount'], [
            'termsOfServiceAgreed' => true,
            'contact' => ['mailto:' . $this->accountEmail],
        ], true);

        $this->accountUrl = $response['headers']['location'] ?? null;
        $this->log("Account URL: {$this->accountUrl}");
    }

    private function createOrder(array $domains): array
    {
        $identifiers = array_map(fn($d) => ['type' => 'dns', 'value' => $d], $domains);
        $response = $this->signedRequest($this->directory['newOrder'], [
            'identifiers' => $identifiers,
        ]);

        $orderUrl = $response['headers']['location'] ?? '';
        $body = $response['body'];
        $body['url'] = $orderUrl;
        return $body;
    }

    private function processAuthorization(string $authzUrl, string $webroot): void
    {
        $authz = $this->signedRequest($authzUrl, null);
        $domain = $authz['body']['identifier']['value'];
        $this->log("Processing authorization for {$domain}");

        // Find HTTP-01 challenge
        $challenge = null;
        foreach ($authz['body']['challenges'] as $ch) {
            if ($ch['type'] === 'http-01') {
                $challenge = $ch;
                break;
            }
        }

        if (!$challenge) {
            throw new RuntimeException("No HTTP-01 challenge found for {$domain}");
        }

        if ($challenge['status'] === 'valid') {
            $this->log("Challenge already valid for {$domain}");
            return;
        }

        // Create challenge response
        $accountKey = openssl_pkey_get_private(file_get_contents($this->accountKeyPath));
        $details = openssl_pkey_get_details($accountKey);
        $thumbprint = $this->base64url(hash('sha256', json_encode([
            'e'   => $this->base64url($details['rsa']['e']),
            'kty' => 'RSA',
            'n'   => $this->base64url($details['rsa']['n']),
        ]), true));

        $token = $challenge['token'];
        $keyAuth = $token . '.' . $thumbprint;

        // Write challenge file
        $challengeDir = $webroot . '/.well-known/acme-challenge';
        if (!is_dir($challengeDir)) {
            mkdir($challengeDir, 0755, true);
        }
        file_put_contents($challengeDir . '/' . $token, $keyAuth);
        $this->log("Challenge file written: {$challengeDir}/{$token}");

        // Verify challenge is accessible
        $checkUrl = "http://{$domain}/.well-known/acme-challenge/{$token}";
        $check = $this->httpGet($checkUrl);
        if (trim($check['body']) !== $keyAuth) {
            $this->log("WARNING: Challenge verification mismatch for {$domain}");
        }

        // Notify ACME server
        $this->signedRequest($challenge['url'], (object)[]);

        // Poll for valid status
        $this->log("Waiting for challenge validation...");
        for ($i = 0; $i < 30; $i++) {
            sleep(2);
            $check = $this->signedRequest($authzUrl, null);
            $status = $check['body']['status'] ?? 'unknown';
            if ($status === 'valid') {
                $this->log("Challenge valid for {$domain}");
                break;
            }
            if ($status === 'invalid') {
                // Clean up challenge file
                @unlink($challengeDir . '/' . $token);
                throw new RuntimeException("Challenge failed for {$domain}: " . json_encode($check['body']));
            }
        }

        // Clean up challenge file
        @unlink($challengeDir . '/' . $token);
    }

    private function generateDomainKey(string $domain): string
    {
        $this->log("Generating domain key for {$domain}");
        $config = ['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA];
        $key = openssl_pkey_new($config);
        openssl_pkey_export($key, $pem);
        return $pem;
    }

    private function generateCSR(array $domains, string $keyPem): string
    {
        $this->log("Generating CSR for: " . implode(', ', $domains));

        $san = implode(',', array_map(fn($d) => "DNS:{$d}", $domains));
        $tmpConf = tempnam(sys_get_temp_dir(), 'csr');
        file_put_contents($tmpConf, "
[req]
default_bits = 2048
distinguished_name = req_distinguished_name
req_extensions = v3_req
[req_distinguished_name]
CN = {$domains[0]}
[v3_req]
subjectAltName = {$san}
");

        $key = openssl_pkey_get_private($keyPem);
        $csr = openssl_csr_new(
            ['commonName' => $domains[0]],
            $key,
            ['config' => $tmpConf, 'req_extensions' => 'v3_req', 'digest_alg' => 'sha256']
        );
        openssl_csr_export($csr, $csrPem);
        @unlink($tmpConf);

        // Convert PEM CSR to DER
        $csrDer = base64_decode(str_replace(
            ['-----BEGIN CERTIFICATE REQUEST-----', '-----END CERTIFICATE REQUEST-----', "\n", "\r"],
            '',
            $csrPem
        ));

        return $csrDer;
    }

    private function waitForCertificate(string $orderUrl, array $initialResponse): array
    {
        $body = $initialResponse['body'];

        for ($i = 0; $i < 30; $i++) {
            if (($body['status'] ?? '') === 'valid' && !empty($body['certificate'])) {
                return $body;
            }
            if (($body['status'] ?? '') === 'invalid') {
                throw new RuntimeException("Order failed: " . json_encode($body));
            }
            sleep(2);
            $response = $this->signedRequest($orderUrl, null);
            $body = $response['body'];
        }

        throw new RuntimeException("Timed out waiting for certificate");
    }

    private function downloadCertificate(string $certUrl): string
    {
        $this->log("Downloading certificate from {$certUrl}");
        $response = $this->signedRequest($certUrl, null);
        // Certificate endpoint returns PEM directly, not JSON
        if (is_array($response['body'])) {
            throw new RuntimeException("Unexpected JSON response when downloading cert");
        }
        return $response['raw_body'];
    }

    private function splitCertChain(string $fullchain): array
    {
        $certs = [];
        preg_match_all('/-----BEGIN CERTIFICATE-----.*?-----END CERTIFICATE-----/s', $fullchain, $matches);
        foreach ($matches[0] as $cert) {
            $certs[] = $cert;
        }

        return [
            'cert'  => $certs[0] ?? '',
            'chain' => implode("\n", array_slice($certs, 1)),
        ];
    }

    // ── HTTP + JWS helpers ──

    private function signedRequest(string $url, $payload, bool $useJwk = false): array
    {
        if (!$this->nonce) {
            $this->getNonce();
        }

        $accountKey = openssl_pkey_get_private(file_get_contents($this->accountKeyPath));
        $details = openssl_pkey_get_details($accountKey);

        $header = ['alg' => 'RS256', 'nonce' => $this->nonce, 'url' => $url];
        if ($useJwk) {
            $header['jwk'] = [
                'kty' => 'RSA',
                'n'   => $this->base64url($details['rsa']['n']),
                'e'   => $this->base64url($details['rsa']['e']),
            ];
        } else {
            $header['kid'] = $this->accountUrl;
        }

        $protected = $this->base64url(json_encode($header));

        if ($payload === null) {
            $payloadEncoded = '';  // POST-as-GET
        } else {
            $payloadEncoded = $this->base64url(json_encode($payload));
        }

        openssl_sign($protected . '.' . $payloadEncoded, $signature, $accountKey, OPENSSL_ALGO_SHA256);

        $jws = json_encode([
            'protected' => $protected,
            'payload'   => $payloadEncoded,
            'signature' => $this->base64url($signature),
        ]);

        $response = $this->httpPost($url, $jws);
        $this->nonce = $response['headers']['replay-nonce'] ?? null;

        return $response;
    }

    private function getNonce(): void
    {
        $response = $this->httpHead($this->directory['newNonce']);
        $this->nonce = $response['headers']['replay-nonce'] ?? null;
    }

    private function httpGet(string $url): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER         => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 30,
        ]);
        $response = curl_exec($ch);
        $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        curl_close($ch);

        return [
            'headers' => $this->parseHeaders(substr($response, 0, $headerSize)),
            'body'    => substr($response, $headerSize),
        ];
    }

    private function httpHead(string $url): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER         => true,
            CURLOPT_NOBODY         => true,
            CURLOPT_TIMEOUT        => 30,
        ]);
        $response = curl_exec($ch);
        curl_close($ch);

        return ['headers' => $this->parseHeaders($response)];
    }

    private function httpPost(string $url, string $body): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER         => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $body,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/jose+json'],
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 30,
        ]);
        $response = curl_exec($ch);
        $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        curl_close($ch);

        $rawBody = substr($response, $headerSize);
        $decoded = json_decode($rawBody, true);

        return [
            'headers'  => $this->parseHeaders(substr($response, 0, $headerSize)),
            'body'     => $decoded ?? $rawBody,
            'raw_body' => $rawBody,
        ];
    }

    private function parseHeaders(string $headerStr): array
    {
        $headers = [];
        foreach (explode("\r\n", $headerStr) as $line) {
            if (strpos($line, ':') !== false) {
                [$key, $value] = explode(':', $line, 2);
                $headers[strtolower(trim($key))] = trim($value);
            }
        }
        return $headers;
    }

    private function base64url($data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
