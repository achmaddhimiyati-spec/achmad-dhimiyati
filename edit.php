<?php

include 'koneksi.php';

$id=$_GET['id'];

$data=mysqli_query($conn,"SELECT * FROM mahasiswa WHERE id='$id'");

$d=mysqli_fetch_array($data);

?>

<form action="update.php" method="POST">

<input type="hidden" name="id" value="<?= $d['id'] ?>">

NIM

<input type="text" name="nim" value="<?= $d['nim'] ?>">

Nama

<input type="text" name="nama" value="<?= $d['nama'] ?>">

Prodi

<input type="text" name="prodi" value="<?= $d['prodi'] ?>">

Semester

<input type="number" name="semester" value="<?= $d['semester'] ?>">

Alamat

<textarea name="alamat"><?= $d['alamat'] ?></textarea>

<input type="submit" value="Update">

</form>