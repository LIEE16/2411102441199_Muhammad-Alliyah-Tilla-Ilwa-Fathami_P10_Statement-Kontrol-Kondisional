
<?php
$tahun = $_POST['tahun'];

if ($tahun % 4 == 0) {
    echo $tahun." Merupakan TAHUN KABISAT";
}
else {
    echo $tahun." Bukan TAHUN KABISAT";
}
?>
