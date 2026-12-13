-- Database Midnight Cafe
-- PERHATIAN: import ulang file ini akan menghapus semua data lama.
CREATE DATABASE IF NOT EXISTS bento_kopi_jamal CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE bento_kopi_jamal;

DROP TABLE IF EXISTS payments, order_details, orders, products, categories, `tables`, users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','pegawai') NOT NULL DEFAULT 'pegawai'
) ENGINE=InnoDB;

CREATE TABLE `tables` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_number INT NOT NULL UNIQUE,
    qr_token VARCHAR(64) NOT NULL UNIQUE,
    is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    price INT UNSIGNED NOT NULL,
    image VARCHAR(255) NULL,
    is_available TINYINT(1) NOT NULL DEFAULT 1,
    FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_id INT NOT NULL,
    order_code VARCHAR(20) NOT NULL UNIQUE,
    customer_name VARCHAR(100) NOT NULL,
    total INT UNSIGNED NOT NULL DEFAULT 0,
    status ENUM('menunggu_pembayaran','diproses','selesai','batal') NOT NULL DEFAULT 'menunggu_pembayaran',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (table_id) REFERENCES `tables`(id)
) ENGINE=InnoDB;

CREATE TABLE order_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    qty INT UNSIGNED NOT NULL,
    price INT UNSIGNED NOT NULL,
    subtotal INT UNSIGNED NOT NULL,
    note VARCHAR(255) NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

-- Satu pesanan satu pembayaran; upload ulang = update baris yang sama
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL UNIQUE,
    proof_image VARCHAR(255) NOT NULL,
    status ENUM('menunggu','diterima','ditolak') NOT NULL DEFAULT 'menunggu',
    verified_by INT NULL,
    verified_at DATETIME NULL,
    reject_reason VARCHAR(255) NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (verified_by) REFERENCES users(id)
) ENGINE=InnoDB;

-- ===== DATA DUMMY =====
INSERT INTO users (name, username, password, role) VALUES
('Admin Cafe', 'admin', '$2y$10$uoVzOT/m/kIRn2.FvYZq6.AZms9aTf/KW0QPHuxylmbAUp1DtRpFS', 'admin'),
('Pegawai Satu', 'pegawai', '$2y$10$QKsTnKapaKLvN5Hjp9Yc9.TRIoYdtNcdZeWP/Fkmt5v1m0p9X9Ha6', 'pegawai');

INSERT INTO `tables` (table_number, qr_token) VALUES
(1,'a8085e734fbdc4c79c8e9f20fb085f78'),
(2,'ea3e00cd468c9aef7d2fe02fbd92bc5b'),
(3,'b941b24e4f8570aaf0b0db714cba8c93'),
(4,'33ae00b751700066c86b39354c313c95'),
(5,'72d76ee782028d878ba53e6aafc6cfa7');

INSERT INTO categories (name) VALUES ('Kopi'), ('Non-Kopi'), ('Makanan'), ('Camilan');

INSERT INTO products (category_id, name, price) VALUES
(1,'Espresso',15000),
(1,'Americano',18000),
(1,'Cafe Latte',25000),
(1,'Kopi Susu Gula Aren',22000),
(2,'Matcha Latte',26000),
(2,'Cokelat Panas',23000),
(2,'Es Teh Lemon',15000),
(3,'Nasi Goreng Jamal',30000),
(3,'Mie Goreng Spesial',28000),
(4,'Kentang Goreng',18000),
(4,'Roti Bakar Cokelat',17000),
(4,'Pisang Goreng Keju',16000);

INSERT INTO orders (table_id, order_code, customer_name, total, status, created_at) VALUES
(1,'BKJ-7F3A9K','Budi',55000,'selesai','2026-12-08 19:15:00'),
(2,'BKJ-Q2M8XD','Sari',52000,'diproses','2026-12-09 20:40:00'),
(3,'BKJ-H5T1RB','Andi',30000,'menunggu_pembayaran','2026-12-10 21:05:00');

INSERT INTO order_details (order_id, product_id, qty, price, subtotal, note) VALUES
(1,3,1,25000,25000,NULL),
(1,8,1,30000,30000,'Pedas'),
(2,5,2,26000,52000,'Less sugar'),
(3,7,2,15000,30000,NULL);

INSERT INTO payments (order_id, proof_image, status, verified_by, verified_at) VALUES
(1,'contoh_bukti_1.jpg','diterima',2,'2026-12-08 19:18:00'),
(2,'contoh_bukti_2.jpg','diterima',2,'2026-12-09 20:43:00');
