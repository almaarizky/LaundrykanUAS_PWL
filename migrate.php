<?php
require "koneksi.php";


mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS migrations (
    id INT(11) NOT NULL AUTO_INCREMENT,
    migration VARCHAR(191) NOT NULL,
    dijalankan_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
)");

$sudah_jalan = [];
$cek = mysqli_query($koneksi, "SELECT migration FROM migrations");
while ($baris = mysqli_fetch_assoc($cek)) {
    $sudah_jalan[] = $baris['migration'];
}

$folder = __DIR__ . "/migrations";
$file_migrasi = glob($folder . "/*.sql");
sort($file_migrasi);

$log = [];

foreach ($file_migrasi as $path) {
    $nama_file = basename($path);

    if (in_array($nama_file, $sudah_jalan)) {
        $log[] = ["skip", "$nama_file — dilewati (sudah pernah dijalankan)"];
        continue;
    }

    $sql = file_get_contents($path);

    if (mysqli_multi_query($koneksi, $sql)) {
        do {
            if ($result = mysqli_store_result($koneksi)) {
                mysqli_free_result($result);
            }
        } while (mysqli_more_results($koneksi) && mysqli_next_result($koneksi));

        $namaAman = mysqli_real_escape_string($koneksi, $nama_file);
        mysqli_query($koneksi, "INSERT INTO migrations (migration) VALUES ('$namaAman')");
        $log[] = ["ok", "$nama_file — berhasil dijalankan"];
    } else {
        $log[] = ["gagal", "$nama_file — GAGAL: " . mysqli_error($koneksi)];
    }
}

if (empty($file_migrasi)) {
    $log[] = ["skip", "Tidak ada file migration ditemukan di folder migrations/."];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Migration — Laundrykan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="setup-screen">
        <div class="setup-box">
            <span class="eyebrow">Setup Database</span>
            <h2>Menjalankan Migration</h2>
            <p class="login-sub">Berikut hasil eksekusi setiap file migration di folder <code>migrations/</code>.</p>

            <ul class="log-list">
                <?php foreach ($log as $item) : ?>
                    <li class="log-item log-<?php echo $item[0]; ?>"><?php echo htmlspecialchars($item[1]); ?></li>
                <?php endforeach; ?>
            </ul>

            <div class="setup-aksi">
                <a href="seed.php" class="btn btn-primary">Lanjut Jalankan Seeder &rarr;</a>
                <a href="login.php" class="btn btn-batal">Ke Halaman Login</a>
            </div>
        </div>
    </div>
</body>
</html>
