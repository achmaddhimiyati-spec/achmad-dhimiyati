<?php

include 'koneksi.php';

$id=$_POST['id_mahasiswa'];

$mk=$_POST['mata_kuliah'];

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

$ket="Lulus";

}else{

$ket="Tidak Lulus";

}

mysqli_query($conn,"INSERT INTO nilai VALUES(

'',

'$id',

'$mk',

'$uts',

'$uas',

'$tugas',

'$akhir',

'$grade',

'$ket'

)");

header("location:nilai.php");

?>