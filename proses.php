<?php

$conn = mysqli_connect("localhost", "root", "", "biodata_mk1");

$nama = $_POST['nama'];
$matriks = $_POST['matriks'];
$kelas = $_POST['kelas'];
$jenis_kelamin = $_POST['jenis_kelamin'];

$sql = "INSERT INTO pelajar (nama, matriks, kelas, jenis_kelamin)
VALUES ('$nama', '$matriks', '$kelas', '$jenis_kelamin')";

mysqli_query($conn, $sql);

header("Location: papar.php");

?>