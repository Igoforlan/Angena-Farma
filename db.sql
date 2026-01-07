-- db.sql
CREATE DATABASE IF NOT EXISTS klinik_apotek CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE klinik_apotek;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  nama VARCHAR(100),
  role ENUM('admin','kasir') DEFAULT 'kasir'
);

CREATE TABLE IF NOT EXISTS obat (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(50) UNIQUE NOT NULL,
  nama VARCHAR(150) NOT NULL,
  satuan VARCHAR(50),
  harga_beli DECIMAL(12,2),
  harga_jual DECIMAL(12,2),
  stok INT DEFAULT 0,
  foto VARCHAR(255) DEFAULT 'default.png',
  keterangan TEXT
);

CREATE TABLE IF NOT EXISTS penjualan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nomor VARCHAR(100) UNIQUE NOT NULL,
  tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
  total DECIMAL(12,2) DEFAULT 0,
  diterima DECIMAL(12,2) DEFAULT 0,
  kembalian DECIMAL(12,2) DEFAULT 0,
  kasir_id INT,
  FOREIGN KEY (kasir_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS penjualan_detail (
  id INT AUTO_INCREMENT PRIMARY KEY,
  penjualan_id INT,
  obat_id INT,
  qty INT DEFAULT 0,
  harga DECIMAL(12,2) DEFAULT 0,
  subtotal DECIMAL(12,2) DEFAULT 0,
  FOREIGN KEY (penjualan_id) REFERENCES penjualan(id) ON DELETE CASCADE,
  FOREIGN KEY (obat_id) REFERENCES obat(id) ON DELETE SET NULL
);

-- sample users
INSERT INTO users (username, password, nama, role) VALUES
('admin', MD5('admin123'), 'Administrator', 'admin'),
('kasir1', MD5('kasir123'), 'Kasir Satu', 'kasir');

-- sample obat (foto filenames must be placed in assets/img/)
INSERT INTO obat (kode, nama, satuan, harga_beli, harga_jual, stok, foto, keterangan) VALUES
('OBT001','Paracetamol 500mg','Box',10000,15000,50,'obat1.jpg','Obat penurun demam'),
('OBT002','Amoxicillin 500mg','Strip',20000,30000,30,'obat2.jpg','Antibiotik'),
('OBT003','Vitamin C 1000mg','Botol',5000,8000,40,'obat3.jpg','Vitamin untuk daya tahan tubuh');
