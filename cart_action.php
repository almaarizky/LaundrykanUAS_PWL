<?php
include "cek_session.php";
include "koneksi.php";
require "models/Model.php";
require "models/Layanan.php";
require "models/Cart.php";
require "models/Transaksi.php";

$cart = new Cart($koneksi);

$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'cart.php';
$redirect = in_array($redirect, ['cart.php', 'layanan.php']) ? $redirect : 'cart.php';

if (isset($_GET['tambah'])) {
    $cart->insert($_GET['tambah'], 1);
    header("Location: $redirect?status=keranjang");
    exit();
}

if (isset($_GET['hapus'])) {
    $cart->remove($_GET['hapus']);
    header("Location: cart.php?status=hapus");
    exit();
}

if (isset($_GET['kosongkan'])) {
    $cart->destroy();
    header("Location: cart.php?status=kosong");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['aksi']) && $_POST['aksi'] == 'update') {
    $cart->update($_POST['id_layanan'], $_POST['qty']);
    header("Location: cart.php?status=update");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['aksi']) && $_POST['aksi'] == 'checkout') {
    $pelangganId = $_POST['pelanggan_id'] ?? '';
    $catatan = $_POST['catatan'] ?? '';
    $items = $cart->items();

    if ($pelangganId === '' || empty($items)) {
        header("Location: cart.php?status=checkout_gagal");
        exit();
    }

    $transaksiModel = new Transaksi($koneksi);
    $transaksiId = $transaksiModel->buatDariCart($pelangganId, $items, $catatan);
    $cart->destroy();

    header("Location: transaksi_detail.php?id=$transaksiId&status=checkout_sukses");
    exit();
}

header("Location: cart.php");
exit();
