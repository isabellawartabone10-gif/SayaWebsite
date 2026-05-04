<?php
session_start();
if (!isset($_SESSION['akses'])) {
    header("Location: login.php");
    exit;
}
?>

<h2>Halaman Beranda</h2>
<p>Selamat datang, <?php echo $_SESSION['akses']; ?>!</p>

<a href="form.php">Tambah Data</a> |
<a href="eksekusi.php">Lihat Data</a>