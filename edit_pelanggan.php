<?php
include "cek_session.php";
include "koneksi.php";
require "models/Model.php";
require "models/Pelanggan.php";

$pelangganModel = new Pelanggan($koneksi);

if (!isset($_GET['id'])) {
    header("Location: pelanggan.php");
    exit();
}

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pelangganModel->update($id, [
        'nama_pelanggan' => $_POST['nama_pelanggan'],
        'no_hp'          => $_POST['no_hp'],
        'alamat'         => $_POST['alamat'],
        'email'          => $_POST['email'],
    ]);

    header("Location: pelanggan.php?status=edit");
    exit();
}

$data = $pelangganModel->find($id);

if (!$data) {
    header("Location: pelanggan.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pelanggan — Laundrykan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="app-layout">
        <?php include "sidebar.php"; ?>

        <main class="main-content">
            <header class="topbar">
                <div>
                    <span class="eyebrow">Admin / Data Pelanggan</span>
                    <h1>Edit Pelanggan</h1>
                </div>
            </header>

            <div class="page-body">
                <form method="POST" action="edit_pelanggan.php?id=<?php echo $data['id']; ?>" class="form-data">
                    <label>Nama Pelanggan</label>
                    <input type="text" name="nama_pelanggan" value="<?php echo htmlspecialchars($data['nama_pelanggan']); ?>" required>

                    <label>No. HP</label>
                    <input type="text" name="no_hp" value="<?php echo htmlspecialchars($data['no_hp']); ?>" required>

                    <label>Alamat</label>
                    <textarea name="alamat" rows="3"><?php echo htmlspecialchars($data['alamat']); ?></textarea>

                    <label>Email (opsional)</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($data['email'] ?? ''); ?>">

                    <div class="aksi-form">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="pelanggan.php" class="btn btn-batal">Batal</a>
                    </div>
                </form>
            </div>
        </main>
    </div>

</body>
</html>
