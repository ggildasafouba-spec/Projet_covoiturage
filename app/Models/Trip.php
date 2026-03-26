<?php

require_once __DIR__ . '/../../config/database.php';

class Trip
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query("
            SELECT 
                t.*,
                a1.name AS departure_agency,
                a2.name AS arrival_agency,
                u.firstname,
                u.lastname,
                u.email,
                u.phone
            FROM trips t
            JOIN agencies a1 ON t.departure_agency_id = a1.id
            JOIN agencies a2 ON t.arrival_agency_id = a2.id
            JOIN users u ON t.user_id = u.id
            WHERE t.available_places > 0
              AND t.departure_datetime >= NOW()
            ORDER BY t.departure_datetime ASC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM trips");
        return (int)$stmt->fetchColumn();
    }

    public function countReservationsAll(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM reservations");
        return (int)$stmt->fetchColumn();
    }

    public function find(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM trips WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO trips (
                departure_agency_id,
                arrival_agency_id,
                departure_datetime,
                arrival_datetime,
                total_places,
                available_places,
                user_id
            ) VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        return $stmt->execute([
            $data['departure_agency_id'],
            $data['arrival_agency_id'],
            $data['departure_datetime'],
            $data['arrival_datetime'],
            $data['total_places'],
            $data['available_places'],
            $data['user_id']
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE trips
            SET departure_agency_id = ?,
                arrival_agency_id = ?,
                departure_datetime = ?,
                arrival_datetime = ?,
                total_places = ?,
                available_places = ?
            WHERE id = ?
        ");

        return $stmt->execute([
            $data['departure_agency_id'],
            $data['arrival_agency_id'],
            $data['departure_datetime'],
            $data['arrival_datetime'],
            $data['total_places'],
            $data['available_places'],
            $id
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM trips WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function hasUserReserved(int $tripId, int $userId): bool
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM reservations
            WHERE trip_id = ? AND user_id = ?
        ");
        $stmt->execute([$tripId, $userId]);

        return (int)$stmt->fetchColumn() > 0;
    }

    public function reserve(int $tripId, int $userId): array
    {
        $trip = $this->find($tripId);

        if (!$trip) {
            return [
                'success' => false,
                'message' => 'Trajet introuvable.'
            ];
        }

        if ((int)$trip['user_id'] === $userId) {
            return [
                'success' => false,
                'message' => 'Impossible de réserver votre propre trajet.'
            ];
        }

        if ((int)$trip['available_places'] <= 0) {
            return [
                'success' => false,
                'message' => 'Aucune place disponible.'
            ];
        }

        if ($this->hasUserReserved($tripId, $userId)) {
            return [
                'success' => false,
                'message' => 'Vous avez déjà réservé ce trajet.'
            ];
        }

        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                INSERT INTO reservations (trip_id, user_id, reserved_at)
                VALUES (?, ?, NOW())
            ");
            $stmt->execute([$tripId, $userId]);

            $stmt = $this->db->prepare("
                UPDATE trips
                SET available_places = available_places - 1
                WHERE id = ? AND available_places > 0
            ");
            $stmt->execute([$tripId]);

            if ($stmt->rowCount() === 0) {
                $this->db->rollBack();
                return [
                    'success' => false,
                    'message' => 'Aucune place disponible.'
                ];
            }

            $this->db->commit();

            return [
                'success' => true,
                'message' => 'Réservation effectuée avec succès.'
            ];
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            return [
                'success' => false,
                'message' => 'Impossible d’enregistrer la réservation.'
            ];
        }
    }

    public function getUserReservations(int $userId): array
    {
        $stmt = $this->db->prepare("
            SELECT
                t.*,
                a1.name AS departure_agency,
                a2.name AS arrival_agency,
                r.reserved_at
            FROM reservations r
            JOIN trips t ON r.trip_id = t.id
            JOIN agencies a1 ON t.departure_agency_id = a1.id
            JOIN agencies a2 ON t.arrival_agency_id = a2.id
            WHERE r.user_id = ?
            ORDER BY t.departure_datetime ASC
        ");

        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cancelReservation(int $tripId, int $userId): bool
    {
        if (!$this->hasUserReserved($tripId, $userId)) {
            return false;
        }

        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                DELETE FROM reservations
                WHERE trip_id = ? AND user_id = ?
            ");
            $stmt->execute([$tripId, $userId]);

            if ($stmt->rowCount() === 0) {
                $this->db->rollBack();
                return false;
            }

            $stmt = $this->db->prepare("
                UPDATE trips
                SET available_places = available_places + 1
                WHERE id = ?
            ");
            $stmt->execute([$tripId]);

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return false;
        }
    }

    public function search(?string $departure, ?string $arrival, ?string $date): array
    {
        $sql = "
            SELECT 
                t.*,
                a1.name AS departure_agency,
                a2.name AS arrival_agency,
                u.firstname,
                u.lastname,
                u.email,
                u.phone
            FROM trips t
            JOIN agencies a1 ON t.departure_agency_id = a1.id
            JOIN agencies a2 ON t.arrival_agency_id = a2.id
            JOIN users u ON t.user_id = u.id
            WHERE t.available_places > 0
              AND t.departure_datetime >= NOW()
        ";

        $params = [];

        if (!empty($departure)) {
            $sql .= " AND t.departure_agency_id = ?";
            $params[] = $departure;
        }

        if (!empty($arrival)) {
            $sql .= " AND t.arrival_agency_id = ?";
            $params[] = $arrival;
        }

        if (!empty($date)) {
            $sql .= " AND DATE(t.departure_datetime) = ?";
            $params[] = $date;
        }

        $sql .= " ORDER BY t.departure_datetime ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}