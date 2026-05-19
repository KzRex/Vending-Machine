<?php

namespace App\Core;

/**
 * Authentication Class
 * 
 * Handles user authentication, sessions, and authorization
 */
class Auth
{
    /**
     * Start the session
     */
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            $config = require __DIR__ . '/../../config/app.php';
            session_name($config['session_name']);
            session_start();
        }
    }

    /**
     * Attempt to authenticate a user
     */
    public static function attempt(string $username, string $password): bool
    {
        $db = Database::getInstance();
        $user = $db->fetchOne(
            "SELECT * FROM users WHERE username = :username",
            ['username' => $username]
        );

        if (!$user || !password_verify($password, $user['password'])) {
            return false;
        }

        // Store user data in session
        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'role' => $user['role']
        ];

        return true;
    }

    /**
     * Check if user is logged in
     */
    public static function check(): bool
    {
        return isset($_SESSION['user']);
    }

    /**
     * Get the current authenticated user
     */
    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    /**
     * Get the user's role
     */
    public static function role(): ?string
    {
        return $_SESSION['user']['role'] ?? null;
    }

    /**
     * Check if user has a specific role
     */
    public static function hasRole(string $role): bool
    {
        return self::role() === $role;
    }

    /**
     * Check if user is an admin
     */
    public static function isAdmin(): bool
    {
        return self::hasRole('admin');
    }

    /**
     * Logout the user
     */
    public static function logout(): void
    {
        unset($_SESSION['user']);
        session_destroy();
    }

    /**
     * Hash a password
     */
    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT);
    }

    /**
     * Verify a password against a hash
     */
    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    /**
     * Require authentication (redirect to login if not authenticated)
     */
    public static function requireAuth(): void
    {
        if (!self::check()) {
            header('Location: /login');
            exit;
        }
    }

    /**
     * Require admin role (redirect if not admin)
     */
    public static function requireAdmin(): void
    {
        self::requireAuth();
        
        if (!self::isAdmin()) {
            http_response_code(403);
            echo "403 - Access Denied";
            exit;
        }
    }
}
