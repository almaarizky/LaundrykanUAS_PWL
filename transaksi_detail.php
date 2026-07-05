<?php
include "cek_session.php";
include "koneksi.php";
require "models/Model.php";
require "models/Transaksi.php";

if (!isset($_GET['id'])) {
    header("Location: transaksi.php");
    exit();
}

$transaksiModel = new Transaksi($koneksi);
$transaksi = $transaksiModel->find($_GET['id']);

if (!$transaksi) {
    header("Location: transaksi.php");
    exit();
}

$detail = $transaksiModel->detail($_GET['id']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi — Laundrykan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="app-layout">
        <?php include "sidebar.php"; ?>

        <main class="main-content">
            <header class="topbar">
                <div>
                    <span class="eyebrow">Admin / Transaksi</span>
                    <h1>Detail Transaksi #TRX<?php echo str_pad($transaksi['id'], 4, '0', STR_PAD_LEFT); ?></h1>
                </div>
                <a href="transaksi.php" class="btn btn-batal">&larr; Kembali</a>
            </header>

            <div class="page-body">

                <?php if (isset($_GET['status']) && $_GET['status'] == 'checkout_sukses') { ?>
                    <div class="pesan-sukses">Transaksi berhasil dibuat dari keranjang belanja.</div>
                <?php } ?>

                <div class="kartu-ringkasan" style="margin-bottom: 26px;">
                    <div class="kartu">
                        <h3>Pelanggan</h3>
                        <p class="angka" style="font-size: 18px;"><?php echo htmlspecialchars($transaksi['nama_pelanggan']); ?></p>
                    </div>
                    <div class="kartu">
                        <h3>Tanggal</h3>
                        <p class="angka" style="font-size: 18px;"><?php echo date('d M Y, H:i', strtotime($transaksi['tanggal'])); ?></p>
                    </div>
                    <div class="kartu">
                        <h3>Total</h3>
                        <p class="angka">Rp <?php echo number_format($transaksi['total'], 0, ',', '.'); ?></p>
                    </div>
                </div>

                <?php if (!empty($transaksi['catatan'])) : ?>
                    <p class="intro-text" style="margin-bottom: 18px;"><strong>Catatan:</strong> <?php echo htmlspecialchars($transaksi['catatan']); ?></p>
                <?php endif; ?>

                <div class="tabel-wrap">
                    <table class="tabel-data">
                        <thead>
                            <tr>
                                <th>Layanan</th>
                                <th>Harga Satuan</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($item = mysqli_fetch_assoc($detail)) { ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($item['nama_layanan']); ?></strong></td>
                                    <td>Rp <?php echo number_format($item['harga_satuan'], 0, ',', '.'); ?></td>
                                    <td><?php echo $item['qty']; ?></td>
                                    <td>Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></td>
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
