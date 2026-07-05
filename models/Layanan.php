<?php
require_once __DIR__ . "/Model.php";

class Layanan extends Model
{
    protected $table = "jenis_layanan";

    // Ambil semua layanan yang belum dihapus (soft delete), opsional filter pencarian.
    public function getAll($keyword = "")
    {
        $keyword = mysqli_real_escape_string($this->koneksi, $keyword);
        $where = "WHERE deleted_at IS NULL";

        if ($keyword !== "") {
            $where .= " AND (nama_layanan LIKE '%$keyword%' OR kategori LIKE '%$keyword%')";
        }

        $sql = "SELECT * FROM {$this->table} $where ORDER BY id DESC";
        return mysqli_query($this->koneksi, $sql);
    }

    // Cari 1 layanan berdasarkan id (yang belum di-soft-delete).
    public function find($id)
    {
        $id = (int) $id;
        $hasil = mysqli_query($this->koneksi, "SELECT * FROM {$this->table} WHERE id = $id AND deleted_at IS NULL LIMIT 1");
        return ($hasil && mysqli_num_rows($hasil) > 0) ? mysqli_fetch_assoc($hasil) : null;
    }

    public function create(array $data)
    {
        $nama = mysqli_real_escape_string($this->koneksi, $data['nama_layanan']);
        $kategori = mysqli_real_escape_string($this->koneksi, $data['kategori']);
        $harga = (float) $data['harga'];
        $satuan = mysqli_real_escape_string($this->koneksi, $data['satuan']);
        $estimasi = mysqli_real_escape_string($this->koneksi, $data['estimasi']);
        $keterangan = mysqli_real_escape_string($this->koneksi, $data['keterangan'] ?? '');

        $sql = "INSERT INTO {$this->table} (nama_layanan, kategori, harga, satuan, estimasi, keterangan)
                VALUES ('$nama', '$kategori', $harga, '$satuan', '$estimasi', '$keterangan')";
        return mysqli_query($this->koneksi, $sql);
    }

    public function update($id, array $data)
    {
        $id = (int) $id;
        $nama = mysqli_real_escape_string($this->koneksi, $data['nama_layanan']);
        $kategori = mysqli_real_escape_string($this->koneksi, $data['kategori']);
        $harga = (float) $data['harga'];
        $satuan = mysqli_real_escape_string($this->koneksi, $data['satuan']);
        $estimasi = mysqli_real_escape_string($this->koneksi, $data['estimasi']);
        $keterangan = mysqli_real_escape_string($this->koneksi, $data['keterangan'] ?? '');

        $sql = "UPDATE {$this->table} SET
                    nama_layanan = '$nama',
                    kategori = '$kategori',
                    harga = $harga,
                    satuan = '$satuan',
                    estimasi = '$estimasi',
                    keterangan = '$keterangan'
                WHERE id = $id";
        return mysqli_query($this->koneksi, $sql);
    }

    // Soft delete: baris TIDAK dihapus, hanya ditandai deleted_at supaya tidak
    // muncul lagi di daftar, tapi data & riwayat transaksi lama tetap aman.
    public function softDelete($id)
    {
        $id = (int) $id;
        return mysqli_query($this->koneksi, "UPDATE {$this->table} SET deleted_at = NOW() WHERE id = $id");
    }
}
