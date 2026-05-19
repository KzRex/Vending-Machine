<?php

namespace App\Models;

use App\Core\Model;

/**
 * User Model
 * 
 * Represents a user in the system
 */
class User extends Model
{
    protected string $table = 'users';

    /**
     * Find a user by username
     */
    public function findByUsername(string $username): ?array
    {
        return $this->findOneBy('username', $username);
    }

    /**
     * Find a user by email
     */
    public function findByEmail(string $email): ?array
    {
        return $this->findOneBy('email', $email);
    }

    /**
     * Create a new user
     */
    public function createUser(array $data): int
    {
        return $this->insert([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $data['role'] ?? 'user'
        ]);
    }

    /**
     * Update user password
     */
    public function updatePassword(int $id, string $hashedPassword): bool
    {
        return $this->update($id, ['password' => $hashedPassword]);
    }

    /**
     * Check if username exists
     */
    public function usernameExists(string $username, ?int $excludeId = null): bool
    {
        if ($excludeId) {
            $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE username = :username AND id != :id";
            $result = $this->db->fetchOne($sql, ['username' => $username, 'id' => $excludeId]);
        } else {
            $result = $this->db->fetchOne(
                "SELECT COUNT(*) as count FROM {$this->table} WHERE username = :username",
                ['username' => $username]
            );
        }
        
        return $result['count'] > 0;
    }

    /**
     * Check if email exists
     */
    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        if ($excludeId) {
            $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE email = :email AND id != :id";
            $result = $this->db->fetchOne($sql, ['email' => $email, 'id' => $excludeId]);
        } else {
            $result = $this->db->fetchOne(
                "SELECT COUNT(*) as count FROM {$this->table} WHERE email = :email",
                ['email' => $email]
            );
        }
        
        return $result['count'] > 0;
    }

    /**
     * Get all admin users
     */
    public function getAdmins(): array
    {
        return $this->findBy('role', 'admin');
    }

    /**
     * Get all regular users
     */
    public function getRegularUsers(): array
    {
        return $this->findBy('role', 'user');
    }
}
