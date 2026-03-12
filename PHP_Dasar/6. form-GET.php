
<?php
// 1. $GET
$nama = $_GET['nama'];
$alamat = $_GET['alamat'];
?>


<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Belajat FORM PHP</title>
    </head>
    <body>
        <form>
            <input type="text" name="nama">
            <input type="text" name="alamat">
            <input type="submit">
        </form>
        <h1>Selamat Datang, <?php echo $nama;?></h1>
        <p>Anda tinggal di <?php echo $alamat;?></p>
        <p>Selamat belajar back-end dasar PHP</p>
    </body>
</html>


    
