<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['akses'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id='$id'");
$hasil = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {

    $nama  = $_POST['nama'];
    $email = $_POST['email'];

    mysqli_query($koneksi, "UPDATE mahasiswa SET nama='$nama', email='$email' WHERE id='$id'");
    header("Location: eksekusi.php");
}
?>

<h3>Edit Data</h3>

<form method="POST">
    Nama <br>
    <input type="text" name="nama" value="<?php echo $hasil['nama']; ?>" required><br><br>

    Email <br>
    <input type="email" name="email" value="<?php echo $hasil['email']; ?>" required><br><br>

    <button type="submit" name="update">Update</button>
</form>