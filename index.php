<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata Anda</title>
</head>
<body>

    <h1>Biodata Anda</h1>

    <form action="proses.php" method="POST">

        <label for="nama">Nama</label>
        <input type="text" id="nama" name="nama" placeholder="Nama Anda" required>
        <br><br>

        <label for="matriks">No Matriks</label>
        <input type="text" id="matriks" name="matriks" placeholder="No Matriks" required>
        <br><br>

        <label for="kelas">Kelas Anda</label>
        <input type="text" id="kelas" name="kelas" placeholder="Kelas Anda" required>
        <br><br>

        <input type="radio" id="lelaki" name="jenis_kelamin" value="Lelaki">
        <label for="lelaki">Lelaki</label><br>

        <input type="radio" id="perempuan" name="jenis_kelamin" value="Perempuan">
        <label for="perempuan">Perempuan</label>
        <br><br>

        <input type="submit" value="Submit">

    </form>

</body>
</html>