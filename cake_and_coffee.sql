-- database/cake_and_coffee.sql
-- Database: cake_and_coffee
-- Jalankan file ini di phpMyAdmin atau MySQL CLI

CREATE DATABASE IF NOT EXISTS cake_and_coffee CHARACTER SET utf8 COLLATE utf8_general_ci;
USE cake_and_coffee;

-- ─── Tabel Users ─────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nama       VARCHAR(100) NOT NULL,
    username   VARCHAR(50)  NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ─── Tabel Kategori ───────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ─── Tabel Supplier ───────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS supplier (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_supplier VARCHAR(150) NOT NULL,
    alamat TEXT,
    telepon VARCHAR(20),
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ─── Tabel Produk ─────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_kategori INT NOT NULL,
    id_supplier INT NOT NULL,
    nama_produk VARCHAR(150) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(10,2) NOT NULL DEFAULT 0,
    stok INT NOT NULL DEFAULT 0,
    gambar VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id) ON DELETE CASCADE,
    FOREIGN KEY (id_supplier) REFERENCES supplier(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ─── Tabel Transaksi ──────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_transaksi VARCHAR(50) UNIQUE NOT NULL,
    nama_pembeli VARCHAR(150) NOT NULL,
    tanggal DATE NOT NULL,
    total DECIMAL(10,2) NOT NULL DEFAULT 0,
    status ENUM('pending','proses','selesai','batal') DEFAULT 'pending',
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ─── Tabel Detail Transaksi ───────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS detail_transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_transaksi INT NOT NULL,
    id_produk INT NOT NULL,
    jumlah INT NOT NULL DEFAULT 1,
    harga_satuan DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_transaksi) REFERENCES transaksi(id) ON DELETE CASCADE,
    FOREIGN KEY (id_produk) REFERENCES produk(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ─── Data: Users ──────────────────────────────────────────────────────────────
-- Login: admin / admin123
INSERT INTO users (nama, username, password) VALUES
('Administrator', 'admin', '$2y$10$1DvL.beYPQYQ44TekkrNleB5YpkkPz0TDHxj09RTr9qGRRjjbQrg6');

-- ─── Data: Kategori ───────────────────────────────────────────────────────────
INSERT INTO kategori (nama_kategori, deskripsi) VALUES
('Kue',              'Berbagai pilihan kue lezat'),
('Coffee',           'Minuman kopi pilihan'),
('Pastry',           'Pastry dan croissant segar'),
('Minuman Non-Kopi', 'Teh, jus, dan minuman lainnya');

-- ─── Data: Supplier ───────────────────────────────────────────────────────────
INSERT INTO supplier (nama_supplier, alamat, telepon, email) VALUES
('PT Tepung Makmur',    'Jl. Industri No.12, Bandung', '022-1234567', 'tepungmakmur@email.com'),
('CV Arabika Nusantara','Jl. Kopi Raya No.5, Jakarta', '021-9876543', 'arabika@email.com'),
('UD Susu Segar',       'Jl. Peternakan No.8, Lembang','022-5554433', 'sususegar@email.com');

-- ─── Data: Produk ─────────────────────────────────────────────────────────────
INSERT INTO produk (id_kategori, id_supplier, nama_produk, deskripsi, harga, stok) VALUES
(1, 1, 'Black Forest Cake', 'Kue lapis coklat dengan ceri segar',          185000, 10),
(1, 1, 'Red Velvet Cake',   'Kue merah lembut dengan cream cheese frosting',165000,  8),
(2, 2, 'Espresso',          'Kopi espresso murni dengan crema tebal',        25000, 50),
(2, 2, 'Cappuccino',        'Espresso dengan susu berbusa creamy',           32000, 50),
(3, 1, 'Croissant Butter',  'Croissant renyah dengan mentega premium',       22000, 20),
(4, 3, 'Matcha Latte',      'Matcha Jepang dengan susu segar hangat',        35000, 30);

-- ─── Data: Transaksi ──────────────────────────────────────────────────────────
INSERT INTO transaksi (kode_transaksi, nama_pembeli, tanggal, total, status) VALUES
('TRX-001', 'Budi Santoso', '2026-04-20', 210000, 'selesai'),
('TRX-002', 'Siti Rahayu',  '2026-04-22',  89000, 'proses'),
('TRX-003', 'Ahmad Fauzi',  '2026-04-24', 350000, 'pending');

INSERT INTO detail_transaksi (id_transaksi, id_produk, jumlah, harga_satuan, subtotal) VALUES
(1, 1, 1, 185000, 185000),
(1, 3, 1,  25000,  25000),
(2, 4, 1,  32000,  32000),
(2, 5, 2,  22000,  44000),
(2, 3, 1,  25000,  25000),
(3, 2, 1, 165000, 165000),
(3, 4, 3,  32000,  96000),
(3, 6, 1,  35000,  35000);
