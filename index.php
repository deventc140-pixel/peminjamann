<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Peminjaman LCD</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Sistem Peminjaman LCD Sekolah</h1>

<a href="tambah.php" class="btn">+ Tambah Data</a>

<table>

<tr>
    <th>ID</th>
    <th>Nama Peminjam</th>
    <th>Kelas</th>
    <th>Tanggal Pinjam</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php

$data = mysqli_query($koneksi,"SELECT * FROM peminjaman");

while($d = mysqli_fetch_array($data))
{
?>

<tr>
    <td><?= $d['id']; ?></td>
    <td><?= $d['nama_peminjam']; ?></td>
    <td><?= $d['kelas']; ?></td>
    <td><?= $d['tanggal_pinjam']; ?></td>
    <td><?= $d['status']; ?></td>
    <td>
        <a class="btn-edit" href="edit.php?id=<?= $d['id']; ?>">Edit</a>

        <a class="btn-delete"
        onclick="return confirm('Yakin ingin menghapus data?')"
        href="hapus.php?id=<?= $d['id']; ?>">
        Hapus
        </a>
    </td>
</tr>

<?php
}
?>

</table>

</div>

</body>
</html>