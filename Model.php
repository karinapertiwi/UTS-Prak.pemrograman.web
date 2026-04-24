<?php
// app/models/Model.php

require_once __DIR__ . '/../../config/database.php';

abstract class Model {
    protected Database $db;
    protected string $table;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findAll(string $orderBy = 'id DESC'): array {
        $result = $this->db->query("SELECT * FROM {$this->table} ORDER BY {$orderBy}");
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $this->db->getAffectedRows() > 0;
    }

    public function count(): int {
        $result = $this->db->query("SELECT COUNT(*) as total FROM {$this->table}");
        return (int) $result->fetch_assoc()['total'];
    }
}
