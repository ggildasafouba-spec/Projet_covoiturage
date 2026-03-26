<?php

require_once __DIR__ . '/../../config/database.php';

class Agency
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query("
            SELECT *
            FROM agencies
            ORDER BY id DESC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM agencies");
        return (int)$stmt->fetchColumn();
    }

    public function find(int $id): array|false
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM agencies
            WHERE id = ?
            LIMIT 1
        ");
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(string $name): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO agencies (name)
            VALUES (?)
        ");

        return $stmt->execute([$name]);
    }

    public function update(int $id, string $name): bool
    {
        $stmt = $this->db->prepare("
            UPDATE agencies
            SET name = ?
            WHERE id = ?
        ");

        return $stmt->execute([$name, $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("
            DELETE FROM agencies
            WHERE id = ?
        ");

        return $stmt->execute([$id]);
    }
}