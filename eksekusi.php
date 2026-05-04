<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['akses'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['simpan'])) {

    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);

    $sql = "INSERT INTO mahasiswa (nama,email) VALUES ('$nama','$email')";
    mysqli_query($koneksi, $sql);

    echo "<p style='color:green;'>Data berhasil disimpan.</p>";
}

$tampil = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
?>

<h3>Data Mahasiswa</h3>

<a href="form.php">Tambah Data</a><br><br>

<table border="1" cellpadding="5">
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Aksi</th>
</tr>

<?php
while ($row = mysqli_fetch_assoc($tampil)) {
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['nama']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td>
        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="hapus.php?id=<?php echo $row['id']; ?>">Hapus</a>
    </td>
</tr>
<?php } ?>

</table>

<br>
<a href="beranda.php">Kembali</a>