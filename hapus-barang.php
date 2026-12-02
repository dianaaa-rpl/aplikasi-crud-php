<?php
session_start();

// Koneksi ke database
$koneksi = mysqli_connect("localhost", "root", "", "crud-php");
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Cek apakah parameter 'id' ada di URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // PERHATIKAN: Sesuaikan 'id_barang' di bawah ini dengan nama kolom primary key 
    // yang ada di tabel 'barang' pada database kamu (apakah 'id_barang' atau 'id').
    $query = "DELETE FROM barang WHERE id_barang = '$id'";
    $hapus = mysqli_query($koneksi, $query);

    if ($hapus) {
        // Jika berhasil terhapus, alihkan kembali ke halaman utama
        echo "<script>
                alert('Data Barang Berhasil Dihapus');
                document.location.href = 'index.php';
              </script>";
    } else {
        // Jika gagal
        echo "<script>
                alert('Data Barang Gagal Dihapus: " . mysqli_error($koneksi) . "');
                document.location.href = 'index.php';
              </script>";
    }
} else {
    // Jika langsung mengakses file hapus-barang.php tanpa parameter id
    echo "<script>
            alert('ID Barang tidak ditemukan!');
            document.location.href = 'index.php';
          </script>";
}
?>