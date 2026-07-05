<?php
require_once __DIR__ . "/Model.php";
require_once __DIR__ . "/Layanan.php";

/**
 * Cart / keranjang belanja.
 *
 * Isi keranjang disimpan di $_SESSION['cart'] berupa pasangan
 * [id_layanan => qty]. Harga & nama layanan selalu diambil "live" dari
 * tabel jenis_layanan lewat Model Layanan, supaya total() selalu akurat
 * terhadap harga yang berlaku saat ini.
 *
 * Method wajib sesuai Soal 5: insert(), update(), total(), remove(), destroy().
 */
class Cart
{
    private $layananModel;

    public function __construct($koneksi)
    {
        $this->layananModel = new Layanan($koneksi);

        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    /**
     * insert() : menambah item ke keranjang belanja.
     * Kalau layanan yang sama sudah ada di cart, qty-nya ditambah (bukan dobel baris).
     */
    public function insert($idLayanan, $qty = 1)
    {
        $idLayanan = (int) $idLayanan;
        $qty = max(1, (int) $qty);

        // pastikan layanan valid & belum di-soft-delete sebelum dimasukkan ke cart
        if (!$this->layananModel->find($idLayanan)) {
            return false;
        }

        if (isset($_SESSION['cart'][$idLayanan])) {
            $_SESSION['cart'][$idLayanan] += $qty;
        } else {
            $_SESSION['cart'][$idLayanan] = $qty;
        }
        return true;
    }

    /**
     * update() : mengubah quantity barang/layanan yang dipesan.
     * Kalau qty baru <= 0, item otomatis dihapus dari cart.
     */
    public function update($idLayanan, $qty)
    {
        $idLayanan = (int) $idLayanan;
        $qty = (int) $qty;

        if (!isset($_SESSION['cart'][$idLayanan])) {
            return false;
        }
        if ($qty <= 0) {
            return $this->remove($idLayanan);
        }

        $_SESSION['cart'][$idLayanan] = $qty;
        return true;
    }

    /**
     * remove() : menghapus 1 item dari cart.
     */
    public function remove($idLayanan)
    {
        $idLayanan = (int) $idLayanan;
        if (isset($_SESSION['cart'][$idLayanan])) {
            unset($_SESSION['cart'][$idLayanan]);
            return true;
        }
        return false;
    }

    /**
     * destroy() : mengosongkan seluruh isi keranjang belanja.
     */
    public function destroy()
    {
        $_SESSION['cart'] = [];
        return true;
    }

    /**
     * total() : menghitung total harga seluruh isi keranjang.
     */
    public function total()
    {
        $total = 0;
        foreach ($this->items() as $item) {
            $total += $item['subtotal'];
        }
        return $total;
    }

    /**
     * items() : helper tambahan (bukan bagian dari 5 method wajib) untuk
     * mengambil isi cart lengkap dengan nama, harga, qty, dan subtotal —
     * dipakai untuk menampilkan halaman cart.php dan untuk checkout.
     */
    public function items()
    {
        $items = [];
        foreach ($_SESSION['cart'] as $idLayanan => $qty) {
            $layanan = $this->layananModel->find($idLayanan);
            if (!$layanan) {
                continue; // layanan sudah dihapus/tidak aktif lagi, lewati
            }
            $subtotal = $layanan['harga'] * $qty;
            $items[] = [
                'id'       => $layanan['id'],
                'nama'     => $layanan['nama_layanan'],
                'kategori' => $layanan['kategori'],
                'harga'    => $layanan['harga'],
                'satuan'   => $layanan['satuan'],
                'qty'      => $qty,
                'subtotal' => $subtotal,
            ];
        }
        return $items;
    }

    public function jumlahItem()
    {
        return count($_SESSION['cart']);
    }
}
