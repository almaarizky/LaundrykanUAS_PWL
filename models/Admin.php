<?php
require_once __DIR__ . "/Model.php";

class Admin extends Model
{
    protected $table = "admin";

    // Mencari 1 admin berdasarkan username. Return null kalau tidak ketemu.
    public function findByUsername($username)
    {
        $username = mysqli_real_escape_string($this->koneksi, $username);
        $hasil = mysqli_query($this->koneksi, "SELECT * FROM {$this->table} WHERE username = '$username' LIMIT 1");

        if ($hasil && mysqli_num_rows($hasil) > 0) {
            return mysqli_fetch_assoc($hasil);
        }
        return null;
    }

    // Membandingkan password mentah dari form dengan hash bcrypt di database.
    public function verifikasiPassword($passwordInput, $hashDiDatabase)
    {
        return password_verify($passwordInput, $hashDiDatabase);
    }
}
