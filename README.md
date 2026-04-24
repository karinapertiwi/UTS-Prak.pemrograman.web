# TokoKu — Aplikasi E-Commerce MVC PHP

Aplikasi manajemen e-commerce berbasis **PHP murni** dengan pola arsitektur **Model-View-Controller (MVC)**.

---

## Fitur Utama

| Modul | Fitur |
|-------|-------|
| **Kategori** | Tambah, edit, hapus kategori + jumlah produk per kategori |
| **Produk** | CRUD produk, pencarian, filter stok rendah, relasi ke kategori & supplier |
| **Supplier** | CRUD supplier + jumlah produk per supplier |
| **Transaksi** | Buat transaksi dengan keranjang belanja dinamis, detail transaksi, update status |
| **Dashboard** | Ringkasan statistik, produk stok rendah, status transaksi |

---

## Struktur Folder (MVC)

```
ecommerce/
├── index.php                    ← Front Controller / Router
├── .htaccess                    ← URL rewriting
├── config/
│   └── database.php             ← Koneksi database (singleton)
├── database/
│   └── schema.sql               ← Struktur tabel + data dummy
└── app/
    ├── controllers/
    │   ├── Controller.php        ← Base Controller
    │   ├── DashboardController.php
    │   ├── CategoryController.php
    │   ├── ProductController.php
    │   ├── SupplierController.php
    │   └── TransactionController.php
    ├── models/
    │   ├── Model.php             ← Base Model
    │   ├── CategoryModel.php
    │   ├── ProductModel.php
    │   ├── SupplierModel.php
    │   └── TransactionModel.php
    └── views/
        ├── dashboard.php
        ├── layouts/
        │   └── main.php          ← Template utama (sidebar, navbar)
        ├── categories/
        │   ├── index.php
        │   └── edit.php
        ├── products/
        │   ├── index.php
        │   ├── create.php
        │   └── edit.php
        ├── suppliers/
        │   ├── index.php
        │   └── edit.php
        └── transactions/
            ├── index.php
            ├── create.php
            └── detail.php
```

---

## Cara Instalasi

### Persyaratan
- PHP >= 8.0
- MySQL / MariaDB
- Apache dengan `mod_rewrite` aktif (XAMPP / Laragon / dll)

### Langkah-langkah

**1. Letakkan folder di web root**
```bash
# XAMPP
cp -r ecommerce/ C:/xampp/htdocs/ecommerce

# Laragon
cp -r ecommerce/ C:/laragon/www/ecommerce
```

**2. Buat database dan jalankan skema**
```sql
-- Di phpMyAdmin atau MySQL CLI:
source /path/to/ecommerce/database/schema.sql
```
Atau buka file `database/schema.sql` di phpMyAdmin → Import.

**3. Sesuaikan konfigurasi database**

Edit file `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // ← sesuaikan
define('DB_PASS', '');          // ← sesuaikan
define('DB_NAME', 'ecommerce_db');
```

**4. Akses aplikasi**
```
http://localhost/ecommerce/
```

---

## Alur MVC

```
Browser Request
      ↓
  index.php  (Front Controller / Router)
      ↓
  Controller (misal: ProductController)
      ↓          ↑
   Model     (ambil/simpan data ke DB)
      ↓
   View      (render HTML ke browser)
```

### Contoh Alur: Tambah Produk
1. User akses `index.php?page=products&action=create`
2. **Router** (`index.php`) membaca parameter → memanggil `ProductController::create()`
3. **Controller** memvalidasi input POST, memanggil `ProductModel::create()`
4. **Model** menyimpan data ke tabel `products`
5. **Controller** redirect ke daftar produk dengan flash message sukses
6. **View** `products/index.php` dirender melalui `layouts/main.php`

---

## Teknologi

- **Backend**: PHP 8+ (OOP, PDO/MySQLi, MVC Pattern)
- **Database**: MySQL dengan relasi FK (kategori, supplier, produk, transaksi)
- **Frontend**: HTML5, CSS3 (custom design system, dark theme), Vanilla JavaScript
- **Fonts**: Plus Jakarta Sans + Space Grotesk (Google Fonts)

---

## Keamanan yang Diterapkan

- `htmlspecialchars()` pada semua output (XSS prevention)
- Prepared Statements dengan `bind_param()` (SQL Injection prevention)
- `strip_tags()` + `trim()` pada semua input
- Session-based flash messages
- `.htaccess` memblokir akses langsung ke folder sensitif
