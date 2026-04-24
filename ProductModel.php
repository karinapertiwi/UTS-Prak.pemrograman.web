<?php
// app/models/ProductModel.php

require_once __DIR__ . '/Model.php';

class ProductModel extends Model {
    protected string $table = 'products';

    public function getAllWithRelations(): array {
        $sql = "SELECT p.*, c.name as category_name, s.name as supplier_name 
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN suppliers s ON p.supplier_id = s.id
                ORDER BY p.id DESC";
        $result = $this->db->query($sql);
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function findByIdWithRelations(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.name as category_name, s.name as supplier_name 
             FROM products p
             LEFT JOIN categories c ON p.category_id = c.id
             LEFT JOIN suppliers s ON p.supplier_id = s.id
             WHERE p.id = ?"
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function create(string $name, string $description, float $price, int $stock, ?int $categoryId, ?int $supplierId): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO products (name, description, price, stock, category_id, supplier_id) VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('ssdiii', $name, $description, $price, $stock, $categoryId, $supplierId);
        return $stmt->execute();
    }

    public function update(int $id, string $name, string $description, float $price, int $stock, ?int $categoryId, ?int $supplierId): bool {
        $stmt = $this->db->prepare(
            "UPDATE products SET name=?, description=?, price=?, stock=?, category_id=?, supplier_id=? WHERE id=?"
        );
        $stmt->bind_param('ssdiiis', $name, $description, $price, $stock, $categoryId, $supplierId, $id);
        // Fix: use correct types
        $stmt = $this->db->prepare(
            "UPDATE products SET name=?, description=?, price=?, stock=?, category_id=?, supplier_id=? WHERE id=?"
        );
        $stmt->bind_param('ssdiiii', $name, $description, $price, $stock, $categoryId, $supplierId, $id);
        $stmt->execute();
        return $this->db->getAffectedRows() >= 0;
    }

    public function search(string $keyword): array {
        $kw = "%{$keyword}%";
        $stmt = $this->db->prepare(
            "SELECT p.*, c.name as category_name, s.name as supplier_name 
             FROM products p
             LEFT JOIN categories c ON p.category_id = c.id
             LEFT JOIN suppliers s ON p.supplier_id = s.id
             WHERE p.name LIKE ? OR p.description LIKE ?
             ORDER BY p.id DESC"
        );
        $stmt->bind_param('ss', $kw, $kw);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = [];
        while ($row = $result->fetch_assoc()) $rows[] = $row;
        return $rows;
    }

    public function getLowStock(int $threshold = 10): array {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.name as category_name FROM products p
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.stock <= ? ORDER BY p.stock ASC"
        );
        $stmt->bind_param('i', $threshold);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = [];
        while ($row = $result->fetch_assoc()) $rows[] = $row;
        return $rows;
    }
}
