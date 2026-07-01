<?php

include 'koneksi.php';

$nim=$_POST['nim'];

$nama=$_POST['nama'];

$prodi=$_POST['prodi'];

$semester=$_POST['semester'];

$alamat=$_POST['alamat'];

mysqli_query($conn,"INSERT INTO mahasiswa VALUES
('','$nim','$nama','$prodi','$semester','$alamat')");

header("location:mahasiswa.php");

?>