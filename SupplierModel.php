<?php
// app/models/SupplierModel.php

require_once __DIR__ . '/Model.php';

class SupplierModel extends Model {
    protected string $table = 'suppliers';

    public function create(string $name, string $email, string $phone, string $address): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO suppliers (name, email, phone, address) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param('ssss', $name, $email, $phone, $address);
        return $stmt->execute();
    }

    public function update(int $id, string $name, string $email, string $phone, string $address): bool {
        $stmt = $this->db->prepare(
            "UPDATE suppliers SET name=?, email=?, phone=?, address=? WHERE id=?"
        );
        $stmt->bind_param('ssssi', $name, $email, $phone, $address, $id);
        $stmt->execute();
        return $this->db->getAffectedRows() >= 0;
    }

    public function getWithProductCount(): array {
        $sql = "SELECT s.*, COUNT(p.id) as product_count 
                FROM suppliers s
                LEFT JOIN products p ON p.supplier_id = s.id
                GROUP BY s.id
                ORDER BY s.id DESC";
        $result = $this->db->query($sql);
        $rows = [];
        while ($row = $result->fetch_assoc()) $rows[] = $row;
        return $rows;
    }
}
