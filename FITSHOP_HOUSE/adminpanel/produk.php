<?php
include 'koneksi.php';

$data = mysqli_query($koneksi,
"SELECT produk.*, kategori.nama AS nama_kategori
FROM produk
LEFT JOIN kategori
ON produk.kategori_id = kategori.id");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Produk - Fitshop House</title>
    <link rel="stylesheet" href="../css/dashbord.css">
</head>
<body>

<div class="sidebar">
    <h2>FITSHOP HOUSE</h2>

    <a href="dashbord.php">Beranda</a>
    <a href="#" class="active">Produk</a>
    <a href="kategori.php">Kategori</a>
    <a href="pelanggan.php">Pelanggan</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main-content">

   <h1>Data Produk</h1>

<div class="area-tombol">
    <a href="tambah_produk.php" class="btn-tambah">
        + Tambah Produk
    </a>
</div>

<div class="produk-container">

<?php
while($d = mysqli_fetch_array($data)){
?>

<div class="produk-card">

    <img src="../images/<?php echo $d['foto']; ?>" class="foto-produk">

    <h3><?php echo $d['nama']; ?></h3>

    <p class="kategori">
    Kategori : <?php echo $d['nama_kategori']; ?>
</p>

    <p class="harga">
        Rp <?php echo number_format($d['harga']); ?>
    </p>

    <p class="stok">
    Stok : <?php echo $d['ketersediaan_stok']; ?>
    </p>

    <div class="aksi">
        <a href="edit_produk.php?id=<?php echo $d['id']; ?>" class="btn-edit">
            Edit
        </a>

        <a href="hapus_produk.php?id=<?php echo $d['id']; ?>"
        class="btn-hapus"
        onclick="return confirm('Yakin hapus produk?')">
            Hapus
        </a>
    </div>

</div>

<?php
}
?>

</div>

</div>

</body>
</html>