<?php
// app/controllers/DashboardController.php

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/CategoryModel.php';
require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/SupplierModel.php';
require_once __DIR__ . '/../models/TransactionModel.php';

class DashboardController extends Controller {
    public function index(): void {
        $categoryModel    = new CategoryModel();
        $productModel     = new ProductModel();
        $supplierModel    = new SupplierModel();
        $transactionModel = new TransactionModel();

        $this->render('dashboard', [
            'title'            => 'Dashboard',
            'totalCategories'  => $categoryModel->count(),
            'totalProducts'    => $productModel->count(),
            'totalSuppliers'   => $supplierModel->count(),
            'totalTransactions'=> $transactionModel->count(),
            'revenue'          => $transactionModel->getTotalRevenue(),
            'summary'          => $transactionModel->getRecentSummary(),
            'lowStock'         => $productModel->getLowStock(10),
        ]);
    }
}
