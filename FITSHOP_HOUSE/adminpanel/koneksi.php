<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "fitshop_house"
);

if(!$koneksi){
    die("Koneksi Gagal");
}

?>