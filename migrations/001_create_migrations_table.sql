-- Tabel penanda migration yang sudah dijalankan (dibuat otomatis oleh migrate.php,
-- file ini disimpan sebagai dokumentasi struktur awal saja).
CREATE TABLE IF NOT EXISTS migrations (
    id INT(11) NOT NULL AUTO_INCREMENT,
    migration VARCHAR(191) NOT NULL,
    dijalankan_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);
