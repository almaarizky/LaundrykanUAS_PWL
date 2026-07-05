<?php
require_once __DIR__ . "/Model.php";

class Pelanggan extends Model
{
    protected $table = "pelanggan";

    public function getAll($keyword = "")
    {
        $keyword = mysqli_real_escape_string($this->koneksi, $keyword);
        $where = "WHERE deleted_at IS NULL";

        if ($keyword !== "") {
            $where .= " AND (nama_pelanggan LIKE '%$keyword%' OR no_hp LIKE '%$keyword%')";
        }

        $sql = "SELECT * FROM {$this->table} $where ORDER BY id DESC";
        return mysqli_query($this->koneksi, $sql);
    }

    public function find($id)
    {
        $id = (int) $id;
        $hasil = mysqli_query($this->koneksi, "SELECT * FROM {$this->table} WHERE id = $id AND deleted_at IS NULL LIMIT 1");
        return ($hasil && mysqli_num_rows($hasil) > 0) ? mysqli_fetch_assoc($hasil) : null;
    }

    public function create(array $data)
    {
        $nama = mysqli_real_escape_string($this->koneksi, $data['nama_pelanggan']);
        $noHp = mysqli_real_escape_string($this->koneksi, $data['no_hp']);
        $alamat = mysqli_real_escape_string($this->koneksi, $data['alamat'] ?? '');
        $email = trim($data['email'] ?? '');
        $emailSql = $email === '' ? 'NULL' : "'" . mysqli_real_escape_string($this->koneksi, $email) . "'";

        $sql = "INSERT INTO {$this->table} (nama_pelanggan, no_hp, alamat, email)
                VALUES ('$nama', '$noHp', '$alamat', $emailSql)";
        return mysqli_query($this->koneksi, $sql);
    }

    public function update($id, array $data)
    {
        $id = (int) $id;
        $nama = mysqli_real_escape_string($this->koneksi, $data['nama_pelanggan']);
        $noHp = mysqli_real_escape_string($this->koneksi, $data['no_hp']);
        $alamat = mysqli_real_escape_string($this->koneksi, $data['alamat'] ?? '');
        $email = trim($data['email'] ?? '');
        $emailSql = $email === '' ? 'NULL' : "'" . mysqli_real_escape_string($this->koneksi, $email) . "'";

        $sql = "UPDATE {$this->table} SET
                    nama_pelanggan = '$nama',
                    no_hp = '$noHp',
                    alamat = '$alamat',
                    email = $emailSql
                WHERE id = $id";
        return mysqli_query($this->koneksi, $sql);
    }

    // Soft delete supaya riwayat transaksi milik pelanggan ini tidak ikut hilang.
    public function softDelete($id)
    {
        $id = (int) $id;
        return mysqli_query($this->koneksi, "UPDATE {$this->table} SET deleted_at = NOW() WHERE id = $id");
    }
}
