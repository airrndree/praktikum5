<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$deskripsi = $_POST['deskripsi'];

$file = $_FILES['file']['name'];
$tmp = $_FILES['file']['tmp_name'];

move_uploaded_file($tmp, "upload/".$file);

mysqli_query($conn, "INSERT INTO laporan VALUES('', '$nama', '$deskripsi', '$file')");

header("Location: dashboard.php");
?>