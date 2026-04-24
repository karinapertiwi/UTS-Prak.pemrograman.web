<?php
// app/controllers/CategoryController.php

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/CategoryModel.php';

class CategoryController extends Controller {
    private CategoryModel $model;

    public function __construct() {
        $this->model = new CategoryModel();
    }

    public function index(): void {
        $categories = $this->model->getWithProductCount();
        $flash = $this->getFlash();
        $this->render('categories/index', [
            'title'      => 'Kelola Kategori',
            'categories' => $categories,
            'flash'      => $flash,
        ]);
    }

    public function create(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name        = $this->sanitize($_POST['name'] ?? '');
            $description = $this->sanitize($_POST['description'] ?? '');

            if (empty($name)) {
                $this->setFlash('error', 'Nama kategori tidak boleh kosong.');
            } else {
                $this->model->create($name, $description);
                $this->setFlash('success', "Kategori \"{$name}\" berhasil ditambahkan.");
            }
            $this->redirect('index.php?page=categories');
        }
    }

    public function edit(): void {
        $id = (int)($_GET['id'] ?? 0);
        $category = $this->model->findById($id);
        if (!$category) {
            $this->setFlash('error', 'Kategori tidak ditemukan.');
            $this->redirect('index.php?page=categories');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name        = $this->sanitize($_POST['name'] ?? '');
            $description = $this->sanitize($_POST['description'] ?? '');

            if (empty($name)) {
                $this->setFlash('error', 'Nama kategori tidak boleh kosong.');
            } else {
                $this->model->update($id, $name, $description);
                $this->setFlash('success', "Kategori berhasil diperbarui.");
            }
            $this->redirect('index.php?page=categories');
        }

        $flash = $this->getFlash();
        $this->render('categories/edit', [
            'title'    => 'Edit Kategori',
            'category' => $category,
            'flash'    => $flash,
        ]);
    }

    public function delete(): void {
        $id = (int)($_GET['id'] ?? 0);
        $category = $this->model->findById($id);
        if ($category) {
            $this->model->delete($id);
            $this->setFlash('success', "Kategori \"{$category['name']}\" berhasil dihapus.");
        } else {
            $this->setFlash('error', 'Kategori tidak ditemukan.');
        }
        $this->redirect('index.php?page=categories');
    }
}
