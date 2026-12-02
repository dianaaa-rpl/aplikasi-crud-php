<?php
session_start();

// membatasi halaman sebelum login
if (!isset($_SESSION['login'])) {
    echo "<script>
            alert('Login dulu dong');
            document.location.href = 'login.php';
          </script>";
    exit;
}

$title = 'Ubah Mahasiswa'; 

// Koneksi ke database
$koneksi = mysqli_connect("localhost", "root", "", "crud-php");
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Check apakah tombol ubah ditekan
if (isset($_POST['ubah'])) {
    $id_mahasiswa = (int)$_POST['id_mahasiswa'];
    $nama         = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jurusan      = mysqli_real_escape_string($koneksi, $_POST['jurusan']);
    $jk           = mysqli_real_escape_string($koneksi, $_POST['jk']);
    $telepon      = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    $alamat       = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $email        = mysqli_real_escape_string($koneksi, $_POST['email']);
    $fotolama     = mysqli_real_escape_string($koneksi, $_POST['fotolama']);

    // Cek apakah user pilih foto baru atau tidak
    $foto = $_FILES['foto']['name'];
    $ukuran_file = $_FILES['foto']['size'];
    $tmp_file = $_FILES['foto']['tmp_name'];
    
    if (empty($foto)) {
        // Jika tidak ganti foto, gunakan foto lama
        $foto_db = $fotolama;
    } else {
        // Jika ganti foto, upload foto baru
        $foto_db = $foto;
        $path = "assets/img/" . $foto;
        move_uploaded_file($tmp_file, $path);
    }

    // Query update database
    $query = "UPDATE mahasiswa SET 
                nama = '$nama', 
                Jurusan = '$jurusan', 
                jk = '$jk', 
                telepon = '$telepon', 
                Alamat = '$alamat', 
                email = '$email', 
                foto = '$foto_db' 
              WHERE id_mahasiswa = $id_mahasiswa";
              
    $update = mysqli_query($koneksi, $query);

    if ($update) {
        echo "<script>
            alert('Data mahasiswa Berhasil Diubah');
            document.location.href = 'mahasiswa.php';
        </script>";
    } else {
        echo "<script>
            alert('Data mahasiswa Gagal Diubah');
            document.location.href = 'ubah-mahasiswa.php?id_mahasiswa=$id_mahasiswa';
        </script>";
    }
}

// Ambil id mahasiswa dari URL
$id_mahasiswa = isset($_GET['id_mahasiswa']) ? (int)$_GET['id_mahasiswa'] : 0;

// Query ambil data mahasiswa
$query_mhs = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa");
$mahasiswa = mysqli_fetch_assoc($query_mhs);

if (!$mahasiswa) {
    echo "<script>
            alert('Data tidak ditemukan!');
            document.location.href = 'mahasiswa.php';
          </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AdminLTE 3 | Ubah Mahasiswa</title>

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

      <!-- Kotak Pencarian Sidebar -->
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
            <a href="akun.php" class="nav-link">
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
    <!-- Header polos tanpa card box / breadcrumb gaya tambah barang -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-12">
            <h1 class="m-0">Ubah Mahasiswa</h1>
          </div>
        </div>
      </div>
    </div>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        
        <!-- Card polos tanpa class card-primary dan card-header biru -->
        <div class="card">

          <form action="" method="post" enctype="multipart/form-data">
            <div class="card-body">
              
              <input type="hidden" name="id_mahasiswa" value="<?= $mahasiswa['id_mahasiswa']; ?>">
              <input type="hidden" name="fotolama" value="<?= $mahasiswa['foto']; ?>">

              <!-- Nama Mahasiswa -->
              <div class="form-group">
                <label for="nama">Nama Mahasiswa</label>
                <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama mahasiswa..." required value="<?= htmlspecialchars($mahasiswa['nama']); ?>">
              </div>

              <!-- Jurusan & Jenis Kelamin -->
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="jurusan">Jurusan</label>
                    <select name="jurusan" id="jurusan" class="form-control" required>
                        <?php $jurusan = $mahasiswa['Jurusan']; ?>
                        <option value="Teknik Informatika" <?= $jurusan == 'Teknik Informatika' ? 'selected' : null ?>>Teknik Informatika</option>
                        <option value="Teknik Mesin" <?= $jurusan == 'Teknik Mesin' ? 'selected' : null ?>>Teknik Mesin</option>
                        <option value="Teknik Listrik" <?= $jurusan == 'Teknik Listrik' ? 'selected' : null ?>>Teknik Listrik</option>
                    </select>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group">
                    <label for="jk">Jenis Kelamin</label>
                    <select name="jk" id="jk" class="form-control" required>
                        <?php $jk = $mahasiswa['jk']; ?>
                        <option value="laki-laki" <?= $jk == 'laki-laki' || $jk == 'Laki-Laki' ? 'selected' : null ?>>laki-laki</option>
                        <option value="perempuan" <?= $jk == 'perempuan' ? 'selected' : null ?>>perempuan</option>
                    </select>
                  </div>
                </div>
              </div>

              <!-- Telepon -->
              <div class="form-group">
                <label for="telepon">Telepon</label>
                <input type="text" class="form-control" id="telepon" name="telepon" placeholder="Telepon..." required value="<?= htmlspecialchars($mahasiswa['telepon']); ?>">
              </div>

              <!-- Alamat -->
              <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea name="alamat" id="alamat" class="form-control" rows="3"><?= $mahasiswa['Alamat']; ?></textarea>
              </div>

              <!-- Email -->
              <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="email..." required value="<?= htmlspecialchars($mahasiswa['email']); ?>">
              </div>

              <!-- Foto -->
              <div class="form-group">
                <label for="foto">Foto</label>
                <div class="input-group">
                  <div class="custom-file">
                    <input type="file" class="custom-file-input" id="foto" name="foto" onchange="previewImg()">
                    <label class="custom-file-label" for="foto">Pilih file foto baru...</label>
                  </div>
                </div>
                <div class="mt-2">
                    <img src="assets/img/<?= $mahasiswa['foto']; ?>" alt="" class="img-thumbnail img-preview" width="100px">
                </div>
              </div>

            </div>

            <div class="card-footer">
              <a href="mahasiswa.php" class="btn btn-secondary">Kembali</a>
              <button type="submit" name="ubah" class="btn btn-primary float-right">Ubah</button>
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

<!-- CKEditor & Preview Script -->
<script src="ckeditor/ckeditor.js"></script>
<script>
    CKEDITOR.replace('alamat');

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