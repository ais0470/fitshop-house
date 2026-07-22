<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];

    mysqli_query($koneksi,
    "UPDATE kategori SET nama='$nama' WHERE id='$id'");

    header("Location:kategori.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Kategori</title>
    <link rel="stylesheet" href="../css/dashbord.css">
</head>
<body>

<div class="main-content">

    <h1>Edit Kategori</h1>

    <form method="POST">

        <label>Nama Kategori</label><br><br>

        <input type="text"
               name="nama"
               value="<?php echo $d['nama']; ?>">

        <br><br>

        <button type="submit"
                name="simpan"
                class="btn-tambah">
            Simpan
        </button>

    </form>

</div>

</body>
</html>