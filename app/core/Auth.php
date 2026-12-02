<?php
/** Session based authentication + role checks */
class Auth
{
    public static function login(array $user): void
    {
        session_regenerate_id(true); // prevent session fixation
        $_SESSION['user'] = [
            'id'       => (int)$user['user_id'],
            'username' => $user['username'],
            'role'     => $user['role'],
        ];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    public static function check(): bool   { return isset($_SESSION['user']); }
    public static function user(): ?array  { return $_SESSION['user'] ?? null; }
    public static function isAdmin(): bool { return self::check() && $_SESSION['user']['role'] === 'admin'; }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            flash('error', 'Please log in first.');
            redirect('auth/login');
        }
    }

    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            http_response_code(403);
            exit('403 - Admin access only.');
        }
    }
}