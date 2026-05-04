<?php
$server   = "localhost";
$user_db  = "root";
$pass_db  = "";
$nama_db  = "mahasiswa";

$koneksi = mysqli_connect($server, $user_db, $pass_db, $nama_db);

if (!$koneksi) {
    die("Database tidak terhubung: " . mysqli_connect_error());
}
?>