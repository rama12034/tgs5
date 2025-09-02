<?php
function luasSegitiga($alas, $tinggi) {
    return 0.5 * $alas * $tinggi;
}

// Contoh penggunaan
$alas = 8;
$tinggi = 6;
echo "Luas Segitiga: " . luasSegitiga($alas, $tinggi);
?>