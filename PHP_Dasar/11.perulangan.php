<?php 
//PERUALANGAN 
//for
for ($i=0; $i<20; $i++){
    echo "$i. Halo ini PHP";
}

for ($x = 0; $x <= 1000; $x++)
{
		echo "Nomor Antrian yang tersedia: $x <br>";
}

//for array
$arr_warna	= ['merah','biru','kuning','merah','hijau','biru','merah','biru','kuning','merah','hijau','biru'];
$jumlah=0;
//jumlah elemen array ada 11
for($i=0;$i<11;$i++)
{
    if($arr_warna[$i]=='merah')
    {
        $jumlah++;
    }
}
echo "Jumlah warna merah ".$jumlah;

//while
$arr_warna	= ['merah','biru','kuning','merah','hijau','biru','merah','biru','kuning','merah','hijau','biru'];
$jumlah	=0;
$i		=0;
while($i<=11)
{
    if($arr_warna[$i]=='merah')
    {
        $jumlah++;
    }
    $i++;
}
echo "Jumlah warna merah ".$jumlah;

//do... while
$x=1;
do
{
    echo "Nomor Antrian yang tersedia: $x <br>";
    $x++;
}
while ($x <= 15);

//foreach
$arr_warna	= ['merah','biru','kuning','hitam','hijau','biru','pink','biru','jingga'];
$jumlah_merah=0;
foreach ($arr_warna as $key=> $value) 
{
    echo "Warna pada elemen array ke-$key adalah $value <br>";
    if($value=='merah')
    {
        $jumlah_merah++;
    }
} 
echo "Jumlah warna merahnya adalah $jumlah_merah";

//break
$arr_warna	= ['merah','biru','kuning','hitam','hijau','biru','pink','biru','jingga'];
echo "Saya mencari warna hitam<br>";
foreach ($arr_warna as $key=> $value) 
{
    echo "Warna pada elemen array ke-$key adalah $value <br>";
    if($value=='hitam')
    {
        echo "<b>Nah Warna Hitam sudah ditemukan! Dia berada pada indeks ke-$key</b>";
        break;
    }
} 

//continue
$arr_warna	= ['merah','biru','kuning','hitam','hijau','biru','pink','biru','jingga'];
foreach ($arr_warna as $key=> $value) 
{
    if($value=='hitam')
	{
    continue;
	}
	echo "Warna pada elemen array ke-$key adalah $value <br>";
} 
?>