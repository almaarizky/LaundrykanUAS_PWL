<?php
require "koneksi.php";
require "models/Model.php";
require "models/Admin.php";
require "models/Layanan.php";
require "models/Pelanggan.php";

$log = [];

$adminModel = new Admin($koneksi);
if (!$adminModel->findByUsername('admin')) {
    $hash = password_hash('admin123', PASSWORD_BCRYPT);
    mysqli_query($koneksi, "INSERT INTO admin (username, password, nama_lengkap)
        VALUES ('admin', '$hash', 'Administrator')");
    $log[] = ["ok", "Akun admin default dibuat (username: admin / password: admin123)."];
} else {
    $log[] = ["skip", "Akun admin sudah ada, dilewati."];
}

$layananModel = new Layanan($koneksi);
$totalLayanan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM jenis_layanan"))['total'];

if ($totalLayanan == 0) {
    $contohLayanan = [
        ['nama_layanan' => 'Cuci Reguler',            'kategori' => 'Cuci Kering',  'harga' => 7000,  'satuan' => 'per kg',  'estimasi' => '2 hari', 'keterangan' => 'Cuci dan kering tanpa setrika'],
        ['nama_layanan' => 'Cuci Setrika',             'kategori' => 'Cuci Setrika', 'harga' => 9000,  'satuan' => 'per kg',  'estimasi' => '2 hari', 'keterangan' => 'Cuci, kering, dan setrika rapi'],
        ['nama_layanan' => 'Cuci Express',             'kategori' => 'Cuci Kilat',   'harga' => 15000, 'satuan' => 'per kg',  'estimasi' => '6 jam',  'keterangan' => 'Selesai di hari yang sama'],
        ['nama_layanan' => 'Setrika Saja',             'kategori' => 'Setrika',      'harga' => 5000,  'satuan' => 'per kg',  'estimasi' => '1 hari', 'keterangan' => 'Khusus setrika tanpa cuci'],
        ['nama_layanan' => 'Dry Clean Jas',            'kategori' => 'Dry Clean',    'harga' => 35000, 'satuan' => 'per pcs', 'estimasi' => '3 hari', 'keterangan' => 'Khusus jas, blazer, dan bahan tebal'],
        ['nama_layanan' => 'Cuci Selimut/Bed Cover',   'kategori' => 'Cuci Satuan',  'harga' => 25000, 'satuan' => 'per pcs', 'estimasi' => '2 hari', 'keterangan' => 'Untuk selimut, bed cover, dan sprei besar'],
    ];
    foreach ($contohLayanan as $item) {
        $layananModel->create($item);
    }
    $log[] = ["ok", count($contohLayanan) . " data jenis layanan contoh ditambahkan."];
} else {
    $log[] = ["skip", "Data jenis layanan sudah ada, dilewati."];
}

$pelangganModel = new Pelanggan($koneksi);
$totalPelanggan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pelanggan"))['total'];

if ($totalPelanggan == 0) {
    $contohPelanggan = [
        ['nama_pelanggan' => 'Sinta Ramadhani', 'no_hp' => '081234567801', 'alamat' => 'Jl. Imam Bonjol No. 12, Semarang', 'email' => 'sinta.r@example.com'],
        ['nama_pelanggan' => 'Budi Santoso',    'no_hp' => '081234567802', 'alamat' => 'Jl. Pandanaran No. 8, Semarang',  'email' => ''],
        ['nama_pelanggan' => 'Dewi Anggraeni',  'no_hp' => '081234567803', 'alamat' => 'Jl. Sriwijaya No. 21, Semarang',  'email' => 'dewi.a@example.com'],
    ];
    foreach ($contohPelanggan as $item) {
        $pelangganModel->create($item);
    }
    $log[] = ["ok", count($contohPelanggan) . " data pelanggan contoh ditambahkan."];
} else {
    $log[] = ["skip", "Data pelanggan sudah ada, dilewati."];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seeding — Laundrykan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="setup-screen">
        <div class="setup-box">
            <span class="eyebrow">Setup Database</span>
            <h2>Menjalankan Seeder</h2>
            <p class="login-sub">Berikut hasil pengisian data awal.</p>

            <ul class="log-list">
                <?php foreach ($log as $item) : ?>
                    <li class="log-item log-<?php echo $item[0]; ?>"><?php echo htmlspecialchars($item[1]); ?></li>
                <?php endforeach; ?>
            </ul>

            <div class="setup-aksi">
                <a href="login.php" class="btn btn-primary">Masuk ke Aplikasi &rarr;</a>
                <a href="migrate.php" class="btn btn-batal">Jalankan Ulang Migration</a>
            </div>
        </div>
    </div>
</body>
</html>
