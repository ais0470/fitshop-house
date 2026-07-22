<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pelanggan - Fitshop House</title>
    <link rel="stylesheet" href="../css/dashbord.css">
</head>
<body>

<div class="sidebar">
    <h2>FITSHOP HOUSE</h2>

    <a href="dashbord.php">Beranda</a>
    <a href="produk.php">Produk</a>
    <a href="kategori.php">Kategori</a>
    <a href="pelanggan.php" class="active">Pelanggan</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main-content">

    <h1>Data Pelanggan</h1>

    <a href="tambah_pelanggan.php" class="btn-tambah">
        + Tambah Pelanggan
    </a>

    <div class="pelanggan-container">

        <table class="table-pelanggan">

            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;
            $data = mysqli_query($koneksi, "SELECT * FROM pelanggan");

            while($d = mysqli_fetch_array($data)){
            ?>

            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $d['nama_pelanggan']; ?></td>
                <td><?php echo $d['email']; ?></td>
                <td><?php echo $d['no_hp']; ?></td>
                <td><?php echo $d['alamat']; ?></td>
                <td>
                    <a href="edit_pelanggan.php?id=<?php echo $d['id_pelanggan']; ?>" class="btn-edit">
                        Edit
                    </a>

                    <a href="hapus_pelanggan.php?id=<?php echo $d['id_pelanggan']; ?>"
                       class="btn-hapus"
                       onclick="return confirm('Yakin ingin menghapus pelanggan ini?')">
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