<?php

  include_once 'config/app.php';

  ?>
   
<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- DataTables Bootstrap 5 CSS (Versi Modul) -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">

    <title>CRUD PHP</title>
</head>
<body>
    <div>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-2">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">CRUD PHP</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        
        <?php if ($_SESSION['level'] == 1 || $_SESSION['level'] == 2) : ?>
        <li class="nav-item">
          <a class="nav-link" href="index.php">Barang</a>
        </li>
        <?php endif; ?>

        <?php if ($_SESSION['level'] == 1 || $_SESSION['level'] == 3) : ?>
        <li class="nav-item">
          <a class="nav-link" href="mahasiswa.php">Mahasiswa</a>
        </li>
        <?php endif; ?>

        <li class="nav-item">
          <a class="nav-link" href="crud-modal.php">Akun</a>
        </li>

        </li>
        <li class="nav-item">
          <a class="nav-link" href="logout.php" onclick="return confirm('yakin ingin keluar.?')">Keluar</a>
        </li>
      </ul>

      <!-- Bagian kanan: Menampilkan nama akun & tombol keluar sejajar rapi -->
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item">
          <span class="navbar-text text-light me-3">
            <?= isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Operator'; ?>
        </span>
    </div>
  </div>
</nav>
  </div>