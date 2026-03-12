<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Formulir</title>
</head>

<body>
    <h1>FORMULIR PENDAFTARAN: </h1>
    <h2>Selamat Anda Telah Terdaftar</h2>
    <h3>Atas nama: <?php echo $_POST['nama'];
    ?> </h3>
    <h3>Dengan ID: <?php echo $_POST['id_member'];
    ?> </h3>
    <h3>Usia anda: <?php echo $_POST['usia'];
    ?> </h3>
    <h3>Jenis Kelamin: <?php echo $_POST['Perempuan'] or ['Laki-Laki'];
    ?> </h3>
    <h3>Alamat anda saat ini: <?php echo $_POST['alamat'];
    ?> </h3>




</body>

</html>