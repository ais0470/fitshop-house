<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $nama_pelanggan = $_POST['nama_pelanggan'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];

    mysqli_query($koneksi,"INSERT INTO pelanggan VALUES(
        NULL,
        '$nama_pelanggan',
        '$email',
        '$no_hp',
        '$alamat'
    )");

    header("Location: pelanggan.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pelanggan - Fitshop House</title>
    <link rel="stylesheet" href="../css/dashbord.css">
</head>
<body>

<div class="sidebar">
    <h2>FITSHOP HOUSE</h2>

    <a href="dashbord.php">Beranda</a>
    <a href="produk.php">Produk</a>
    <a href="kategori.php">Kategori</a>
    <a href="pesanan.php">Pesanan</a>
    <a href="pelanggan.php" class="active">Pelanggan</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main-content">

<h1>Tambah Pelanggan</h1>

<form method="POST">

    <label>Nama Pelanggan</label><br>
    <input type="text" name="nama_pelanggan" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>No HP</label><br>
    <input type="text" name="no_hp" required><br><br>

    <label>Alamat</label><br>
    <textarea name="alamat" rows="4" required></textarea><br><br>

    <button type="submit" name="simpan" class="btn-tambah">
        Simpan Pelanggan
    </button>

</form>

</div>

</body>
</html>