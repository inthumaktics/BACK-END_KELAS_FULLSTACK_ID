<!-- BUILT IN PHP FUNCTION -->

<?php
$nama = strtoupper("Erika Feb");
$hobi = ucwords("membaca buku, menulis, dan bermain musik");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>HALO, SELAMAT DATANG, <?php echo $nama, $hobi?></h1>
</body>

</html>


<!-- USERR DEFINED FUNCTION (UDF) -->
<?php
function notes(){
    echo "Ayo belajar PHP, Ayo ngoding tiap hari";
}
notes();

?>