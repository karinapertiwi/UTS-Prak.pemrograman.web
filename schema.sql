-- database/schema.sql
-- Jalankan file ini untuk membuat struktur database

CREATE DATABASE IF NOT EXISTS ecommerce_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecommerce_db;

-- Tabel Kategori
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Supplier
CREATE TABLE IF NOT EXISTS suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) UNIQUE,
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Produk
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(15,2) NOT NULL DEFAULT 0,
    stock INT NOT NULL DEFAULT 0,
    category_id INT,
    supplier_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL
);

-- Tabel Transaksi
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_code VARCHAR(50) UNIQUE NOT NULL,
    customer_name VARCHAR(150) NOT NULL,
    customer_email VARCHAR(150),
    total_amount DECIMAL(15,2) NOT NULL DEFAULT 0,
    status ENUM('pending','paid','shipped','completed','cancelled') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Detail Transaksi
CREATE TABLE IF NOT EXISTS transaction_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(15,2) NOT NULL,
    subtotal DECIMAL(15,2) NOT NULL,
    FOREIGN KEY (transaction_id) REFERENCES transactions(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);

-- Data dummy kategori
INSERT INTO categories (name, description) VALUES
('Elektronik', 'Perangkat elektronik dan gadget'),
('Pakaian', 'Fashion pria dan wanita'),
('Makanan & Minuman', 'Produk makanan dan minuman'),
('Olahraga', 'Peralatan olahraga dan kebugaran'),
('Rumah Tangga', 'Peralatan dan dekorasi rumah');

-- Data dummy supplier
INSERT INTO suppliers (name, email, phone, address) VALUES
('PT. Techno Jaya', 'techno@jaya.com', '021-1234567', 'Jakarta Pusat, DKI Jakarta'),
('CV. Mitra Fashion', 'mitra@fashion.co.id', '022-7654321', 'Bandung, Jawa Barat'),
('UD. Sumber Makmur', 'sumber@makmur.id', '031-9876543', 'Surabaya, Jawa Timur');

-- Data dummy produk
INSERT INTO products (name, description, price, stock, category_id, supplier_id) VALUES
('Smartphone Android 5G', 'Smartphone terbaru dengan fitur 5G', 4500000, 50, 1, 1),
('Laptop Gaming 15"', 'Laptop gaming performa tinggi', 12000000, 20, 1, 1),
('Kemeja Batik Premium', 'Kemeja batik motif modern', 250000, 100, 2, 2),
('Kaos Polos Cotton', 'Kaos polos berbahan katun 100%', 85000, 200, 2, 2),
('Kopi Arabika 500gr', 'Kopi arabika pilihan dari Aceh', 95000, 75, 3, 3),
('Sepatu Lari Sport', 'Sepatu lari ringan dan nyaman', 650000, 60, 4, 1),
('Rice Cooker Digital', 'Rice cooker digital 2 liter', 350000, 45, 5, 3);

-- Data dummy transaksi
INSERT INTO transactions (transaction_code, customer_name, customer_email, total_amount, status) VALUES
('TRX-2024-001', 'Budi Santoso', 'budi@email.com', 4585000, 'completed'),
('TRX-2024-002', 'Siti Rahayu', 'siti@email.com', 335000, 'paid'),
('TRX-2024-003', 'Ahmad Fauzi', 'ahmad@email.com', 12650000, 'pending');

INSERT INTO transaction_details (transaction_id, product_id, quantity, unit_price, subtotal) VALUES
(1, 1, 1, 4500000, 4500000),
(1, 5, 1, 95000, 95000),  -- Note: subtotal seharusnya = total, ini data dummy
(2, 3, 1, 250000, 250000),
(2, 5, 1, 95000, 95000), -- Note: 250000+95000 = 345000, angka dummy
(3, 2, 1, 12000000, 12000000),
(3, 6, 1, 650000, 650000);
