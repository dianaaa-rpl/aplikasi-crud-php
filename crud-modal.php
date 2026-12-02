<?php
session_start();

// Koneksi database
$koneksi = mysqli_connect("localhost", "root", "", "crud-php");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Cek session
if (!isset($_SESSION['level']) || !isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$level = mysqli_real_escape_string($koneksi, $_SESSION['level']);
$username_login = mysqli_real_escape_string($koneksi, $_SESSION['username']);

// LOGIKA UTAMA DENGAN PENGATURAN URUTAN (ORDER BY):
// Jika login sebagai admin (heyitsdiana), tampilkan semua akun dengan Diana Agistina di urutan pertama.
// Jika bukan admin, hanya tampilkan akun milik user tersebut.
if (strtolower(trim($username_login)) === 'heyitsdiana') {
    $query = mysqli_query($koneksi, "SELECT * FROM akun ORDER BY CASE WHEN username = 'heyitsdiana' THEN 0 ELSE 1 END, id_akun ASC");
} else {
    $query = mysqli_query($koneksi, "SELECT * FROM akun WHERE username = '$username_login'");
}

if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}

$data_bylogin = mysqli_fetch_all($query, MYSQLI_ASSOC);

$no = 1;

// Proses ubah akun
if (isset($_POST['ubah'])) {

    $id_akun = (int) $_POST['id_akun'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);

    // Password hanya diubah jika diisi
    $password_sql = "";
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $password_sql = ", password = '$password'";
    }

    if (strtolower(trim($username_login)) === 'heyitsdiana') {
        $query_ubah = mysqli_query($koneksi, "
            UPDATE akun SET
            nama = '$nama',
            username = '$username',
            email = '$email'
            $password_sql
            WHERE id_akun = '$id_akun'
        ");
    } else {
        $query_ubah = mysqli_query($koneksi, "
            UPDATE akun SET
            nama = '$nama',
            username = '$username',
            email = '$email'
            $password_sql
            WHERE id_akun = '$id_akun'
            AND username = '$username_login'
        ");
    }

    if ($query_ubah) {
        header("Location: crud-modal.php");
        exit;
    } else {
        echo "Gagal mengubah akun: " . mysqli_error($koneksi);
    }
}

// Proses hapus akun
if (isset($_POST['hapus'])) {

    $id_akun = (int) $_POST['id_akun'];

    if (strtolower(trim($username_login)) === 'heyitsdiana') {
        $query_hapus = mysqli_query($koneksi, "
            DELETE FROM akun
            WHERE id_akun = '$id_akun'
        ");
    } else {
        $query_hapus = mysqli_query($koneksi, "
            DELETE FROM akun
            WHERE id_akun = '$id_akun'
            AND username = '$username_login'
        ");
    }

    if ($query_hapus) {
        header("Location: crud-modal.php");
        exit;
    } else {
        echo "Gagal menghapus akun: " . mysqli_error($koneksi);
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>AdminLTE 3 | Data Akun</title>

    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        .table-akun {
            width: 100%;
            table-layout: fixed;
            margin-bottom: 0;
        }

        .table-akun th,
        .table-akun td {
            padding: 10px 8px;
            vertical-align: middle;
            overflow-wrap: anywhere;
            font-size: 13px;
        }

        .table-akun th {
            text-align: center;
            white-space: nowrap;
        }

        .kolom-no {
            width: 6%;
            text-align: center;
        }

        .kolom-nama {
            width: 19%;
        }

        .kolom-username {
            width: 19%;
        }

        .kolom-email {
            width: 25%;
        }

        .kolom-password {
            width: 16%;
            text-align: center;
        }

        .kolom-aksi {
            width: 15%;
            text-align: center;
            white-space: nowrap;
        }

        .aksi-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 5px;
        }

        .btn-aksi {
            width: 65px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            font-size: 11px;
            color: white !important;
            border-radius: 4px;
            text-decoration: none !important;
        }

        .btn-ubah {
            background-color: #28a745;
        }

        .btn-hapus {
            background-color: #dc3545;
        }

        .btn-aksi:hover {
            opacity: 0.85;
        }
    </style>

</head>

<body class="hold-transition sidebar-mini">

<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="index.php" class="nav-link">Home</a>
            </li>
        </ul>
    </nav>

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="index.php" class="brand-link text-center">
            <span class="brand-text font-weight-bold">CRUD PHP</span>
        </a>

        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
                <div class="image">
                    <img src="assets/img/foto2.jpeg" class="img-circle elevation-2" alt="User Image" style="width: 35px; height: 35px; object-fit: cover;">
                </div>
                <div class="info">
                    <a href="#" class="d-block" style="white-space: normal; line-height: 1.2;">Diana Agistina</a>
                </div>
            </div>

            <!-- Menu Sidebar -->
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
                        <a href="mahasiswa.php" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Data Mahasiswa</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="crud-modal.php" class="nav-link active">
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

        <!-- Content Header -->
        <div class="content-header border-bottom mb-3">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">
                            <i class="fas fa-user-cog"></i>
                            Data Akun
                        </h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item">
                                <a href="index.php">Home</a>
                            </li>
                            <li class="breadcrumb-item active">
                                Data Akun
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            Tabel Data Akun
                        </h3>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-akun">
                                <colgroup>
                                    <col style="width:6%">
                                    <col style="width:19%">
                                    <col style="width:19%">
                                    <col style="width:25%">
                                    <col style="width:16%">
                                    <col style="width:15%">
                                </colgroup>

                                <thead>
                                    <tr>
                                        <th>NO</th>
                                        <th>Nama</th>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Password</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php if (!empty($data_bylogin)) : ?>
                                        <?php foreach ($data_bylogin as $akun) : ?>
                                            <tr>
                                                <td class="text-center">
                                                    <?= $no++; ?>
                                                </td>
                                                <td>
                                                    <?= htmlspecialchars($akun['nama']); ?>
                                                </td>
                                                <td>
                                                    <?= htmlspecialchars($akun['username']); ?>
                                                </td>
                                                <td>
                                                    <?= htmlspecialchars($akun['email']); ?>
                                                </td>
                                                <td class="text-center">
                                                    Password ter-enkripsi
                                                </td>
                                                <td class="kolom-aksi">
                                                    <div class="aksi-wrapper">
                                                        <button
                                                            type="button"
                                                            class="btn-aksi btn-ubah"
                                                            data-toggle="modal"
                                                            data-target="#modalUbah<?= $akun['id_akun']; ?>"
                                                        >
                                                            <i class="fas fa-edit"></i>
                                                            Ubah
                                                        </button>
                                                        <button
                                                            type="button"
                                                            class="btn-aksi btn-hapus"
                                                            data-toggle="modal"
                                                            data-target="#modalHapus<?= $akun['id_akun']; ?>"
                                                        >
                                                            <i class="fas fa-trash"></i>
                                                            Hapus
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else : ?>
                                        <tr>
                                            <td colspan="6" class="text-center">
                                                No data available in table
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <strong>Copyright &copy; 2026 AdminLTE 3.</strong>
        All rights reserved.
    </footer>
</div>

<!-- MODAL UBAH DAN HAPUS -->
<?php foreach ($data_bylogin as $akun) : ?>

    <!-- Modal Ubah -->
    <div class="modal fade" id="modalUbah<?= $akun['id_akun']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="" method="POST">
                    <input type="hidden" name="id_akun" value="<?= $akun['id_akun']; ?>">

                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-edit"></i>
                            Ubah Akun
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($akun['nama']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($akun['username']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($akun['email']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Password Baru</label>
                            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" name="ubah" class="btn btn-success">
                            <i class="fas fa-save"></i>
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Hapus -->
    <div class="modal fade" id="modalHapus<?= $akun['id_akun']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="" method="POST">
                    <input type="hidden" name="id_akun" value="<?= $akun['id_akun']; ?>">

                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-trash"></i>
                            Hapus Akun
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        Yakin ingin menghapus akun <b><?= htmlspecialchars($akun['nama']); ?></b>?
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" name="hapus" class="btn btn-danger">
                            Ya, Hapus
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<?php endforeach; ?>

<!-- REQUIRED SCRIPTS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>
</html>