<?php 

session_start();

// membatasi halaman sebelum login
if (!isset($_SESSION['login'])) {
    echo "<script>
            alert('Login dulu!');
            document.location.href = 'login.php';
          </script>";
    exit;
}

// membatasi halaman sesuai user login
if ($_SESSION["level"] != 1 && $_SESSION["level"] != 2) {
    echo "<script>
            alert('Perhatikan anda tidak punya hak akses');
            document.location.href = 'crud-modal.php';
          </script>";
    exit;
}

$tittle = 'Daftar Barang';

include 'layout/header.php';

$data_barang = select("SELECT * FROM barang ORDER BY id_barang ASC");
?>

<div class="container mt-5">

    <h2 style="text-align: center;">Data Barang</h2>

    <a href="tambah-barang.php" class="btn btn-primary mb-3">
        <i class="bi bi-plus-circle-fill"></i> Tambah
    </a>

    <table id="example" class="table table-striped table-bordered">

        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Barcode</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            <?php $no = 1; ?>

            <?php foreach ($data_barang as $barang) : ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td><?= htmlspecialchars($barang['nama']); ?></td>

                    <td><?= $barang['jumlah']; ?></td>

                    <td>
                        Rp. <?= number_format($barang['harga'], 0, ',', '.'); ?>
                    </td>

                    <td class="text-center">

                        <?php if (!empty($barang['barcode'])) : ?>

                            <img
                                src="/crud-php/barcode.php?codetype=code128&size=50&sizefactor=2&text=<?= urlencode((string)$barang['barcode']); ?>&print=true"
                                alt="Barcode"
                                style="width:180px; height:60px; object-fit:contain;"
                            >

                        <?php else : ?>

                            <span class="text-danger">Barcode kosong</span>

                        <?php endif; ?>

                    </td>

                    <td>
                        <?= date("d/m/Y | H:i:s", strtotime($barang['tanggal'])); ?>
                    </td>

                    <td width="15%" class="text-center">

                        <a href="ubah-barang.php?id_barang=<?= $barang['id_barang']; ?>"
                           class="btn btn-success btn-sm">
                            <i class="bi bi-pencil-square"></i> Ubah
                        </a>

                        <a href="hapus-barang.php?id=<?= $barang['id_barang']; ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin data ingin dihapus?');">
                            <i class="bi bi-trash-fill"></i> Hapus
                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</div>

<?php include 'layout/footer.php'; ?>
