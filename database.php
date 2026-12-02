<?php
$db = mysqli_connect('localhost', 'root', '', 'crud-php');

// cek koneksi
if (!$db) {
    echo 'gagal';
}

function create_akun($data) {
    global $db;
    
    $nama = htmlspecialchars($data['nama']);
    $username = htmlspecialchars($data['username']);
    $email = htmlspecialchars($data['email']);
    $password = htmlspecialchars($data['password']);
    $level = htmlspecialchars($data['level']); // Menangkap data level dari form
    
    // Enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO akun VALUES(null, '$nama', '$username', '$email', '$password', '$level')";
    
    mysqli_query($db, $query);
    
    return mysqli_affected_rows($db);
}
?>