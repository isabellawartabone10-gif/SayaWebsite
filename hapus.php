<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['akses'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE id='$id'");

header("Location: eksekusi.php");
?>