<?php
function hitungLuasPersegi($sisi) {
    return $sisi * $sisi;
}

// Memanggil dan menampilkan hasil return
$hasil = hitungLuasPersegi(10);
echo "Luas Persegi adalah: " . $hasil;
?>