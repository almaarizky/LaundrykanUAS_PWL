<?php
include "cek_session.php";
include "koneksi.php";
require "models/Model.php";
require "models/Pelanggan.php";

$pelangganModel = new Pelanggan($koneksi);

if (isset($_GET['hapus'])) {
    $pelangganModel->softDelete($_GET['hapus']);
    header("Location: pelanggan.php?status=hapus");
    exit();
}

$keyword = isset($_GET['cari']) ? $_GET['cari'] : "";
$data_pelanggan = $pelangganModel->getAll($keyword);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan — Laundrykan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="app-layout">
        <?php include "sidebar.php"; ?>

        <main class="main-content">
            <header class="topbar">
                <div>
                    <span class="eyebrow">Admin / Data Pelanggan</span>
                    <h1>Data Pelanggan</h1>
                </div>
                <a href="tambah_pelanggan.php" class="btn btn-primary">+ Tambah Pelanggan</a>
            </header>

            <div class="page-body">

                <?php if (isset($_GET['status'])) { ?>
                    <div class="pesan-sukses">
                        <?php
                        if ($_GET['status'] == 'tambah') echo "Data pelanggan baru berhasil ditambahkan.";
                        if ($_GET['status'] == 'edit') echo "Data pelanggan berhasil diubah.";
                        if ($_GET['status'] == 'hapus') echo "Data pelanggan berhasil dihapus (soft delete).";
                        ?>
                    </div>
                <?php } ?>

                <form method="GET" action="pelanggan.php" class="form-cari">
                    <input type="text" name="cari" placeholder="Cari nama atau no. HP..." value="<?php echo htmlspecialchars($keyword); ?>">
                    <button type="submit">Cari</button>
                </form>

                <div class="tabel-wrap">
                    <table class="tabel-data">
                        <thead>
                            <tr>
                                <th>Nama Pelanggan</th>
                                <th>No. HP</th>
                                <th>Alamat</th>
                                <th>Email</th>
                                <th>Terdaftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($data_pelanggan) > 0) {
                                while ($baris = mysqli_fetch_assoc($data_pelanggan)) {
                            ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($baris['nama_pelanggan']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($baris['no_hp']); ?></td>
                                    <td><?php echo htmlspecialchars($baris['alamat']); ?></td>
                                    <td><?php echo $baris['email'] ? htmlspecialchars($baris['email']) : '<span class="teks-samar">-</span>'; ?></td>
                                    <td><?php echo date('d M Y', strtotime($baris['tanggal_daftar'])); ?></td>
                                    <td class="kolom-aksi">
                                        <a href="edit_pelanggan.php?id=<?php echo $baris['id']; ?>" class="btn btn-edit">Edit</a>
                                        <a href="pelanggan.php?hapus=<?php echo $baris['id']; ?>" class="btn btn-hapus" onclick="return confirm('Yakin ingin menghapus pelanggan ini?');">Hapus</a>
                                    </td>
                                </tr>
                            <?php
                                }
                            } else {
                            ?>
                                <tr>
                                    <td colspan="6" class="tidak-ada">Belum ada data pelanggan.</td>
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
