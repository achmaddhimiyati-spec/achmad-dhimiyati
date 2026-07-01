<?php

include 'koneksi.php';

$id=$_POST['id'];

$nim=$_POST['nim'];

$nama=$_POST['nama'];

$prodi=$_POST['prodi'];

$semester=$_POST['semester'];

$alamat=$_POST['alamat'];

mysqli_query($conn,"UPDATE mahasiswa SET

nim='$nim',

nama='$nama',

prodi='$prodi',

semester='$semester',

alamat='$alamat'

WHERE id='$id'");

header("location:mahasiswa.php");

?>