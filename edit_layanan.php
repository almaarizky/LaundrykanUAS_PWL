<?php
include "cek_session.php";
include "koneksi.php";
require "models/Model.php";
require "models/Layanan.php";

$layananModel = new Layanan($koneksi);

if (!isset($_GET['id'])) {
    header("Location: layanan.php");
    exit();
}

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $layananModel->update($id, [
        'nama_layanan' => $_POST['nama_layanan'],
        'kategori'     => $_POST['kategori'],
        'harga'        => $_POST['harga'],
        'satuan'       => $_POST['satuan'],
        'estimasi'     => $_POST['estimasi'],
        'keterangan'   => $_POST['keterangan'],
    ]);

    header("Location: layanan.php?status=edit");
    exit();
}

$data = $layananModel->find($id);

if (!$data) {
    header("Location: layanan.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Layanan — Laundrykan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="app-layout">
        <?php include "sidebar.php"; ?>

        <main class="main-content">
            <header class="topbar">
                <div>
                    <span class="eyebrow">Admin / Data Layanan</span>
                    <h1>Edit Jenis Layanan</h1>
                </div>
            </header>

            <div class="page-body">
                <form method="POST" action="edit_layanan.php?id=<?php echo $data['id']; ?>" class="form-data">
                    <label>Nama Layanan</label>
                    <input type="text" name="nama_layanan" value="<?php echo htmlspecialchars($data['nama_layanan']); ?>" required>

                    <label>Kategori</label>
                    <input type="text" name="kategori" value="<?php echo htmlspecialchars($data['kategori']); ?>" required>

                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" min="0" step="500" value="<?php echo $data['harga']; ?>" required>

                    <label>Satuan</label>
                    <select name="satuan" required>
                        <option value="per kg" <?php if ($data['satuan'] == 'per kg') echo 'selected'; ?>>per kg</option>
                        <option value="per pcs" <?php if ($data['satuan'] == 'per pcs') echo 'selected'; ?>>per pcs</option>
                        <option value="per set" <?php if ($data['satuan'] == 'per set') echo 'selected'; ?>>per set</option>
                    </select>

                    <label>Estimasi Pengerjaan</label>
                    <input type="text" name="estimasi" value="<?php echo htmlspecialchars($data['estimasi']); ?>" required>

                    <label>Keterangan</label>
                    <textarea name="keterangan" rows="3"><?php echo htmlspecialchars($data['keterangan']); ?></textarea>

                    <div class="aksi-form">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="layanan.php" class="btn btn-batal">Batal</a>
                    </div>
                </form>
            </div>
        </main>
    </div>

</body>
</html>
