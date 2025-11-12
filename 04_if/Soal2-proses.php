<?php
$jamKerja = $_POST['jamKerja'];
$upahPerJam = 2000;
$upahLembur = 3000;

if ($jamKerja > 48) {
    $jamLembur = $jamKerja - 48;
    $gaji = (48 * $upahPerJam) + ($jamLembur * $upahLembur);
}
else {
    $gaji = $jamKerja * $upahPerJam;
}

echo "Jumlah Gaji : Rp. ".$gaji;
?>