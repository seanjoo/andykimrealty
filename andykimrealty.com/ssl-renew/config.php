<?php
/**
 * SSL Auto-Renewal Configuration
 * API token is encrypted — decrypted at runtime using the server-specific key.
 */

// Server
define('CPANEL_HOST', '127.0.0.1');
define('CPANEL_PORT', 2083);
define('CPANEL_USER', 'h35ri44ukwsu');

// Encrypted API token (decrypted at runtime — never stored in plaintext)
// Encryption key is derived from server-specific values that only this server knows
define('CPANEL_TOKEN_ENCRYPTED', null); // Set during install via install.php

// Domains to manage SSL for
define('SSL_DOMAINS', [
    [
        'domain'   => 'andykimrealty.com',
        'aliases'  => ['www.andykimrealty.com'],
        'webroot'  => '/home/' . CPANEL_USER . '/public_html',
    ],
    [
        'domain'   => 'dmvshortsale.com',
        'aliases'  => ['www.dmvshortsale.com'],
        'webroot'  => '/home/' . CPANEL_USER . '/public_html/dmvshortsale.com',
    ],
]);

// Let's Encrypt
define('LE_ACCOUNT_EMAIL', 'soldbyandy@gmail.com');
define('LE_DIRECTORY', 'https://acme-v02.api.letsencrypt.org/directory'); // Production
// define('LE_DIRECTORY', 'https://acme-staging-v02.api.letsencrypt.org/directory'); // Staging/testing

// Notification
define('NOTIFY_EMAIL', 'soldbyandy@gmail.com');
define('NOTIFY_FROM', 'ssl-renewal@andykimrealty.com');

// Renewal threshold (renew if cert expires within this many days)
define('RENEWAL_THRESHOLD_DAYS', 30);

// Secret key to protect the renewal endpoint
define('RENEWAL_SECRET', 'AKR-ssl-r3n3w-2026!');

// Data directory for account keys and certs (inside ssl-renew, protected by .htaccess)
define('DATA_DIR', __DIR__ . '/data');
