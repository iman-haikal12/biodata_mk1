
<?php

$conn = mysqli_connect("localhost", "root", "", "biodata_mk1");

$sql = "SELECT * FROM pelajar";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<body>

<h2>Senarai Biodata Pelajar</h2>

<table border="1">

<tr>
    <th>Nama</th>
    <th>No Matriks</th>
    <th>Kelas</th>
    <th>Jantina</th>
</tr>

<?php

while ($row = mysqli_fetch_assoc($result)) {

?>

<tr>
    <td><?php echo $row['nama']; ?></td>
    <td><?php echo $row['matriks']; ?></td>
    <td><?php echo $row['kelas']; ?></td>
    <td><?php echo $row['jenis_kelamin']; ?></td>
</tr>

<?php
}
?>

</table>

<br>

<a href="index.php">Kembali</a>

</body>
</html>
