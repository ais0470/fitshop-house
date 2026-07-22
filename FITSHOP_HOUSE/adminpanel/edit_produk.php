<?php

include 'koneksi.php';

$dataKategori = mysqli_query($koneksi, "SELECT * FROM kategori");

$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM produk WHERE id='$id'");

$d = mysqli_fetch_array($data);
if(isset($_POST['update'])){

   $nama = $_POST['nama'];
$kategori = $_POST['kategori'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];
$detail = $_POST['detail'];

    $foto = $_FILES['foto']['name'];
    if($foto != ""){

    move_uploaded_file(
        $_FILES['foto']['tmp_name'],
        "../images/".$foto
    );

}

    if($foto != ""){

    mysqli_query($koneksi,
"UPDATE produk SET
kategori_id='$kategori',
nama='$nama',
harga='$harga',
ketersediaan_stok='$stok',
foto='$foto',
detail='$detail'
WHERE id='$id'");

}else{

  mysqli_query($koneksi,
"UPDATE produk SET
kategori_id='$kategori',
nama='$nama',
harga='$harga',
ketersediaan_stok='$stok',
detail='$detail'
WHERE id='$id'");
}

    header("location:produk.php");
}

?>
<!DOCTYPE html>
<html>
<head>
    <head>
    <title>Edit Produk</title>
    <link rel="stylesheet" href="../css/dashbord.css">
</head>
</head>
<body>
    <div class="sidebar">
    <h2>FITSHOP HOUSE</h2>

    <a href="dashbord.php">Beranda</a>
    <a href="produk.php" class="active">Produk</a>
    <a href="pelanggan.php">Pelanggan</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main-content">

<h1>Edit Produk</h1>

<form method="POST" enctype="multipart/form-data">

    Nama Produk <br>
    <input type="text" name="nama"
    value="<?php echo $d['nama']; ?>">
    <br><br>

        Kategori <br>

<select name="kategori">

<?php
$dataKategori = mysqli_query($koneksi, "SELECT * FROM kategori");

while($k = mysqli_fetch_array($dataKategori)){
?>

<option value="<?php echo $k['id']; ?>"
<?php if($k['id'] == $d['kategori_id']) echo "selected"; ?>>

<?php echo $k['nama']; ?>

</option>

<?php } ?>

</select>

<br><br>

    Harga <br>
    <input type="number" name="harga"
    value="<?php echo $d['harga']; ?>">
    <br><br>

    Stok <br>
<input type="number"
name="stok"
value="<?php echo $d['ketersediaan_stok']; ?>">

<br><br>

    Foto Saat Ini <br>

    <img src="../images/<?php echo $d['foto']; ?>" width="200">

    <br><br>

    Ganti Foto <br>

    <input type="file" name="foto">

    <br><br>

    Detail <br>
    <textarea name="detail" rows="5"><?php echo $d['detail']; ?></textarea>
    <br><br>

    <button type="submit" name="update" class="btn-tambah">
    Update Produk
    </button>

</form>
</div>

</body>
</html>