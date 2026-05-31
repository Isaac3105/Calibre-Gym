<?php

declare(strict_types=1);

final class Session
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    public function getCSRFToken(): string
    {
        return $_SESSION['csrf_token'] ?? '';
    }

    public function validateCSRFToken(?string $token): bool
    {
        if ($token === null || !isset($_SESSION['csrf_token'])) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    public function validateCSRFTokenFromRequest(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? null;
            if ($token === null || !$this->validateCSRFToken($token)) {
                http_response_code(403);
                die('Forbidden: Invalid or missing CSRF token.');
            }
        }
    }

    public function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public function getUserId(): ?int
    {
        if (!isset($_SESSION['user_id'])) {
            return null;
        }

        return (int)$_SESSION['user_id'];
    }

    public function getUsername(): ?string
    {
        return isset($_SESSION['username']) ? (string)$_SESSION['username'] : null;
    }

    public function getRole(): ?string
    {
        return isset($_SESSION['role']) ? (string)$_SESSION['role'] : null;
    }

    public function setUserSession(int $id, string $username, string $role): void
    {
        $_SESSION['user_id'] = $id;
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $role;
    }

    public function logout(): void
    {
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
}
