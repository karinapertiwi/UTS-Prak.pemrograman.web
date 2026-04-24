<?php
// app/controllers/ProductController.php

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';
require_once __DIR__ . '/../models/SupplierModel.php';

class ProductController extends Controller {
    private ProductModel $model;
    private CategoryModel $categoryModel;
    private SupplierModel $supplierModel;

    public function __construct() {
        $this->model         = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->supplierModel = new SupplierModel();
    }

    public function index(): void {
        $keyword  = $this->sanitize($_GET['search'] ?? '');
        $products = $keyword
            ? $this->model->search($keyword)
            : $this->model->getAllWithRelations();

        $flash = $this->getFlash();
        $this->render('products/index', [
            'title'    => 'Kelola Produk',
            'products' => $products,
            'keyword'  => $keyword,
            'flash'    => $flash,
        ]);
    }

    public function create(): void {
        $categories = $this->categoryModel->findAll('name ASC');
        $suppliers  = $this->supplierModel->findAll('name ASC');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name        = $this->sanitize($_POST['name'] ?? '');
            $description = $this->sanitize($_POST['description'] ?? '');
            $price       = (float)str_replace(['Rp', '.', ','], ['', '', '.'], $_POST['price'] ?? 0);
            $stock       = (int)($_POST['stock'] ?? 0);
            $categoryId  = (int)($_POST['category_id'] ?? 0) ?: null;
            $supplierId  = (int)($_POST['supplier_id'] ?? 0) ?: null;

            $errors = [];
            if (empty($name))   $errors[] = 'Nama produk wajib diisi.';
            if ($price <= 0)    $errors[] = 'Harga harus lebih dari 0.';
            if ($stock < 0)     $errors[] = 'Stok tidak boleh negatif.';

            if (empty($errors)) {
                $this->model->create($name, $description, $price, $stock, $categoryId, $supplierId);
                $this->setFlash('success', "Produk \"{$name}\" berhasil ditambahkan.");
                $this->redirect('index.php?page=products');
            } else {
                $this->setFlash('error', implode(' ', $errors));
            }
        }

        $flash = $this->getFlash();
        $this->render('products/create', [
            'title'      => 'Tambah Produk',
            'categories' => $categories,
            'suppliers'  => $suppliers,
            'flash'      => $flash,
        ]);
    }

    public function edit(): void {
        $id      = (int)($_GET['id'] ?? 0);
        $product = $this->model->findById($id);
        if (!$product) {
            $this->setFlash('error', 'Produk tidak ditemukan.');
            $this->redirect('index.php?page=products');
        }

        $categories = $this->categoryModel->findAll('name ASC');
        $suppliers  = $this->supplierModel->findAll('name ASC');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name        = $this->sanitize($_POST['name'] ?? '');
            $description = $this->sanitize($_POST['description'] ?? '');
            $price       = (float)str_replace(['Rp', '.', ','], ['', '', '.'], $_POST['price'] ?? 0);
            $stock       = (int)($_POST['stock'] ?? 0);
            $categoryId  = (int)($_POST['category_id'] ?? 0) ?: null;
            $supplierId  = (int)($_POST['supplier_id'] ?? 0) ?: null;

            $this->model->update($id, $name, $description, $price, $stock, $categoryId, $supplierId);
            $this->setFlash('success', "Produk berhasil diperbarui.");
            $this->redirect('index.php?page=products');
        }

        $flash = $this->getFlash();
        $this->render('products/edit', [
            'title'      => 'Edit Produk',
            'product'    => $product,
            'categories' => $categories,
            'suppliers'  => $suppliers,
            'flash'      => $flash,
        ]);
    }

    public function delete(): void {
        $id = (int)($_GET['id'] ?? 0);
        $product = $this->model->findById($id);
        if ($product) {
            $this->model->delete($id);
            $this->setFlash('success', "Produk \"{$product['name']}\" berhasil dihapus.");
        } else {
            $this->setFlash('error', 'Produk tidak ditemukan.');
        }
        $this->redirect('index.php?page=products');
    }
}
