<?php

include 'konek.php';

if(isset($_POST['simpan']))
{
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status'];

    mysqli_query($koneksi,"
        INSERT INTO peminjaman
        (nama_peminjam, kelas, tanggal_pinjam, status)
        VALUES
        ('$nama','$kelas','$tanggal','$status')
    ");

    header("Location: index.php");
    exit;
}
?>