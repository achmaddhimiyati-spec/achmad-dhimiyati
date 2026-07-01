<?php
include 'koneksi.php';
?>

<!DOCTYPE html>

<html>

<head>

<title>Data Mahasiswa</title>

</head>

<body>

<h2>Input Data Mahasiswa</h2>

<form action="simpan.php" method="POST">

NIM

<br>

<input type="text" name="nim">

<br><br>

Nama

<br>

<input type="text" name="nama">

<br><br>

Program Studi

<br>

<input type="text" name="prodi">

<br><br>

Semester

<br>

<input type="number" name="semester">

<br><br>

Alamat

<br>

<textarea name="alamat"></textarea>

<br><br>

<input type="submit" value="Simpan">

</form>

<hr>

<h2>Data Mahasiswa</h2>

<table border="1" cellpadding="10">

<tr>

<th>No</th>

<th>NIM</th>

<th>Nama</th>

<th>Prodi</th>

<th>Semester</th>

<th>Alamat</th>

<th>Aksi</th>

</tr>

<?php

$no=1;

$data=mysqli_query($conn,"SELECT * FROM mahasiswa");

while($d=mysqli_fetch_array($data)){

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $d['nim'] ?></td>

<td><?= $d['nama'] ?></td>

<td><?= $d['prodi'] ?></td>

<td><?= $d['semester'] ?></td>

<td><?= $d['alamat'] ?></td>

<td>

<a href="edit.php?id=<?= $d['id'] ?>">Edit</a>

|

<a href="hapus.php?id=<?= $d['id'] ?>">Hapus</a>

</td>

</tr>

<?php } ?>

</table>

</body>

</html>