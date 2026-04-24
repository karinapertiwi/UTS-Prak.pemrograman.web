<?php
// app/models/TransactionModel.php

require_once __DIR__ . '/Model.php';

class TransactionModel extends Model {
    protected string $table = 'transactions';

    public function getAll(): array {
        $sql = "SELECT t.*, COUNT(td.id) as item_count 
                FROM transactions t
                LEFT JOIN transaction_details td ON td.transaction_id = t.id
                GROUP BY t.id
                ORDER BY t.id DESC";
        $result = $this->db->query($sql);
        $rows = [];
        while ($row = $result->fetch_assoc()) $rows[] = $row;
        return $rows;
    }

    public function findByIdWithDetails(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM transactions WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $transaction = $stmt->get_result()->fetch_assoc();
        if (!$transaction) return null;

        $stmt2 = $this->db->prepare(
            "SELECT td.*, p.name as product_name 
             FROM transaction_details td
             JOIN products p ON td.product_id = p.id
             WHERE td.transaction_id = ?"
        );
        $stmt2->bind_param('i', $id);
        $stmt2->execute();
        $result = $stmt2->get_result();
        $details = [];
        while ($row = $result->fetch_assoc()) $details[] = $row;
        $transaction['details'] = $details;
        return $transaction;
    }

    public function create(string $customerName, string $customerEmail, string $notes, array $items): bool|int {
        $code = 'TRX-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        $total = array_sum(array_map(fn($item) => $item['subtotal'], $items));

        $stmt = $this->db->prepare(
            "INSERT INTO transactions (transaction_code, customer_name, customer_email, total_amount, notes) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('sssds', $code, $customerName, $customerEmail, $total, $notes);
        if (!$stmt->execute()) return false;

        $transactionId = $this->db->getLastInsertId();

        foreach ($items as $item) {
            $stmt2 = $this->db->prepare(
                "INSERT INTO transaction_details (transaction_id, product_id, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?)"
            );
            $stmt2->bind_param('iiidd', $transactionId, $item['product_id'], $item['quantity'], $item['unit_price'], $item['subtotal']);
            $stmt2->execute();

            // Kurangi stok
            $stmt3 = $this->db->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmt3->bind_param('ii', $item['quantity'], $item['product_id']);
            $stmt3->execute();
        }
        return $transactionId;
    }

    public function updateStatus(int $id, string $status): bool {
        $stmt = $this->db->prepare("UPDATE transactions SET status = ? WHERE id = ?");
        $stmt->bind_param('si', $status, $id);
        $stmt->execute();
        return $this->db->getAffectedRows() > 0;
    }

    public function getRecentSummary(): array {
        $result = $this->db->query(
            "SELECT status, COUNT(*) as count, SUM(total_amount) as total 
             FROM transactions GROUP BY status"
        );
        $summary = [];
        while ($row = $result->fetch_assoc()) $summary[$row['status']] = $row;
        return $summary;
    }

    public function getTotalRevenue(): float {
        $result = $this->db->query(
            "SELECT SUM(total_amount) as revenue FROM transactions WHERE status IN ('paid','completed')"
        );
        return (float)($result->fetch_assoc()['revenue'] ?? 0);
    }
}
