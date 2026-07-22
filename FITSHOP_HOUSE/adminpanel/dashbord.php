<?php
include 'koneksi.php';

$total_produk = mysqli_num_rows(
    mysqli_query($koneksi, "SELECT * FROM produk")
);
$total_kategori = mysqli_num_rows(
    mysqli_query($koneksi, "SELECT * FROM kategori")
);

$total_user = mysqli_num_rows(
    mysqli_query($koneksi, "SELECT * FROM users")
);

$total_pelanggan = mysqli_num_rows(
    mysqli_query($koneksi, "SELECT * FROM pelanggan")
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin - Fitshop House</title>
    <link rel="stylesheet" href="../css/dashbord.css">
</head>
<body>

<div class="sidebar">
    <h2>FITSHOP HOUSE</h2>

    <a href="#" class="active">Beranda</a>
    <a href="produk.php">Produk</a>
    <a href="kategori.php">Kategori</a>
    <a href="pelanggan.php">Pelanggan</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main-content">

    <div class="header">
        <h1>Dashboard Admin</h1>
        <p>Dashboard admin digunakan untuk mengelola data produk, kategori, dan pelanggan pada Fitshop House.</p>
    </div>

    <h2 class="judul-statistik">Ringkasan Toko</h2>

    <div class="cards">

        <div class="card">
    <h2><?php echo $total_produk; ?></h2>
    <p>Total Produk</p>
    </div>

        <div class="card">
    <h2><?php echo $total_kategori; ?></h2>
    <p>Total Kategori</p>
</div>

<div class="card">
    <h2><?php echo $total_pelanggan; ?></h2>
    <p>Total Pelanggan</p>
</div>


    </div>

</div>

</body>
</html>