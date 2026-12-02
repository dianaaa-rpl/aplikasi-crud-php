<?php
session_start();

// membatasi halaman login
if (!isset($_SESSION['login'])) {
    echo "<script>
        alert('Harap login terlebih dahulu');
        document.location.href = 'login.php';
    </script>";
    exit;
}

// membatasi halaman sesuai user login
if ($_SESSION['level'] != 1 and $_SESSION['level'] != 3) {
    echo "<script>
        alert('Anda tidak punya hak akses');
        document.location.href = 'crud-modal.php';
    </script>";
    exit;
}

require __DIR__ . '/vendor/autoload.php';
require 'config/app.php';

use Spipu\Html2Pdf\Html2Pdf;

// Mengubah variabel menjadi mahasiswa agar lebih sesuai
$data_mahasiswa = select("SELECT * FROM mahasiswa");

$content = "<style type='text/css'>";
$content .= ".gambar {";
$content .= "    width: 40px;";
$content .= "    height: auto;";
$content .= "}";
$content .= "table {";
$content .= "    width: 100%;";
$content .= "    border-collapse: collapse;";
$content .= "}";
$content .= "th, td {";
$content .= "    padding: 5px;";
$content .= "    text-align: left;";
$content .= "}";
$content .= "</style>";

$content .= '<page>';
$content .= '<h3 style="text-align: center;">Laporan Data Mahasiswa</h3>';
$content .= '<table border="1" align="center">';
$content .= '<thead>';
$content .= '<tr style="background-color: #f2f2f2;">';
$content .= '<th>No</th>';
$content .= '<th>Nama</th>';
$content .= '<th>Jurusan</th>';
$content .= '<th>Jenis Kelamin</th>';
$content .= '<th>Telepon</th>';
$content .= '<th>Email</th>';
$content .= '<th>Foto</th>';
$content .= '</tr>';
$content .= '</thead>';
$content .= '<tbody>';

$no = 1;
foreach ($data_mahasiswa as $mahasiswa) {
    $content .= '<tr>';
    $content .= '<td style="text-align: center;">' . $no++ . '</td>';
    $content .= '<td>' . htmlspecialchars($mahasiswa['nama']) . '</td>';
    $content .= '<td>' . htmlspecialchars($mahasiswa['Jurusan']) . '</td>';
    $content .= '<td>' . htmlspecialchars($mahasiswa['jk']) . '</td>';
    $content .= '<td>' . htmlspecialchars($mahasiswa['telepon']) . '</td>';
    $content .= '<td>' . htmlspecialchars($mahasiswa['email']) . '</td>';
    $content .= '<td style="text-align: center;"><img src="assets/img/' . $mahasiswa['foto'] . '" class="gambar"></td>';
    $content .= '</tr>';
}

$content .= '</tbody>';
$content .= '</table>';
$content .= '</page>';

$html2pdf = new Html2Pdf('P', 'A4', 'en');
$html2pdf->writeHTML($content);
$html2pdf->output('laporan-mahasiswa.pdf');