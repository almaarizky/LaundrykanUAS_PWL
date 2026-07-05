<?php
include "cek_session.php";
include "koneksi.php";
require "models/Model.php";
require "models/Layanan.php";
require "models/Pelanggan.php";
require "models/Cart.php";

$cart = new Cart($koneksi);
$items = $cart->items();
$total = $cart->total();

$pelangganModel = new Pelanggan($koneksi);
$daftarPelanggan = $pelangganModel->getAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang — Laundrykan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="app-layout">
        <?php include "sidebar.php"; ?>

        <main class="main-content">
            <header class="topbar">
                <div>
                    <span class="eyebrow">Admin / Keranjang</span>
                    <h1>Keranjang Belanja</h1>
                </div>
                <?php if (!empty($items)) : ?>
                    <a href="cart_action.php?kosongkan=1" class="btn btn-hapus" onclick="return confirm('Kosongkan seluruh keranjang?');">Kosongkan Keranjang</a>
                <?php endif; ?>
            </header>

            <div class="page-body">

                <?php if (isset($_GET['status'])) { ?>
                    <div class="pesan-<?php echo ($_GET['status'] == 'checkout_gagal') ? 'error' : 'sukses'; ?>">
                        <?php
                        if ($_GET['status'] == 'keranjang') echo "Layanan berhasil ditambahkan ke keranjang.";
                        if ($_GET['status'] == 'hapus') echo "Item berhasil dihapus dari keranjang.";
                        if ($_GET['status'] == 'kosong') echo "Keranjang sudah dikosongkan.";
                        if ($_GET['status'] == 'update') echo "Jumlah item berhasil diperbarui.";
                        if ($_GET['status'] == 'checkout_gagal') echo "Checkout gagal: pilih pelanggan dan pastikan keranjang tidak kosong.";
                        ?>
                    </div>
                <?php } ?>

                <?php if (empty($items)) : ?>

                    <div class="tabel-wrap">
                        <div class="tidak-ada" style="padding: 48px 0;">
                            Keranjang masih kosong. Tambahkan layanan lewat menu <a href="layanan.php">Data Layanan</a>.
                        </div>
                    </div>

                <?php else : ?>

                    <div class="tabel-wrap">
                        <table class="tabel-data">
                            <thead>
                                <tr>
                                    <th>Layanan</th>
                                    <th>Harga Satuan</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item) : ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($item['nama']); ?></strong>
                                            <div><span class="pill"><?php echo htmlspecialchars($item['kategori']); ?></span></div>
                                        </td>
                                        <td class="kolom-harga">
                                            Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?>
                                            <span><?php echo htmlspecialchars($item['satuan']); ?></span>
                                        </td>
                                        <td>
                                            <form method="POST" action="cart_action.php" class="form-qty">
                                                <input type="hidden" name="aksi" value="update">
                                                <input type="hidden" name="id_layanan" value="<?php echo $item['id']; ?>">
                                                <input type="number" name="qty" value="<?php echo $item['qty']; ?>" min="1" class="input-qty">
                                                <button type="submit" class="btn btn-outline btn-kecil">Update</button>
                                            </form>
                                        </td>
                                        <td class="kolom-harga">Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></td>
                                        <td class="kolom-aksi">
                                            <a href="cart_action.php?hapus=<?php echo $item['id']; ?>" class="btn btn-hapus" onclick="return confirm('Hapus item ini dari keranjang?');">Hapus</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="kotak-total">
                        <span>Total Keranjang</span>
                        <span class="angka-total">Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
                    </div>

                    <form method="POST" action="cart_action.php" class="form-data" style="margin-top: 22px;">
                        <input type="hidden" name="aksi" value="checkout">

                        <label>Pelanggan</label>
                        <select name="pelanggan_id" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            <?php
                            if ($daftarPelanggan && mysqli_num_rows($daftarPelanggan) > 0) {
                                mysqli_data_seek($daftarPelanggan, 0);
                                while ($p = mysqli_fetch_assoc($daftarPelanggan)) {
                            ?>
                                <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['nama_pelanggan']); ?> — <?php echo htmlspecialchars($p['no_hp']); ?></option>
                            <?php
                                }
                            }
                            ?>
                        </select>

                        <?php if (!$daftarPelanggan || mysqli_num_rows($daftarPelanggan) == 0) : ?>
                            <p class="teks-samar" style="margin-top: 8px;">Belum ada data pelanggan. Tambahkan dulu lewat menu <a href="tambah_pelanggan.php">Tambah Pelanggan</a>.</p>
                        <?php endif; ?>

                        <label>Catatan (opsional)</label>
                        <textarea name="catatan" rows="2" placeholder="Contoh: ambil besok sore"></textarea>

                        <div class="aksi-form">
                            <button type="submit" class="btn btn-primary">Buat Transaksi (Checkout)</button>
                        </div>
                    </form>

                <?php endif; ?>

            </div>
        </main>
    </div>

</body>
</html>
