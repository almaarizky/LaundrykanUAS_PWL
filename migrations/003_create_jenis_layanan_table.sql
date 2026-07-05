-- Tabel jenis layanan laundry (ditambah kolom deleted_at untuk soft delete)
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
