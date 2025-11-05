<?php
if (isset($_POST['submit'])) {
    
    $jumlah_uang = (int)$_POST['jumlah_uang'];
    $sisa = $jumlah_uang;

    echo "<h2>Hasil Perhitungan Pecahan</h2>";
    echo "<p>Jumlah Uang: Rp. " . number_format($jumlah_uang, 0, ',', '.') . "</p>";
    echo "<p>Terdiri dari:</p>";
    
    // Rp. 100.000
    $pecahan_100rb = floor($sisa / 100000);
    $sisa = $sisa % 100000;
    echo "Rp. 100.000: " . $pecahan_100rb . " lembar<br>";

    // Rp. 50.000
    $pecahan_50rb = floor($sisa / 50000);
    $sisa = $sisa % 50000;
    echo "Rp. 50.000: " . $pecahan_50rb . " lembar<br>";

    // Rp. 20.000
    $pecahan_20rb = floor($sisa / 20000);
    $sisa = $sisa % 20000;
    echo "Rp. 20.000: " . $pecahan_20rb . " lembar<br>";

    // Rp. 5.000
    $pecahan_5rb = floor($sisa / 5000);
    $sisa = $sisa % 5000;
    echo "Rp. 5.000: " . $pecahan_5rb . " lembar<br>";

    // Rp. 100
    $pecahan_100 = floor($sisa / 100);
    $sisa = $sisa % 100;
    echo "Rp. 100: " . $pecahan_100 . " keping<br>";

    // Rp. 50
    $pecahan_50 = floor($sisa / 50);
    $sisa = $sisa % 50;
    echo "Rp. 50: " . $pecahan_50 . " keping<br>";

    if ($sisa > 0) {
        echo "<p><b>Sisa (tidak terhitung): Rp. " . $sisa . "</b></p>";
    }

} else {
    echo "Akses ditolak. Silakan isi form terlebih dahulu.";
}
?>