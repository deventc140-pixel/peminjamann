<?php

include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query(
$koneksi,
"SELECT * FROM peminjaman WHERE id='$id'"
);

$d = mysqli_fetch_array($data);

if(isset($_POST['update']))
{
    mysqli_query($koneksi,"
    UPDATE peminjaman
    SET
    nama_peminjam='$_POST[nama]',
    kelas='$_POST[kelas]',
    tanggal_pinjam='$_POST[tanggal]',
    status='$_POST[status]'
    WHERE id='$id'
    ");

    header("Location:index.php");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>Edit Data</h2>

<form method="POST">

<div class="form-group">
<label>Nama Peminjam</label>
<input
type="text"
name="nama"
value="<?= $d['nama_peminjam']; ?>"
required>
</div>

<div class="form-group">
<label>Kelas</label>
<input
type="text"
name="kelas"
value="<?= $d['kelas']; ?>"
required>
</div>

<div class="form-group">
<label>Tanggal Pinjam</label>
<input
type="date"
name="tanggal"
value="<?= $d['tanggal_pinjam']; ?>"
required>
</div>

<div class="form-group">
<label>Status</label>

<select name="status">

<option value="Dipinjam"
<?= $d['status']=="Dipinjam" ? "selected" : ""; ?>>
Dipinjam
</option>

<option value="Dikembalikan"
<?= $d['status']=="Dikembalikan" ? "selected" : ""; ?>>
Dikembalikan
</option>

</select>

</div>

<button type="submit" name="update">
Update
</button>

</form>

</div>

</body>
</html>