<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir</title>
</head>

<body>
    <h1>FORMULIR PENDAFTARAN: </h1>
    <form action="proses.php" method="POST">
        <input type="text" name="nama" placeholder="Nama User"> <br>
        <input type="number" name="id_member" placeholder="ID Member"> <br>
        <input type="number" name="usia" placeholder="Usia"><br>
        <input type="radio" name="Perempuan"> Perempuan
        <input type="radio" name="Laki-Laki"> Laki-Laki <br>
        <input type=" text" name="alamat" placeholder="Alamat"><br>
        <input type="submit" value="Submit"> <br>
    </form>
</body>

</html>