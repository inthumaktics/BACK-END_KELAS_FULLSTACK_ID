<?php

//Menulis dan membaca file
// $isi = "halo erika";
// file_put_contents("file.txt", $isi);

$pesan="Ini hasil membuat file melalui PHP";
file_put_contents("file.txt",$pesan);
$isi_file = file_get_contents("file.txt");
echo $isi_file;

//menyimpan format
//serialize

$karyawan	=[
                ['nama'=>'Toni','alamat'=>'Bandung'],
                ['nama'=>'Naufal','alamat'=>'Bandung'],
                ['nama'=>'Davi','alamat'=>'Jakarta']
			];
$data = serialize($karyawan); //ubah array ke serealize
file_put_contents('data.txt',$data); //mengubah menjadi file
$output	= file_get_contents('data.txt'); //membaca file
$hasil	= unserialize($output); //ubah ke array
print_r($hasil);

//JSON
$karyawan	=[
                ['nama'=>'Toni','alamat'=>'Bandung'],
                ['nama'=>'Naufal','alamat'=>'Bandung'],
                ['nama'=>'Davi','alamat'=>'Jakarta']
			];
$data = json_encode($karyawan); //ubah ke json
file_put_contents('data.txt',$data); //mengubah jadi file
$output	= file_get_contents('data.txt');//membaca file
$hasil	= json_decode($output); //ubah ke array
print_r($hasil);


?>