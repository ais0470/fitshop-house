<?php
include 'koneksi.php';

$dataKategori = mysqli_query($koneksi, "SELECT * FROM kategori");

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
   $stok = $_POST['stok'];
    $detail = $_POST['detail'];
    $foto = $_FILES['foto']['name'];

    move_uploaded_file(
    $_FILES['foto']['tmp_name'],
    "../images/" . $foto
);

   mysqli_query($koneksi,
    "INSERT INTO produk
(kategori_id, nama, harga, foto, detail, ketersediaan_stok)
VALUES
('$kategori','$nama','$harga','$foto','$detail','$stok')"
   );

   $pesan = "✅ Data berhasil diterima";

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="../css/dashbord.css">
</head>
<body>

<div class="sidebar">
    <h2>FITSHOP HOUSE</h2>

    <a href="dashbord.php">Beranda</a>
    <a href="produk.php" class="active">Produk</a>
    <a href="#">Pelanggan</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main-content">

    <h1>Tambah Produk</h1>

    <?php
if(isset($pesan)){
    echo "<p style='color:green; font-weight:bold;'>$pesan</p>";
}
?>

    <form method="POST" enctype="multipart/form-data">

        <label>Nama Produk</label><br>
        <input type="text" name="nama"><br><br>

        <label>Kategori</label><br>

        <select name="kategori" required>

        <option value="">-- Pilih Kategori --</option>

<?php
while($k = mysqli_fetch_array($dataKategori)){
?>

<option value="<?= $k['id']; ?>">
    <?= $k['nama']; ?>
</option>

<?php } ?>

</select>

<br><br>

        <label>Harga</label><br>
       <input type="number" name="harga"><br><br>

        <label>Stok</label><br>
        <input type="number" name="stok"><br><br>

        <label>Gambar Produk</label><br>
        <input type="file" name="foto"><br><br>

        <label>Detail Produk</label><br>
        <textarea rows="4" name="detail"></textarea><br><br>

        <button type="submit" name="simpan" class="btn-tambah">
        Simpan Produk
        </button>

    </form>

</div>

</body>
</html>