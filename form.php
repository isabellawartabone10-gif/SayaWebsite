<?php
session_start();
if (!isset($_SESSION['akses'])) {
    header("Location: login.php");
    exit;
}
?>

<h3>Input Data Mahasiswa</h3>

<form action="eksekusi.php" method="POST">
    Nama <br>
    <input type="text" name="nama" required><br><br>

    Email <br>
    <input type="email" name="email" required><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>

<br>
<a href="beranda.php">Kembali</a>