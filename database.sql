

CREATE DATABASE IF NOT EXISTS db_laundry;
USE db_laundry;

CREATE TABLE IF NOT EXISTS migrations (
    id INT(11) NOT NULL AUTO_INCREMENT,
    migration VARCHAR(191) NOT NULL,
    dijalankan_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);
INSERT INTO migrations (migration) VALUES
('001_create_migrations_table.sql'),
('002_create_admin_table.sql'),
('003_create_jenis_layanan_table.sql'),
('004_create_pelanggan_table.sql'),
('005_create_transaksi_tables.sql');

CREATE TABLE IF NOT EXISTS admin (
    id INT(11) NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY (username)
);

INSERT INTO admin (username, password, nama_lengkap) VALUES
('admin', '$2y$10$Ryy1VJYDWMp9JYLxJ5JUoOt5H8JPEV06l.2snY3pqhRDmcr8pQwrm', 'Administrator');

CREATE TABLE IF NOT EXISTS jenis_layanan (
    id INT(11) NOT NULL AUTO_INCREMENT,
    nama_layanan VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    satuan VARCHAR(20) NOT NULL,
    estimasi VARCHAR(50) NOT NULL,
    keterangan TEXT,
    tanggal_input TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at DATETIME DEFAULT NULL,
    PRIMARY KEY (id)
);

INSERT INTO jenis_layanan (nama_layanan, kategori, harga, satuan, estimasi, keterangan) VALUES
('Cuci Reguler', 'Cuci Kering', 7000, 'per kg', '2 hari', 'Cuci dan kering tanpa setrika'),
('Cuci Setrika', 'Cuci Setrika', 9000, 'per kg', '2 hari', 'Cuci, kering, dan setrika rapi'),
('Cuci Express', 'Cuci Kilat', 15000, 'per kg', '6 jam', 'Selesai di hari yang sama'),
('Setrika Saja', 'Setrika', 5000, 'per kg', '1 hari', 'Khusus setrika tanpa cuci'),
('Dry Clean Jas', 'Dry Clean', 35000, 'per pcs', '3 hari', 'Khusus jas, blazer, dan bahan tebal'),
('Cuci Selimut/Bed Cover', 'Cuci Satuan', 25000, 'per pcs', '2 hari', 'Untuk selimut, bed cover, dan sprei besar');

CREATE TABLE IF NOT EXISTS pelanggan (
    id INT(11) NOT NULL AUTO_INCREMENT,
    nama_pelanggan VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    alamat TEXT,
    email VARCHAR(100) DEFAULT NULL,
    tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at DATETIME DEFAULT NULL,
    PRIMARY KEY (id)
);

INSERT INTO pelanggan (nama_pelanggan, no_hp, alamat, email) VALUES
('Sinta Ramadhani', '081234567801', 'Jl. Imam Bonjol No. 12, Semarang', 'sinta.r@example.com'),
('Budi Santoso', '081234567802', 'Jl. Pandanaran No. 8, Semarang', NULL),
('Dewi Anggraeni', '081234567803', 'Jl. Sriwijaya No. 21, Semarang', 'dewi.a@example.com');

CREATE TABLE IF NOT EXISTS transaksi (
    id INT(11) NOT NULL AUTO_INCREMENT,
    pelanggan_id INT(11) NOT NULL,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(12,2) NOT NULL DEFAULT 0,
    catatan VARCHAR(255) DEFAULT NULL,
    PRIMARY KEY (id),
    KEY fk_transaksi_pelanggan (pelanggan_id)
);

CREATE TABLE IF NOT EXISTS transaksi_detail (
    id INT(11) NOT NULL AUTO_INCREMENT,
    transaksi_id INT(11) NOT NULL,
    jenis_layanan_id INT(11) DEFAULT NULL,
    nama_layanan VARCHAR(100) NOT NULL,
    harga_satuan DECIMAL(10,2) NOT NULL,
    qty INT(11) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    PRIMARY KEY (id),
    KEY fk_detail_transaksi (transaksi_id)
);
