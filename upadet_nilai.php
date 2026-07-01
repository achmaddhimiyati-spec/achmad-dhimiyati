<?php

include 'koneksi.php';

$id=$_POST['id'];

$id_mahasiswa=$_POST['id_mahasiswa'];

$mata_kuliah=$_POST['mata_kuliah'];

$tugas=$_POST['tugas'];

$uts=$_POST['uts'];

$uas=$_POST['uas'];

$akhir=($tugas*0.30)+($uts*0.30)+($uas*0.40);

if($akhir>=85){

$grade="A";

}elseif($akhir>=75){

$grade="B";

}elseif($akhir>=65){

$grade="C";

}elseif($akhir>=50){

$grade="D";

}else{

$grade="E";

}

if($akhir>=60){

$status="Lulus";

}else{

$status="Tidak Lulus";

}

mysqli_query($conn,"UPDATE nilai SET

id_mahasiswa='$id_mahasiswa',

mata_kuliah='$mata_kuliah',

tugas='$tugas',

uts='$uts',

uas='$uas',

nilai_akhir='$akhir',

grade='$grade',

keterangan='$status'

WHERE id='$id'

");

header("Location:nilai.php");

?>