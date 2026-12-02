<?php
session_start();

// Koneksi ke database
$koneksi = mysqli_connect("localhost", "root", "", "crud-php");
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$title = 'Tambah Mahasiswa';

if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $prodi = mysqli_real_escape_string($koneksi, $_POST['prodi']);
    $jk = mysqli_real_escape_string($koneksi, $_POST['jk']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);

    // Upload foto
    $foto = $_FILES['foto']['name'];
    $ukuran_file = $_FILES['foto']['size'];
    $tmp_file = $_FILES['foto']['tmp_name'];
    $path = "assets/img/" . $foto;

    if (!empty($foto)) {
        move_uploaded_file($tmp_file, $path);
    }

    $query = "INSERT INTO mahasiswa (nama, Jurusan, jk, telepon, Alamat, email, foto) VALUES ('$nama', '$prodi', '$jk', '$telepon', '$alamat', '$email', '$foto')";
    $insert = mysqli_query($koneksi, $query);

    if ($insert) {
        echo "<script>
            alert('Data mahasiswa Berhasil Ditambahkan');
            document.location.href = 'mahasiswa.php';
        </script>";
    } else {
        echo "<script>
            alert('Data mahasiswa Gagal Ditambahkan');
            document.location.href = 'tambah-mahasiswa.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AdminLTE 3 | Tambah Mahasiswa</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <!-- AdminLTE CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <!-- Navbar Atas -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="index.php" class="nav-link">Home</a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Contact</a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="index.php" class="brand-link">
      <span class="brand-text font-weight-light ml-2">AdminLTE 3</span>
    </a>

    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
        <div class="image">
          <i class="fas fa-user-circle fa-2x text-white ml-1"></i>
        </div>
        <div class="info">
          <a href="#" class="d-block">Admin</a>
        </div>
      </div>

      <!-- Kotak Pencarian Sidebar (Disamakan dengan tambah-barang.php) -->
      <div class="form-inline px-2 mb-2">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
          <li class="nav-header">DAFTAR MENU</li>
          <li class="nav-item">
            <a href="index.php" class="nav-link">
              <i class="nav-icon fas fa-box"></i>
              <p>Data Barang</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="mahasiswa.php" class="nav-link active">
              <i class="nav-icon fas fa-users"></i>
              <p>Data Mahasiswa</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="crud-modal.php" class="nav-link">
              <i class="nav-icon fas fa-user-cog"></i>
              <p>Data Akun</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="logout.php" class="nav-link">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Logout</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    <!-- Header Tanpa Card Box / Breadcrumb (Gaya Tambah Barang) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-12">
            <h1 class="m-0">Tambah Mahasiswa</h1>
          </div>
        </div>
      </div>
    </div>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        
        <!-- Mengubah card menjadi polos tanpa card-header biru -->
        <div class="card">
          
          <form action="" method="post" enctype="multipart/form-data">
            <div class="card-body">
              
              <!-- Nama Mahasiswa -->
              <div class="form-group">
                <label for="nama">Nama Mahasiswa</label>
                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama mahasiswa..." required>
              </div>

              <!-- Jurusan & Jenis Kelamin -->
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="prodi">Jurusan</label>
                    <select name="prodi" id="prodi" class="form-control" required>
                      <option value="">-- Pilih Prodi --</option>
                      <option value="Teknik Informatika">Teknik Informatika</option>
                      <option value="Teknik Mesin">Teknik Mesin</option>
                      <option value="Teknik Listrik">Teknik Listrik</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="jk">Jenis Kelamin</label>
                    <select name="jk" id="jk" class="form-control" required>
                      <option value="">-- Pilih Jenis Kelamin --</option>
                      <option value="laki-laki">Laki-laki</option>
                      <option value="perempuan">Perempuan</option>
                    </select>
                  </div>
                </div>
              </div>

              <!-- Telepon -->
              <div class="form-group">
                <label for="telepon">Telepon</label>
                <input type="text" class="form-control" id="telepon" name="telepon" placeholder="Nomor telepon..." required>
              </div>

              <!-- Alamat (CKEditor) -->
              <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea name="alamat" id="alamat" class="form-control" rows="3"></textarea>
              </div>

              <!-- Email -->
              <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Alamat email..." required>
              </div>

              <!-- Foto -->
              <div class="form-group">
                <label for="foto">Foto</label>
                <div class="input-group">
                  <div class="custom-file">
                    <input type="file" class="custom-file-input" id="foto" name="foto" onchange="previewImg()">
                    <label class="custom-file-label" for="foto">Pilih file foto</label>
                  </div>
                </div>
                <div class="mt-2">
                    <img src="" alt="" class="img-thumbnail img-preview" width="100px">
                </div>
              </div>

            </div>

            <div class="card-footer">
              <a href="mahasiswa.php" class="btn btn-secondary">Kembali</a>
              <button type="submit" name="tambah" class="btn btn-primary float-right">Simpan</button>
            </div>
          </form>
        </div>

      </div>
    </section>
  </div>

  <footer class="main-footer">
    <strong>Copyright &copy; 2026 AdminLTE 3.</strong> All rights reserved.
  </footer>
</div>

<!-- REQUIRED SCRIPTS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<!-- CKEditor Script -->
<script src="ckeditor/ckeditor.js"></script>
<script>
    CKEDITOR.replace('alamat');

    // Preview Gambar
    function previewImg() {
        const foto = document.querySelector('#foto');
        const imgPreview = document.querySelector('.img-preview');

        const fileFoto = new FileReader();
        fileFoto.readAsDataURL(foto.files[0]);

        fileFoto.onload = function(e) {
            imgPreview.src = e.target.result;
        }
    }
</script>
</body>
</html>