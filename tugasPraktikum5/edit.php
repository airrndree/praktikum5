<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM laporan WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>

<form action="update.php" method="POST">
<input type="hidden" name="id" value="<?= $d['id']; ?>">
<input type="text" name="nama" value="<?= $d['nama']; ?>">
<textarea name="deskripsi"><?= $d['deskripsi']; ?></textarea>

<button type="submit">Update</button>
</form>