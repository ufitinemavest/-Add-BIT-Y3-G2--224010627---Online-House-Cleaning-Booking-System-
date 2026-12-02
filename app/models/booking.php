<?php
class Booking
{
    public const STATUSES = ['pending', 'confirmed', 'completed', 'cancelled'];
    private PDO $db;
    public function __construct() { $this->db = Database::connect(); }

    private const SELECT = 'SELECT b.*, c.full_name AS cleaner_name, s.name AS service_name,
                                   s.price, s.duration_hours
                            FROM bookings b
                            JOIN cleaners c ON c.cleaner_id = b.cleaner_id
                            JOIN services s ON s.service_id = b.service_id';

    public function all(): array
    {
        return $this->db->query(self::SELECT . ' ORDER BY b.booking_date DESC')->fetchAll();
    }

    public function allForUser(int $userId): array
    {
        $st = $this->db->prepare(self::SELECT . ' WHERE b.user_id = :uid ORDER BY b.booking_date DESC');
        $st->execute([':uid' => $userId]);
        return $st->fetchAll();
    }

    /** Live search by client name, phone, cleaner, service or status */
    public function search(string $q): array
    {
        $st = $this->db->prepare(self::SELECT . ' WHERE b.client_name LIKE :a OR b.client_phone LIKE :b
                 OR c.full_name LIKE :c OR s.name LIKE :d OR b.status LIKE :e
                 ORDER BY b.booking_date DESC');
        $like = "%$q%";
        $st->execute([':a' => $like, ':b' => $like, ':c' => $like, ':d' => $like, ':e' => $like]);
        return $st->fetchAll();
    }

    public function searchForUser(string $q, int $userId): array
    {
        $st = $this->db->prepare(self::SELECT . ' WHERE b.user_id = :uid AND
                 (b.client_name LIKE :a OR b.client_phone LIKE :b OR c.full_name LIKE :c
                  OR s.name LIKE :d OR b.status LIKE :e) ORDER BY b.booking_date DESC');
        $like = "%$q%";
        $st->execute([':uid' => $userId, ':a' => $like, ':b' => $like, ':c' => $like, ':d' => $like, ':e' => $like]);
        return $st->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare(self::SELECT . ' WHERE b.booking_id = :id');
        $st->execute([':id' => $id]);
        return $st->fetch() ?: null;
    }

    /** True when the cleaner already has a non-cancelled job overlapping the new time slot */
    public function hasConflict(int $cleanerId, string $start, float $hours, int $exceptId = 0): bool
    {
        $end = (new DateTime($start))->modify('+' . (int)round($hours * 60) . ' minutes')->format('Y-m-d H:i:s');
        $st = $this->db->prepare(
            "SELECT COUNT(*) FROM bookings b JOIN services s ON s.service_id = b.service_id
             WHERE b.cleaner_id = :c AND b.status <> 'cancelled' AND b.booking_id <> :id
               AND b.booking_date < :new_end
               AND DATE_ADD(b.booking_date, INTERVAL (s.duration_hours * 60) MINUTE) > :new_start"
        );
        $st->execute([':c' => $cleanerId, ':id' => $exceptId, ':new_end' => $end, ':new_start' => $start]);
        return (int)$st->fetchColumn() > 0;
    }

    public function create(array $d): void
    {
        $st = $this->db->prepare(
            'INSERT INTO bookings (user_id, client_name, client_phone, cleaner_id, service_id, booking_date, status)
             VALUES (:uid, :n, :p, :c, :s, :d, :st)'
        );
        $st->execute([
            ':uid' => $d['user_id'], ':n' => $d['client_name'], ':p' => $d['client_phone'], ':c' => $d['cleaner_id'],
            ':s' => $d['service_id'], ':d' => $d['booking_date'], ':st' => $d['status'],
        ]);
    }

    public function update(int $id, array $d): void
    {
        $st = $this->db->prepare(
            'UPDATE bookings SET client_name = :n, client_phone = :p, cleaner_id = :c,
                    service_id = :s, booking_date = :d, status = :st WHERE booking_id = :id'
        );
        $st->execute([
            ':n' => $d['client_name'], ':p' => $d['client_phone'], ':c' => $d['cleaner_id'],
            ':s' => $d['service_id'], ':d' => $d['booking_date'], ':st' => $d['status'], ':id' => $id,
        ]);
    }

    public function delete(int $id): void
    {
        $st = $this->db->prepare('DELETE FROM bookings WHERE booking_id = :id');
        $st->execute([':id' => $id]);
    }

    public function countByStatus(): array
    {
        return $this->db->query('SELECT status, COUNT(*) AS total FROM bookings GROUP BY status')
                        ->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}