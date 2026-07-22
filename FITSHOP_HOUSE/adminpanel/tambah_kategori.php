<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];

    mysqli_query($koneksi,
    "INSERT INTO kategori(nama)
    VALUES('$nama')");

    header("location:kategori.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kategori</title>
    <link rel="stylesheet" href="../css/dashbord.css">
</head>
<body>

<div class="sidebar">
    <h2>FITSHOP HOUSE</h2>

    <a href="dashbord.php">Beranda</a>
    <a href="produk.php">Produk</a>
    <a href="kategori.php" class="active">Kategori</a>
    <a href="pesanan.php">Pesanan</a>
    <a href="pelanggan.php">Pelanggan</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main-content">

    <h1>Tambah Kategori</h1>

    <form method="POST">

        <p>Nama Kategori</p>
        <br>

        <input type="text" name="nama" required>

        <br><br>

        <button type="submit" name="simpan">
            Simpan
        </button>

    </form>

</div>

</body>
</html>