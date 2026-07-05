<?php
require_once __DIR__ . "/Model.php";

class Transaksi extends Model
{
    protected $table = "transaksi";

    // Membuat transaksi baru dari isi keranjang (dipanggil saat tombol checkout ditekan).
    public function buatDariCart($pelangganId, array $itemCart, $catatan = '')
    {
        $pelangganId = (int) $pelangganId;

        $total = 0;
        foreach ($itemCart as $item) {
            $total += $item['subtotal'];
        }

        $catatanEsc = mysqli_real_escape_string($this->koneksi, $catatan);

        mysqli_query($this->koneksi, "INSERT INTO transaksi (pelanggan_id, total, catatan)
            VALUES ($pelangganId, $total, '$catatanEsc')");
        $transaksiId = mysqli_insert_id($this->koneksi);

        foreach ($itemCart as $item) {
            $nama = mysqli_real_escape_string($this->koneksi, $item['nama']);
            $idLayanan = (int) $item['id'];
            $harga = (float) $item['harga'];
            $qty = (int) $item['qty'];
            $subtotal = (float) $item['subtotal'];

            mysqli_query($this->koneksi, "INSERT INTO transaksi_detail
                (transaksi_id, jenis_layanan_id, nama_layanan, harga_satuan, qty, subtotal)
                VALUES ($transaksiId, $idLayanan, '$nama', $harga, $qty, $subtotal)");
        }

        return $transaksiId;
    }

    public function getAll()
    {
        $sql = "SELECT t.*, p.nama_pelanggan
                FROM transaksi t
                JOIN pelanggan p ON p.id = t.pelanggan_id
                ORDER BY t.id DESC";
        return mysqli_query($this->koneksi, $sql);
    }

    public function find($id)
    {
        $id = (int) $id;
        $hasil = mysqli_query($this->koneksi, "SELECT t.*, p.nama_pelanggan, p.no_hp
                FROM transaksi t
                JOIN pelanggan p ON p.id = t.pelanggan_id
                WHERE t.id = $id LIMIT 1");
        return ($hasil && mysqli_num_rows($hasil) > 0) ? mysqli_fetch_assoc($hasil) : null;
    }

    public function detail($transaksiId)
    {
        $transaksiId = (int) $transaksiId;
        return mysqli_query($this->koneksi, "SELECT * FROM transaksi_detail WHERE transaksi_id = $transaksiId ORDER BY id ASC");
    }

    public function hitungTotalTransaksi()
    {
        $hasil = mysqli_fetch_assoc(mysqli_query($this->koneksi, "SELECT COUNT(*) as total FROM transaksi"));
        return (int) $hasil['total'];
    }

    public function hitungTotalPendapatan()
    {
        $hasil = mysqli_fetch_assoc(mysqli_query($this->koneksi, "SELECT COALESCE(SUM(total),0) as jumlah FROM transaksi"));
        return (float) $hasil['jumlah'];
    }
}
