<?php
class Service
{
    private PDO $db;
    public function __construct() { $this->db = Database::connect(); }

    public function all(): array
    {
        return $this->db->query('SELECT * FROM services ORDER BY name')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM services WHERE service_id = :id');
        $st->execute([':id' => $id]);
        return $st->fetch() ?: null;
    }

    public function nameExists(string $name, int $exceptId = 0): bool
    {
        $st = $this->db->prepare('SELECT 1 FROM services WHERE name = :n AND service_id <> :id');
        $st->execute([':n' => $name, ':id' => $exceptId]);
        return (bool)$st->fetchColumn();
    }

    public function create(string $name, float $price, float $hours): void
    {
        $st = $this->db->prepare('INSERT INTO services (name, price, duration_hours) VALUES (:n, :p, :h)');
        $st->execute([':n' => $name, ':p' => $price, ':h' => $hours]);
    }

    public function update(int $id, string $name, float $price, float $hours): void
    {
        $st = $this->db->prepare(
            'UPDATE services SET name = :n, price = :p, duration_hours = :h WHERE service_id = :id'
        );
        $st->execute([':n' => $name, ':p' => $price, ':h' => $hours, ':id' => $id]);
    }

    public function bookingCount(int $id): int
    {
        $st = $this->db->prepare('SELECT COUNT(*) FROM bookings WHERE service_id = :id');
        $st->execute([':id' => $id]);
        return (int)$st->fetchColumn();
    }

    public function delete(int $id): void
    {
        $st = $this->db->prepare('DELETE FROM services WHERE service_id = :id');
        $st->execute([':id' => $id]);
    }
}