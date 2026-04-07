<?php
include 'koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$deskripsi = $_POST['deskripsi'];

mysqli_query($conn, "UPDATE laporan SET 
nama='$nama', deskripsi='$deskripsi'
WHERE id='$id'");

header("Location: dashboard.php");
?>