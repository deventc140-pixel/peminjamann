<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "peminjaman_lcd"
);

if(!$koneksi){
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>