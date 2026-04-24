<?php
// app/models/CategoryModel.php

require_once __DIR__ . '/Model.php';

class CategoryModel extends Model {
    protected string $table = 'categories';

    public function create(string $name, string $description): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO categories (name, description) VALUES (?, ?)"
        );
        $stmt->bind_param('ss', $name, $description);
        return $stmt->execute();
    }

    public function update(int $id, string $name, string $description): bool {
        $stmt = $this->db->prepare(
            "UPDATE categories SET name = ?, description = ? WHERE id = ?"
        );
        $stmt->bind_param('ssi', $name, $description, $id);
        $stmt->execute();
        return $this->db->getAffectedRows() > 0;
    }

    public function getWithProductCount(): array {
        $sql = "SELECT c.*, COUNT(p.id) as product_count 
                FROM categories c
                LEFT JOIN products p ON p.category_id = c.id
                GROUP BY c.id
                ORDER BY c.id DESC";
        $result = $this->db->query($sql);
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        return $rows;
    }
}
