<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
}
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>

<style>
.bg-hydrangea-purple { background-color: #E6E6FA; }
.bg-hydrangea-green { background-color: #F0FFF0; }
.text-hydrangea-purple { color: #9370DB; }
.text-hydrangea-green { color: #32CD32; }
</style>

</head>

<body class="bg-hydrangea-purple p-6">

<h1 class="text-3xl font-bold text-hydrangea-purple mb-6">
Dashboard - Aku & Kamu
</h1>

<a href="logout.php" class="bg-red-400 px-4 py-2 rounded">Logout</a>

<!-- FORM -->
<div class="bg-white p-6 rounded shadow mt-6">
<form action="simpan.php" method="POST" enctype="multipart/form-data">

<input type="text" name="nama" placeholder="Nama"
class="w-full p-2 border mb-3">

<textarea name="deskripsi" placeholder="Deskripsi"
class="w-full p-2 border mb-3"></textarea>

<input type="file" name="file" class="mb-3">

<button type="submit"
class="bg-hydrangea-green px-4 py-2 rounded">
Simpan
</button>

</form>
</div>

<!-- DATA -->
<div class="mt-6">
<?php
$data = mysqli_query($conn, "SELECT * FROM laporan");

while($d = mysqli_fetch_array($data)){
?>
<div class="bg-white p-4 mb-4 rounded shadow">
<p><b><?= $d['nama']; ?></b></p>
<p><?= $d['deskripsi']; ?></p>

<?php if($d['file']){ ?>
<img src="upload/<?= $d['file']; ?>" width="100">
<?php } ?>

<br>
<a href="edit.php?id=<?= $d['id']; ?>" class="text-blue-500">Edit</a>
<a href="hapus.php?id=<?= $d['id']; ?>" class="text-red-500">Hapus</a>
</div>
<?php } ?>
</div>

</body>
</html>