<?php
declare(strict_types=1);

class Auth
{
    private const SESSION_REGENERATE_INTERVAL = 1800; // 30 minutes

    public static function init(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['_last_regenerate'])) {
            $_SESSION['_last_regenerate'] = time();
        }

        if (time() - $_SESSION['_last_regenerate'] > self::SESSION_REGENERATE_INTERVAL) {
            session_regenerate_id(true);
            $_SESSION['_last_regenerate'] = time();
        }
    }

    public static function login(Database $db, string $username, string $password): bool
    {
        self::init();

        $admin = $db->fetch(
            "SELECT id, username, password FROM admins WHERE username = :username LIMIT 1",
            ['username' => $username]
        );

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_id'] = (int) $admin['id'];
            $_SESSION['_last_regenerate'] = time();
            return true;
        }

        return false;
    }

    public static function check(): bool
    {
        self::init();

        if (!self::isLoggedIn()) {
            header('Location: login.php');
            exit;
        }

        return true;
    }

    public static function logout(): void
    {
        self::init();

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }

    public static function isLoggedIn(): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
    }

    public static function changePassword(Database $db, int $adminId, string $currentPass, string $newPass): bool
    {
        $admin = $db->fetch(
            "SELECT id, password FROM admins WHERE id = :id LIMIT 1",
            ['id' => $adminId]
        );

        if (!$admin || !password_verify($currentPass, $admin['password'])) {
            return false;
        }

        $hashedPassword = password_hash($newPass, PASSWORD_DEFAULT);

        $db->execute(
            "UPDATE admins SET password = :password WHERE id = :id",
            ['password' => $hashedPassword, 'id' => $adminId]
        );

        return true;
    }
}
