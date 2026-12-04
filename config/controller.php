<?php


// fungsi menampilkan data (select)
function select($query)
{
    global $db;
    $result = mysqli_query($db, $query);
    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}

// fungsi menambahkan (create)
function create_barang($post)
{
    global $db;

    $nama    = mysqli_real_escape_string($db, $post['nama']);
    $jumlah  = (int)$post['jumlah'];
    $harga   = (int)$post['harga'];
    $barcode = rand(100000, 999999);

    $query = "INSERT INTO barang
              (nama, jumlah, harga, barcode, tanggal)
              VALUES ('$nama', $jumlah, $harga, '$barcode', CURRENT_TIMESTAMP())";

    return mysqli_query($db, $query) ? 1 : 0;
}

// fungsi mengubah data barang
function update_barang($post)
{
    global $db;

    $id_barang = $post['id_barang'];
    $nama      = $post['nama'];
    $jumlah    = $post['jumlah'];
    $harga     = $post['harga'];

    $query = "UPDATE barang SET nama = '$nama', jumlah = '$jumlah', harga = '$harga' WHERE id_barang = $id_barang";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// fungsi menghapus data barang
function delete_barang($id_barang)
{
    global $db;

    $query = "DELETE FROM barang WHERE id_barang = $id_barang";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// fungsi menambahkan data mahasiswa
function create_mahasiswa($post)
{
    global $db;

    $nama = strip_tags($post['nama']);
    $prodi = strip_tags($post['prodi']);
    $jk = strip_tags($post['jk']);
    $telepon = strip_tags($post['telepon']);
    $alamat = $post['Alamat'];
    $email = strip_tags($post['email']);
    $foto = upload_foto();

    //check upload foto
    if (!$foto) {
        return false;
    }
        
    // query tambah data
    $query = "INSERT INTO mahasiswa VALUES(null, '$nama', '$Jurusan', '$jk', '$telepon', 'Alamat', '$email', '$foto')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}
// fungsi mengubah data mahasiswa
function update_mahasiswa($post)
{
    global $db;

    $id_mahasiswa = strip_tags($post['id_mahasiswa']);
    $nama = strip_tags($post['nama']);
    $Jurusan = strip_tags($post['Jurusan']);
    $jk = strip_tags($post['jk']);
    $telepon = strip_tags($post['telepon']);
    $Alamat =$post['Alamat'];
    $email = strip_tags($post['email']);
    $fotoLama = strip_tags($post['fotoLama']);

    //check upload foto baru atau tidak
    if ($_FILES['foto']['error'] == 4) {
        $foto = $fotoLama;
    } else {
        $foto = upload_file();
    }
        
    // query tambah data
    $query = "UPDATE mahasiswa SET nama = '$nama', Jurusan ='$Jurusan', jk = $jk, telepon = '$telepon', Alamat =  '$alamat', email = '$email', foto = '$foto' WHERE id_mahasiswa = $id_mahasiswa";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

//fungsi mengupload file
function upload_foto()
{
    $namaFile = $_FILES['foto']['name'];
    $ukuranFile = $_FILES['foto']['size'];
    $error      = $_FILES['foto']['error'];
    $tmpName    = $_FILES['foto']['tmp_Name'];


  // check file yang diupload
$extensifileValid = ['jpg', 'jpeg', 'png'];
$extensifile = explode('.', $namaFile);
$extensifile = strtolower(end($extensifile));
    

    // check format/extensi file
if (!in_array($extensifile, $extensifileValid)) {
    // pesan gagal
    echo "<script>
            alert('Format File Tidak Valid');
            document.location.href = 'tambah-mahasiswa.php';
          </script>";
    die();
}

// check ukuran file 2 MB
if ($ukuranFile > 2048000) {
    // pesan gagal
    echo "<script>
            alert('Ukuran File Terlalu Besar');
            document.location.href = 'tambah-mahasiswa.php';
          </script>";
    die();
}

// generate nama file baru
$namaFileBaru = uniqid();
$namaFileBaru .= '.';
$namaFileBaru .= $extensifile;

// pindahkan ke folder local
move_uploaded_file($tmpName, 'assets/img/' . $namaFileBaru);
return $namaFileBaru;
    

}

// fungsi menghapus data mahasiswa
function delete_mahasiswa($id_mahasiswa)
{
    global $db;
    // ambil foto sesuai data yang dipilih
    $foto = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];
    unlink("assets/img/" . $foto['foto']);

    // query hapus data mahasiswa
    $query = "DELETE FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// fungsi tambah akun
function update_akun($post)
{
    global $db;

    $id_akun    = strip_tags($post['id_akun']);
    $nama = strip_tags($post['nama']);
    $username    = strip_tags($post['username']);
    $email = strip_tags($post['email']);
    $password    = strip_tags($post['password']);
    $level    = strip_tags($post['level']);

    // enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);

    // query ubah data
    $query = "UPDATE akun SET nama = '$nama', username = '$username', email = '$email', password ='$password', level = '$level' WHERE id_akun = $id_akun";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// fungsi menghapus data akun
function delete_akun($id_akun)
{
    global $db;

    // query hapus data akun
    $query = "DELETE FROM akun WHERE id_akun = $id_akun";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}


