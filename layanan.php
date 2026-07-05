<?php
include "cek_session.php";
include "koneksi.php";
require "models/Model.php";
require "models/Layanan.php";

$layananModel = new Layanan($koneksi);

if (isset($_GET['hapus'])) {
    $layananModel->softDelete($_GET['hapus']);
    header("Location: layanan.php?status=hapus");
    exit();
}

$keyword = isset($_GET['cari']) ? $_GET['cari'] : "";
$data_layanan = $layananModel->getAll($keyword);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Layanan — Laundrykan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="app-layout">
        <?php include "sidebar.php"; ?>

        <main class="main-content">
            <header class="topbar">
                <div>
                    <span class="eyebrow">Admin / Data Layanan</span>
                    <h1>Data Jenis Layanan</h1>
                </div>
                <div class="grup-tombol-topbar">
                    <a href="export_layanan_pdf.php<?php echo $keyword !== '' ? '?cari=' . urlencode($keyword) : ''; ?>" class="btn btn-outline" target="_blank">Export PDF</a>
                    <a href="tambah_layanan.php" class="btn btn-primary">+ Tambah Layanan</a>
                </div>
            </header>

            <div class="page-body">

                <?php if (isset($_GET['status'])) { ?>
                    <div class="pesan-sukses">
                        <?php
                        if ($_GET['status'] == 'tambah') echo "Data layanan baru berhasil ditambahkan.";
                        if ($_GET['status'] == 'edit') echo "Data layanan berhasil diubah.";
                        if ($_GET['status'] == 'hapus') echo "Data layanan berhasil dihapus (soft delete).";
                        if ($_GET['status'] == 'keranjang') echo "Layanan berhasil ditambahkan ke keranjang.";
                        ?>
                    </div>
                <?php } ?>

                <form method="GET" action="layanan.php" class="form-cari">
                    <input type="text" name="cari" placeholder="Cari nama layanan atau kategori..." value="<?php echo htmlspecialchars($keyword); ?>">
                    <button type="submit">Cari</button>
                </form>

                <div class="tabel-wrap">
                    <table class="tabel-data">
                        <thead>
                            <tr>
                                <th>Nama Layanan</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Estimasi</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($data_layanan) > 0) {
                                while ($baris = mysqli_fetch_assoc($data_layanan)) {
                            ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($baris['nama_layanan']); ?></strong></td>
                                    <td><span class="pill"><?php echo htmlspecialchars($baris['kategori']); ?></span></td>
                                    <td class="kolom-harga">
                                        Rp <?php echo number_format($baris['harga'], 0, ',', '.'); ?>
                                        <span><?php echo htmlspecialchars($baris['satuan']); ?></span>
                                    </td>
                                    <td><?php echo htmlspecialchars($baris['estimasi']); ?></td>
                                    <td><?php echo htmlspecialchars($baris['keterangan']); ?></td>
                                    <td class="kolom-aksi">
                                        <a href="cart_action.php?tambah=<?php echo $baris['id']; ?>&redirect=layanan.php" class="btn btn-keranjang">+ Keranjang</a>
                                        <a href="edit_layanan.php?id=<?php echo $baris['id']; ?>" class="btn btn-edit">Edit</a>
                                        <a href="layanan.php?hapus=<?php echo $baris['id']; ?>" class="btn btn-hapus" onclick="return confirm('Yakin ingin menghapus layanan ini?');">Hapus</a>
                                    </td>
                                </tr>
                            <?php
                                }
                            } else {
                            ?>
                                <tr>
                                    <td colspan="6" class="tidak-ada">Belum ada data layanan.</td>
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
