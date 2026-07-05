<?php
include "cek_session.php";
include "koneksi.php";
require "models/Model.php";
require "models/Pelanggan.php";

$pelangganModel = new Pelanggan($koneksi);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pelangganModel->create([
        'nama_pelanggan' => $_POST['nama_pelanggan'],
        'no_hp'          => $_POST['no_hp'],
        'alamat'         => $_POST['alamat'],
        'email'          => $_POST['email'],
    ]);

    header("Location: pelanggan.php?status=tambah");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pelanggan — Laundrykan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="app-layout">
        <?php include "sidebar.php"; ?>

        <main class="main-content">
            <header class="topbar">
                <div>
                    <span class="eyebrow">Admin / Data Pelanggan</span>
                    <h1>Tambah Pelanggan</h1>
                </div>
            </header>

            <div class="page-body">
                <form method="POST" action="tambah_pelanggan.php" class="form-data">
                    <label>Nama Pelanggan</label>
                    <input type="text" name="nama_pelanggan" placeholder="Contoh: Sinta Ramadhani" required>

                    <label>No. HP</label>
                    <input type="text" name="no_hp" placeholder="Contoh: 081234567890" required>

                    <label>Alamat</label>
                    <textarea name="alamat" rows="3" placeholder="Alamat lengkap pelanggan"></textarea>

                    <label>Email (opsional)</label>
                    <input type="email" name="email" placeholder="nama@email.com">

                    <div class="aksi-form">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="pelanggan.php" class="btn btn-batal">Batal</a>
                    </div>
                </form>
            </div>
        </main>
    </div>

</body>
</html>
