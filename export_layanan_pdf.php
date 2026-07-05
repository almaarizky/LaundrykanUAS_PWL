<?php
include "cek_session.php";
include "koneksi.php";
require "models/Model.php";
require "models/Layanan.php";
require "vendor/autoload.php";

use Dompdf\Dompdf;
use Dompdf\Options;

$layananModel = new Layanan($koneksi);
$keyword = isset($_GET['cari']) ? $_GET['cari'] : "";
$data_layanan = $layananModel->getAll($keyword);


$baris_tabel = "";
$no = 1;
while ($baris = mysqli_fetch_assoc($data_layanan)) {
    $baris_tabel .= "<tr>
        <td>" . $no++ . "</td>
        <td>" . htmlspecialchars($baris['nama_layanan']) . "</td>
        <td>" . htmlspecialchars($baris['kategori']) . "</td>
        <td class='right'>" . number_format($baris['harga'], 0, ',', '.') . "</td>
        <td>" . htmlspecialchars($baris['satuan']) . "</td>
        <td>" . htmlspecialchars($baris['estimasi']) . "</td>
        <td>" . htmlspecialchars($baris['keterangan']) . "</td>
    </tr>";
}

if ($no === 1) {
    $baris_tabel = "<tr><td colspan='7' style='text-align:center;'>Belum ada data layanan.</td></tr>";
}


$html = "
<html>
<head>
<meta charset='UTF-8'>
<style>
    body { font-family: 'Times New Roman', serif; color: #000000; font-size: 11pt; }

    .kop { text-align: center; border-bottom: 2px solid #000000; padding-bottom: 8px; margin-bottom: 4px; }
    .kop h1 { font-size: 15pt; margin: 0; letter-spacing: 0.5px; }
    .kop p { font-size: 9pt; margin: 2px 0 0 0; }

    .info-cetak { width: 100%; margin-top: 14px; margin-bottom: 10px; font-size: 9.5pt; }
    .info-cetak td { padding: 1px 0; }
    .info-cetak .label { width: 90px; }

    table.data { width: 100%; border-collapse: collapse; margin-top: 6px; }
    table.data th, table.data td {
        border: 1px solid #000000;
        padding: 5px 7px;
        font-size: 9.5pt;
        vertical-align: top;
        text-align: left;
    }
    table.data th { font-weight: bold; text-align: center; }
    .right { text-align: right; }

    .ttd { width: 100%; margin-top: 40px; font-size: 9.5pt; }
    .ttd td { vertical-align: top; text-align: center; width: 50%; }
    .ttd .garis { margin-top: 45px; border-top: 1px solid #000000; display: inline-block; width: 160px; }

    .footer { margin-top: 26px; font-size: 8pt; color: #444444; text-align: center; }
</style>
</head>
<body>

    <div class='kop'>
        <h1>LAUNDRYKAN</h1>
        <p>Layanan Cuci &amp; Setrika Semarang</p>
    </div>

    <table class='info-cetak'>
        <tr>
            <td class='label'>Perihal</td>
            <td>: Daftar Jenis Layanan</td>
        </tr>
        <tr>
            <td class='label'>Tanggal Cetak</td>
            <td>: " . date('d F Y, H:i') . " WIB</td>
        </tr>" .
        ($keyword !== '' ? "
        <tr>
            <td class='label'>Filter Pencarian</td>
            <td>: \"" . htmlspecialchars($keyword) . "\"</td>
        </tr>" : "") . "
    </table>

    <table class='data'>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Layanan</th>
                <th>Kategori</th>
                <th>Harga (Rp)</th>
                <th>Satuan</th>
                <th>Estimasi</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            $baris_tabel
        </tbody>
    </table>

    <table class='ttd'>
        <tr>
            <td>
                Semarang, " . date('d F Y') . "<br>
                Diperiksa oleh,
                <br><span class='garis'>&nbsp;</span>
            </td>
            <td>
                &nbsp;<br>
                Disiapkan oleh,
                <br><span class='garis'>&nbsp;</span>
            </td>
        </tr>
    </table>

    <p class='footer'>Dokumen ini dicetak dari sistem administrasi Laundrykan.</p>
</body>
</html>
";

$fontDir = __DIR__ . "/tmp/dompdf-fonts";
if (!is_dir($fontDir)) {
    mkdir($fontDir, 0777, true);
}

$options = new Options();
$options->set('isRemoteEnabled', false);
$options->set('fontDir', $fontDir);
$options->set('fontCache', $fontDir);
$options->set('defaultFont', 'Helvetica');

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$dompdf->stream("daftar-layanan-laundrykan.pdf", ["Attachment" => false]);
exit();