<?php
function hitungTotalNilai($nilaiArray) {
    $total = 0;
    foreach ($nilaiArray as $n) {
        $total += $n; // Menambahkan setiap elemen ke variabel total
    }
    return $total;
}

// Contoh penggunaan
$daftarNilai = [10, 20, 30, 40];
echo "Total Nilai: " . hitungTotalNilai($daftarNilai);
?>