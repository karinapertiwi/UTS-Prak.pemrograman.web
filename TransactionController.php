<?php
// app/controllers/TransactionController.php

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/TransactionModel.php';
require_once __DIR__ . '/../models/ProductModel.php';

class TransactionController extends Controller {
    private TransactionModel $model;
    private ProductModel     $productModel;

    public function __construct() {
        $this->model        = new TransactionModel();
        $this->productModel = new ProductModel();
    }

    public function index(): void {
        $transactions = $this->model->getAll();
        $summary      = $this->model->getRecentSummary();
        $revenue      = $this->model->getTotalRevenue();
        $flash        = $this->getFlash();
        $this->render('transactions/index', [
            'title'        => 'Kelola Transaksi',
            'transactions' => $transactions,
            'summary'      => $summary,
            'revenue'      => $revenue,
            'flash'        => $flash,
        ]);
    }

    public function create(): void {
        $products = $this->productModel->getAllWithRelations();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $customerName  = $this->sanitize($_POST['customer_name'] ?? '');
            $customerEmail = $this->sanitize($_POST['customer_email'] ?? '');
            $notes         = $this->sanitize($_POST['notes'] ?? '');
            $productIds    = $_POST['product_id']  ?? [];
            $quantities    = $_POST['quantity']    ?? [];
            $unitPrices    = $_POST['unit_price']  ?? [];

            $errors = [];
            if (empty($customerName)) $errors[] = 'Nama pelanggan wajib diisi.';
            if (empty($productIds))   $errors[] = 'Tambahkan minimal satu produk.';

            $items = [];
            foreach ($productIds as $index => $productId) {
                $qty   = (int)($quantities[$index] ?? 0);
                $price = (float)($unitPrices[$index] ?? 0);
                if ($qty <= 0) { $errors[] = "Jumlah produk tidak valid."; break; }

                $product = $this->productModel->findById((int)$productId);
                if ($product && $product['stock'] < $qty) {
                    $errors[] = "Stok \"{$product['name']}\" tidak mencukupi (tersedia: {$product['stock']}).";
                }

                $items[] = [
                    'product_id' => (int)$productId,
                    'quantity'   => $qty,
                    'unit_price' => $price,
                    'subtotal'   => $qty * $price,
                ];
            }

            if (empty($errors)) {
                $this->model->create($customerName, $customerEmail, $notes, $items);
                $this->setFlash('success', "Transaksi untuk \"{$customerName}\" berhasil dibuat.");
                $this->redirect('index.php?page=transactions');
            } else {
                $this->setFlash('error', implode(' ', $errors));
            }
        }

        $flash = $this->getFlash();
        $this->render('transactions/create', [
            'title'    => 'Buat Transaksi',
            'products' => $products,
            'flash'    => $flash,
        ]);
    }

    public function detail(): void {
        $id          = (int)($_GET['id'] ?? 0);
        $transaction = $this->model->findByIdWithDetails($id);
        if (!$transaction) {
            $this->setFlash('error', 'Transaksi tidak ditemukan.');
            $this->redirect('index.php?page=transactions');
        }
        $flash = $this->getFlash();
        $this->render('transactions/detail', [
            'title'       => 'Detail Transaksi',
            'transaction' => $transaction,
            'flash'       => $flash,
        ]);
    }

    public function updateStatus(): void {
        $id     = (int)($_GET['id'] ?? 0);
        $status = $this->sanitize($_POST['status'] ?? '');
        $allowed = ['pending','paid','shipped','completed','cancelled'];

        if (!in_array($status, $allowed)) {
            $this->setFlash('error', 'Status tidak valid.');
        } else {
            $this->model->updateStatus($id, $status);
            $this->setFlash('success', 'Status transaksi berhasil diperbarui.');
        }
        $this->redirect('index.php?page=transactions&action=detail&id=' . $id);
    }
}
