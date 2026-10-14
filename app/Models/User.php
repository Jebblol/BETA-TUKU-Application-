<?php
namespace App\Models;

use App\Core\Database;
use PDO;

/**
 * User Model Class
 * Handles database operations for the 'users' table:
 * authentication, user lookups, and cashier/administrator management.
 */
class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Find an active user by their username
     */
    public function findByUsername(string $username): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :username AND is_active = 1 LIMIT 1");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    /**
     * Find a user by primary key ID
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT id, username, name, role, is_active, created_at FROM users WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    /**
     * Retrieve all users sorted by ID
     */
    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT id, username, name, role, is_active, created_at FROM users ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    /**
     * Verify login credentials using PHP's native password_verify()
     */
    public function authenticate(string $username, string $password): ?array
    {
        $user = $this->findByUsername($username);

        if ($user && password_verify($password, $user['password_hash'])) {
            return $user;
        }

        return null;
    }

    /**
     * Create a new staff account
     */
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO users (username, password_hash, name, role, is_active)
            VALUES (:username, :password_hash, :name, :role, :is_active)
        ");

        return $stmt->execute([
            'username'      => $data['username'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'name'          => $data['name'],
            'role'          => $data['role'] ?? 'cashier',
            'is_active'     => $data['is_active'] ?? 1
        ]);
    }

    /**
     * Update existing user record
     */
    public function update(int $id, array $data): bool
    {
        if (!empty($data['password'])) {
            $stmt = $this->db->prepare("
                UPDATE users SET name = :name, role = :role, is_active = :is_active, password_hash = :password_hash
                WHERE id = :id
            ");
            return $stmt->execute([
                'id'            => $id,
                'name'          => $data['name'],
                'role'          => $data['role'],
                'is_active'     => $data['is_active'],
                'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT)
            ]);
        } else {
            $stmt = $this->db->prepare("
                UPDATE users SET name = :name, role = :role, is_active = :is_active
                WHERE id = :id
            ");
            return $stmt->execute([
                'id'        => $id,
                'name'      => $data['name'],
                'role'      => $data['role'],
                'is_active' => $data['is_active']
            ]);
        }
    }
}
