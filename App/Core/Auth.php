<?php

declare(strict_types=1);

namespace App\Core;

final class Auth
{
    public static function user(): ?array
    {
        if (!isset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['is_admin'])) {
            return null;
        }

        return [
            'id' => $_SESSION['user_id'],
            'full_name' => $_SESSION['user_name'],
            'is_admin' => $_SESSION['is_admin'] === true,
        ];
    }

    public static function destination(array $user): string
    {
        return $user['is_admin'] ? '/admin' : '/applications';
    }

    public static function guestOnly(): void
    {
        $user = self::user();
        if ($user !== null) {
            header('Location: ' . self::destination($user), true, 303);
            exit;
        }
    }

    public static function requireLogin(): array
    {
        header('Cache-Control: no-store');
        $user = self::user();

        if ($user === null) {
            $_SESSION['flash']['/login'] = ['error' => 'Сначала войдите в систему.'];
            header('Location: /login', true, 303);
            exit;
        }

        return $user;
    }

    public static function requireRole(bool $isAdmin): array
    {
        $user = self::requireLogin();
        if ($user['is_admin'] !== $isAdmin) {
            http_response_code(403);
            require __DIR__ . '/../Views/403.php';
            exit;
        }

        return $user;
    }
}
