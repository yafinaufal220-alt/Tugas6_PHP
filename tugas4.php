<?php
function cekKelulusan($nilai) {
    if ($nilai >= 75) {
        return "Lulus";
    } else {
        return "Tidak Lulus";
    }
}

// Contoh penggunaan
echo "Hasil: " . cekKelulusan(70); // Output: Tidak Lulus
?>