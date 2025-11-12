<?php
$jamKerja = $_POST['jamKerja'];
$golongan = $_POST['golongan'];

$upahPerJam = 0;
switch ($golongan) {
    case 'A':
        $upahPerJam = 4000;
        break;
    case 'B':
        $upahPerJam = 5000;
        break;
    case 'C':
        $upahPerJam = 6000;
        break;
    case 'D':
        $upahPerJam = 7500;
        break;
}

$upahLembur = 3000;

if ($jamKerja > 48) {
    $jamLembur = $jamKerja - 48;
    $gaji = (48 * $upahPerJam) + ($jamLembur * $upahLembur);
}
else {
    $gaji = $jamKerja * $upahPerJam;
}

echo "Golongan : ".$golongan."<br>";
echo "Jumlah Jam Kerja : ".$jamKerja." jam<br>";
echo "Total Gaji : Rp. ".$gaji;

?>