<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE id_pelanggan='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $nama_pelanggan = $_POST['nama_pelanggan'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];

    mysqli_query($koneksi,"UPDATE pelanggan SET
        nama_pelanggan='$nama_pelanggan',
        email='$email',
        no_hp='$no_hp',
        alamat='$alamat'
        WHERE id_pelanggan='$id'
    ");

    header("Location: pelanggan.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pelanggan - Fitshop House</title>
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

<h1>Edit Pelanggan</h1>

<form method="POST">

    <label>Nama Pelanggan</label><br>
    <input type="text" name="nama_pelanggan"
    value="<?php echo $d['nama_pelanggan']; ?>" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email"
    value="<?php echo $d['email']; ?>" required><br><br>

    <label>No HP</label><br>
    <input type="text" name="no_hp"
    value="<?php echo $d['no_hp']; ?>" required><br><br>

    <label>Alamat</label><br>
    <textarea name="alamat" rows="4" required><?php echo $d['alamat']; ?></textarea><br><br>

    <button type="submit" name="update" class="btn-tambah">
        Update Pelanggan
    </button>

</form>

</div>

</body>
</html>