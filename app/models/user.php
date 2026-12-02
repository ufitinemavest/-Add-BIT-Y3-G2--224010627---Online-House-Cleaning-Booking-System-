<?php
class User
{
    private PDO $db;
    public function __construct() { $this->db = Database::connect(); }

    public function create(string $username, string $email, string $password, string $role = 'client'): int
    {
        $st = $this->db->prepare(
            'INSERT INTO users (username, email, password_hash, role) VALUES (:u, :e, :p, :r)'
        );
        $st->execute([
            ':u' => $username,
            ':e' => $email,
            ':p' => password_hash($password, PASSWORD_DEFAULT), // never store plain passwords
            ':r' => $role,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function findByEmail(string $email): ?array
    {
        $st = $this->db->prepare('SELECT * FROM users WHERE email = :e LIMIT 1');
        $st->execute([':e' => $email]);
        return $st->fetch() ?: null;
    }

    public function usernameExists(string $username): bool
    {
        $st = $this->db->prepare('SELECT 1 FROM users WHERE username = :u');
        $st->execute([':u' => $username]);
        return (bool)$st->fetchColumn();
    }

    public function emailExists(string $email): bool
    {
        return $this->findByEmail($email) !== null;
    }

    public function all(): array
    {
        return $this->db->query(
            'SELECT user_id, username, email, role, created_at FROM users ORDER BY user_id'
        )->fetchAll();
    }

    public function updateRole(int $id, string $role): void
    {
        $st = $this->db->prepare('UPDATE users SET role = :r WHERE user_id = :id');
        $st->execute([':r' => $role, ':id' => $id]);
    }

    public function delete(int $id): void
    {
        $st = $this->db->prepare('DELETE FROM users WHERE user_id = :id');
        $st->execute([':id' => $id]);
    }
}