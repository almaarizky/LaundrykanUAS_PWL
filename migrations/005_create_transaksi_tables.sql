-- Tabel transaksi (kepala nota) dan transaksi_detail (rincian item),
-- dipakai saat isi keranjang belanja di-checkout menjadi transaksi nyata.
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
