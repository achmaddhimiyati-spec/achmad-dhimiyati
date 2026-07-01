<?php
include 'koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($conn,"
SELECT *
FROM nilai
JOIN mahasiswa
ON nilai.id_mahasiswa = mahasiswa.id
WHERE nilai.id='$id'
");

$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Nilai</title>

</head>

<body>

<h2>Edit Nilai Mahasiswa</h2>

<form action="update_nilai.php" method="POST">

<input type="hidden" name="id" value="<?= $data['id']; ?>">

Mahasiswa

<select name="id_mahasiswa">

<?php

$mhs = mysqli_query($conn,"SELECT * FROM mahasiswa");

while($m=mysqli_fetch_array($mhs))
{

?>

<option
value="<?= $m['id']; ?>"

<?php

if($m['id']==$data['id_mahasiswa'])

echo "selected";

?>

>

<?= $m['nim']; ?> - <?= $m['nama']; ?>

</option>

<?php } ?>

</select>

<br><br>

Mata Kuliah

<input type="text"
name="mata_kuliah"
value="<?= $data['mata_kuliah']; ?>">

<br><br>

Nilai Tugas

<input type="number"
name="tugas"
value="<?= $data['tugas']; ?>">

<br><br>

Nilai UTS

<input type="number"
name="uts"
value="<?= $data['uts']; ?>">

<br><br>

Nilai UAS

<input type="number"
name="uas"
value="<?= $data['uas']; ?>">

<br><br>

<input type="submit" value="Update">

</form>

</body>

</html>