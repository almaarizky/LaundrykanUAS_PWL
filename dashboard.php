<?php
include "cek_session.php";
include "koneksi.php";
require "models/Model.php";
require "models/Layanan.php";
require "models/Pelanggan.php";
require "models/Transaksi.php";

$totalLayanan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM jenis_layanan WHERE deleted_at IS NULL"))['total'];
$totalPelanggan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pelanggan WHERE deleted_at IS NULL"))['total'];

$transaksiModel = new Transaksi($koneksi);
$totalTransaksi = $transaksiModel->hitungTotalTransaksi();
$totalPendapatan = $transaksiModel->hitungTotalPendapatan();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Laundrykan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="app-layout">
        <?php include "sidebar.php"; ?>

        <main class="main-content">
            <header class="topbar">
                <div>
                    <span class="eyebrow">Admin / Dashboard</span>
                    <h1>Dashboard</h1>
                </div>
            </header>

            <div class="page-body">
                <p class="intro-text">Selamat datang kembali, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>. Berikut ringkasan usaha Laundrykan saat ini.</p>

                <div class="kartu-ringkasan" style="margin-top: 24px;">
                    <div class="kartu">
                        <h3>Jenis Layanan</h3>
                        <p class="angka"><?php echo $totalLayanan; ?></p>
                    </div>
                    <div class="kartu">
                        <h3>Pelanggan Terdaftar</h3>
                        <p class="angka"><?php echo $totalPelanggan; ?></p>
                    </div>
                    <div class="kartu">
                        <h3>Total Transaksi</h3>
                        <p class="angka"><?php echo $totalTransaksi; ?></p>
                    </div>
                    <div class="kartu">
                        <h3>Total Pendapatan</h3>
                        <p class="angka">Rp <?php echo number_format($totalPendapatan, 0, ',', '.'); ?></p>
                    </div>
                </div>

                <div class="tautan-bawah">
                    Kelola jenis layanan di menu <a href="layanan.php">Data Layanan</a>, data pelanggan di menu <a href="pelanggan.php">Data Pelanggan</a>, buat pesanan lewat <a href="cart.php">Keranjang</a>, dan lihat riwayat penjualan di menu <a href="transaksi.php">Transaksi</a>.
                </div>
            </div>
        </main>
    </div>

</body>
</html>
