<?php
declare(strict_types=1);

// Database
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('DB_NAME_2') ?: (getenv('DB_NAME') ?: 'dmvshortsale'));
define('DB_USER', getenv('DB_USER') ?: 'YOUR_DB_USER');
define('DB_PASS', getenv('DB_PASS') ?: 'YOUR_DB_PASS');

// Site
define('SITE_NAME', 'DMV Short Sale - Andy Kim & Associates');
define('SITE_URL', getenv('SITE_URL_2') ?: 'https://dmvshortsale.com');
define('MAIL_MODE', getenv('MAIL_MODE') ?: 'send');

// Paths
// On cPanel: shared/ is at public_html/shared/ (one level up from dmvshortsale.com/)
// On Docker: SHARED_PATH env var points to /var/www/shared
define('SHARED_PATH', getenv('SHARED_PATH') ?: dirname(__DIR__) . '/shared');
define('UPLOAD_DIR', __DIR__ . '/uploads');

// Migration
define('MIGRATION_KEY', getenv('MIGRATION_KEY') ?: 'YOUR_MIGRATION_KEY');
define('HCAPTCHA_SECRET_KEY', getenv('HCAPTCHA_SECRET_KEY') ?: 'YOUR_HCAPTCHA_SECRET');

// Load notification email from DB (with fallback)
function getNotificationEmail(): string {
    try {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER, DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = 'notification_email'");
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $row['setting_value'] : 'soldbyandy@gmail.com';
    } catch (Exception $e) {
        return 'soldbyandy@gmail.com';
    }
}
define('NOTIFICATION_EMAIL', getNotificationEmail());
