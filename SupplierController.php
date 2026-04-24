<?php
// app/controllers/SupplierController.php

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/SupplierModel.php';

class SupplierController extends Controller {
    private SupplierModel $model;

    public function __construct() {
        $this->model = new SupplierModel();
    }

    public function index(): void {
        $suppliers = $this->model->getWithProductCount();
        $flash     = $this->getFlash();
        $this->render('suppliers/index', [
            'title'     => 'Kelola Supplier',
            'suppliers' => $suppliers,
            'flash'     => $flash,
        ]);
    }

    public function create(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name    = $this->sanitize($_POST['name'] ?? '');
            $email   = $this->sanitize($_POST['email'] ?? '');
            $phone   = $this->sanitize($_POST['phone'] ?? '');
            $address = $this->sanitize($_POST['address'] ?? '');

            if (empty($name)) {
                $this->setFlash('error', 'Nama supplier wajib diisi.');
            } else {
                $this->model->create($name, $email, $phone, $address);
                $this->setFlash('success', "Supplier \"{$name}\" berhasil ditambahkan.");
            }
            $this->redirect('index.php?page=suppliers');
        }
    }

    public function edit(): void {
        $id       = (int)($_GET['id'] ?? 0);
        $supplier = $this->model->findById($id);
        if (!$supplier) {
            $this->setFlash('error', 'Supplier tidak ditemukan.');
            $this->redirect('index.php?page=suppliers');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name    = $this->sanitize($_POST['name'] ?? '');
            $email   = $this->sanitize($_POST['email'] ?? '');
            $phone   = $this->sanitize($_POST['phone'] ?? '');
            $address = $this->sanitize($_POST['address'] ?? '');

            if (empty($name)) {
                $this->setFlash('error', 'Nama supplier wajib diisi.');
            } else {
                $this->model->update($id, $name, $email, $phone, $address);
                $this->setFlash('success', "Supplier berhasil diperbarui.");
            }
            $this->redirect('index.php?page=suppliers');
        }

        $flash = $this->getFlash();
        $this->render('suppliers/edit', [
            'title'    => 'Edit Supplier',
            'supplier' => $supplier,
            'flash'    => $flash,
        ]);
    }

    public function delete(): void {
        $id       = (int)($_GET['id'] ?? 0);
        $supplier = $this->model->findById($id);
        if ($supplier) {
            $this->model->delete($id);
            $this->setFlash('success', "Supplier \"{$supplier['name']}\" berhasil dihapus.");
        } else {
            $this->setFlash('error', 'Supplier tidak ditemukan.');
        }
        $this->redirect('index.php?page=suppliers');
    }
}
