<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>

<title>Nilai Mahasiswa</title>

</head>

<body>

<h2>Form Nilai Mahasiswa</h2>

<form action="simpan_nilai.php" method="POST">

Mahasiswa

<select name="id_mahasiswa">

<?php

$data=mysqli_query($conn,"SELECT * FROM mahasiswa");

while($m=mysqli_fetch_array($data)){

?>

<option value="<?= $m['id']; ?>">

<?= $m['nim']; ?> - <?= $m['nama']; ?>

</option>

<?php } ?>

</select>

<br><br>

Mata Kuliah

<input type="text" name="mata_kuliah">

<br><br>

Nilai Tugas

<input type="number" name="tugas">

<br><br>

Nilai UTS

<input type="number" name="uts">

<br><br>

Nilai UAS

<input type="number" name="uas">

<br><br>

<input type="submit" value="Simpan">

</form>

<hr>

<h2>Daftar Nilai</h2>

<table border="1" cellpadding="10">

<tr>

<th>No</th>

<th>NIM</th>

<th>Nama</th>

<th>Mata Kuliah</th>

<th>Tugas</th>

<th>UTS</th>

<th>UAS</th>

<th>Nilai Akhir</th>

<th>Grade</th>

<th>Keterangan</th>

<th>Aksi</th>

</tr>

<?php

$query = mysqli_query($conn,"
SELECT *
FROM nilai
JOIN mahasiswa
ON nilai.id_mahasiswa = mahasiswa.id
");

$no = 1;

while($d = mysqli_fetch_array($query))
{

?>

<tr>

    <td><?= $no++; ?></td>
    <td><?= $d['nim']; ?></td>
    <td><?= $d['nama']; ?></td>
    <td><?= $d['mata_kuliah']; ?></td>
    <td><?= $d['tugas']; ?></td>
    <td><?= $d['uts']; ?></td>
    <td><?= $d['uas']; ?></td>
    <td><?= $d['nilai_akhir']; ?></td>
    <td><?= $d['grade']; ?></td>
    <td><?= $d['keterangan']; ?></td>

    <td>
        <a href="edit_nilai.php?id=<?= $d['id']; ?>">Edit</a> |
        <a href="hapus_nilai.php?id=<?= $d['id']; ?>" onclick="return confirm('Yakin ingin menghapus data?')">Hapus</a>
    </td>

</tr>

<?php

}

?>