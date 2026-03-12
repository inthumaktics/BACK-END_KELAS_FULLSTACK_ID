<?php

//Membuat fungsi sendiri
function cetakPesan($nama = null) {
	if(empty($nama))
		echo "Selamat datang!";
	else
		echo "Selamat datang, $nama!";
}

cetakPesan("coba");

//Mengembalikan hasil proses fungsi (return)
$alas=10;
$tinggi=5;
function luas_segitiga($alas, $tinggi) 
{
    $luas= $alas * $tinggi/2;
    return $luas;
}
echo "Luas segitiga adalah " . luas_segitiga($alas, $tinggi) . "<br>";

//parameter referensi
function gantiNama(&$nama)
{
    $nama="Indah";
}
$nama="Risa";
gantiNama($nama);
echo $nama;

?>