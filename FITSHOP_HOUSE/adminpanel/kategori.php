<?php
include 'koneksi.php';

$data = mysqli_query($koneksi, "
SELECT
kategori.*,
COUNT(produk.id) AS jumlah_produk
FROM kategori
LEFT JOIN produk
ON kategori.id = produk.kategori_id
GROUP BY kategori.id
ORDER BY kategori.id DESC
");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Kategori - Fitshop House</title>
    <link rel="stylesheet" href="../css/dashbord.css">
</head>
<body>

<div class="sidebar">
    <h2>FITSHOP HOUSE</h2>

    <a href="dashbord.php">Beranda</a>
    <a href="produk.php">Produk</a>
    <a href="kategori.php" class="active">Kategori</a>
    <a href="pelanggan.php">Pelanggan</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main-content">

    <h1>Data Kategori</h1>

    <div class="area-tombol">
        <a href="tambah_kategori.php" class="btn-tambah">
            + Tambah Kategori
        </a>
    </div>

    <div class="kategori-container">

<table class="table-kategori">
    <tr>
        <th>No</th>
    <th>Nama Kategori</th>
    <th>Jumlah Produk</th>
    <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    while($d = mysqli_fetch_array($data)){
    ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $d['nama']; ?></td>

<td>
    <?php echo $d['jumlah_produk']; ?> Produk
</td>
<td>

            <a href="edit_kategori.php?id=<?php echo $d['id']; ?>" class="btn-edit">
                Edit
            </a>

            <a href="hapus_kategori.php?id=<?php echo $d['id']; ?>" class="btn-hapus">
                Hapus
            </a>
        </td>
    </tr>
    <?php } ?>
</table>

</div>
</div>

</body>
</html>