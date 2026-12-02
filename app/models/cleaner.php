<?php
class Cleaner
{
    private PDO $db;
    public function __construct() { $this->db = Database::connect(); }

    public function all(): array
    {
        return $this->db->query('SELECT * FROM cleaners ORDER BY full_name')->fetchAll();
    }

    /** Used by the JSON live-search endpoint */
    public function search(string $q): array
    {
        $st = $this->db->prepare(
            'SELECT * FROM cleaners WHERE full_name LIKE :q OR phone LIKE :q2 ORDER BY full_name'
        );
        $st->execute([':q' => "%$q%", ':q2' => "%$q%"]);
        return $st->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM cleaners WHERE cleaner_id = :id');
        $st->execute([':id' => $id]);
        return $st->fetch() ?: null;
    }

    public function phoneExists(string $phone, int $exceptId = 0): bool
    {
        $st = $this->db->prepare('SELECT 1 FROM cleaners WHERE phone = :p AND cleaner_id <> :id');
        $st->execute([':p' => $phone, ':id' => $exceptId]);
        return (bool)$st->fetchColumn();
    }

    public function create(string $name, string $phone, float $rating): void
    {
        $st = $this->db->prepare('INSERT INTO cleaners (full_name, phone, rating) VALUES (:n, :p, :r)');
        $st->execute([':n' => $name, ':p' => $phone, ':r' => $rating]);
    }

    public function update(int $id, string $name, string $phone, float $rating): void
    {
        $st = $this->db->prepare(
            'UPDATE cleaners SET full_name = :n, phone = :p, rating = :r WHERE cleaner_id = :id'
        );
        $st->execute([':n' => $name, ':p' => $phone, ':r' => $rating, ':id' => $id]);
    }

    public function bookingCount(int $id): int
    {
        $st = $this->db->prepare('SELECT COUNT(*) FROM bookings WHERE cleaner_id = :id');
        $st->execute([':id' => $id]);
        return (int)$st->fetchColumn();
    }

    public function delete(int $id): void
    {
        $st = $this->db->prepare('DELETE FROM cleaners WHERE cleaner_id = :id');
        $st->execute([':id' => $id]);
    }
}