<?php
function luasSegitigaSisi($a, $b, $c) {
    $s = ($a + $b + $c) / 2; // setengah keliling
    return sqrt($s * ($s - $a) * ($s - $b) * ($s - $c));
}

// Contoh penggunaan
$a = 5;
$b = 6;
$c = 7;
echo "Luas Segitiga (Heron): " . luasSegitigaSisi($a, $b, $c);
?>