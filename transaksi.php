<?php
include "cek_session.php";
include "koneksi.php";
require "models/Model.php";
require "models/Transaksi.php";

$transaksiModel = new Transaksi($koneksi);
$data_transaksi = $transaksiModel->getAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi — Laundrykan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="app-layout">
        <?php include "sidebar.php"; ?>

        <main class="main-content">
            <header class="topbar">
                <div>
                    <span class="eyebrow">Admin / Transaksi</span>
                    <h1>Riwayat Transaksi</h1>
                </div>
                <a href="cart.php" class="btn btn-primary">+ Buat Transaksi Baru</a>
            </header>

            <div class="page-body">

                <div class="tabel-wrap">
                    <table class="tabel-data">
                        <thead>
                            <tr>
                                <th>No. Transaksi</th>
                                <th>Pelanggan</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($data_transaksi) > 0) {
                                while ($baris = mysqli_fetch_assoc($data_transaksi)) {
                            ?>
                                <tr>
                                    <td><strong>#TRX<?php echo str_pad($baris['id'], 4, '0', STR_PAD_LEFT); ?></strong></td>
                                    <td><?php echo htmlspecialchars($baris['nama_pelanggan']); ?></td>
                                    <td><?php echo date('d M Y, H:i', strtotime($baris['tanggal'])); ?></td>
                                    <td class="kolom-harga">Rp <?php echo number_format($baris['total'], 0, ',', '.'); ?></td>
                                    <td class="kolom-aksi">
                                        <a href="transaksi_detail.php?id=<?php echo $baris['id']; ?>" class="btn btn-edit">Detail</a>
                                    </td>
                                </tr>
                            <?php
                                }
                            } else {
                            ?>
                                <tr>
                                    <td colspan="5" class="tidak-ada">Belum ada transaksi. Buat lewat menu <a href="cart.php">Keranjang</a>.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </main>
    </div>

</body>
</html>
