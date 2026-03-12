<?php
//if Else
$nilai = 60;
if ($nilai >= 65) {
    echo "Selamat Anda Lulus. Nilai Anda". $nilai;
}
else{
    echo "Mohon maaf Anda Tidak Lulus. Nilai Anda". $nilai;
}

//if Elseif Else
if ($nilai >= 80){
    echo "Nilai Anda A";
} else if($nilai >= 70){
    echo "Nilai Anda B";
} else if($nilai >= 50){
    echo "Nilai Anda C";
} else if($nilai >= 40){
    echo "Nilai Anda D";
}else {
    echo "Nilai Anda E";
}

//if bersarang
$nilai_tes = 85;
$wawancara = 'A';
if ($nilai_tes >= 70){
    echo "Anda Lulus.";

    if($wawancara == 'A'){
        echo "Predikat Anda Sangat Memuaskan";
    } else if($wawancara == 'B'){
        echo "Predikat Anda Memuaskan";
    } else{
        echo "Predikat Anda Cukup";
    }
} else {
    echo "Anda belum lulus.";
}

//switch
switch($nilai) {
    case 'A':
        echo "Nilai anda sangat memuaskan";
        break;
    case 'B';
        echo "Nilai anda memuaskan";
        break;
    case 'C';
        echo "Nilai anda cukup";
        break;
    case 'E';
        echo "Nilai anda jelek!!!!";
        break;
    default;
        echo "Nilai salah";
        break;
}

//Pengecekan kondisi ganda
$ukuran = 'XL';
$warna = 'Blue';
$biaya = 700000;
$b_tambahan = 15000;

if($ukuran == 'XL' && $warna == 'yellow'){
    $total = $biaya+$b_tambahan;
    echo "Total pesanan anda =". $total;
} else {
    echo "Total pesanan anda =". $biaya;
}

//Ternary operator
echo ($nilai >= 80) ? "Anda lulus" : "Anda tidak lulus";

//
?>