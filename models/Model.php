<?php
/**
 * Model dasar (base class).
 * Semua Model lain (Admin, Layanan, Pelanggan, Transaksi, dst) mewarisi
 * class ini supaya punya akses konsisten ke koneksi database — ini bagian
 * dari penerapan konsep OOP yang diminta di CPL 5.1.1.
 */
class Model
{
    protected $koneksi;
    protected $table;

    public function __construct($koneksi)
    {
        $this->koneksi = $koneksi;
    }
}
