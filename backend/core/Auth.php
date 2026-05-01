<?php

declare(strict_types=1);

class Auth
{
    public static function login(array $user): void
    {
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'role' => $user['role'],
            'name' => $user['name'],
            'email' => $user['email'],
        ];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function requireRole(array $roles): array
    {
        $user = self::user();
        if ($user === null || !in_array($user['role'], $roles, true)) {
            Response::json([
                'success' => false,
                'message' => 'Unauthorized access.',
            ], 401);
        }

        return $user;
    }
}
