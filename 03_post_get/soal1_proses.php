<?php
// Cek apakah tombol submit sudah ditekan
if (isset($_POST['submit'])) {
    
    // Ambil data dari form dan ubah ke tipe data angka
    $saldo_awal = (float)$_POST['saldo_awal'];
    $bunga_rate = (float)$_POST['bunga'];
    $lama_bulan = (int)$_POST['bulan'];

    // Hitung Bunga (berdasarkan saldo awal, sesuai soal)
    $bunga_per_bulan_rp = $saldo_awal * ($bunga_rate / 100);
    
    // Hitung Total Bunga
    $total_bunga = $bunga_per_bulan_rp * $lama_bulan;

    // Hitung Saldo Akhir
    $saldo_akhir = $saldo_awal + $total_bunga;

    // Tampilkan hasil
    echo "<h2>Hasil Perhitungan Saldo</h2>";
    echo "<p>Saldo Awal: Rp. " . number_format($saldo_awal, 2, ',', '.') . "</p>";
    echo "<p>Bunga per Bulan: " . $bunga_rate . "%</p>";
    echo "<p>Lama Menabung: " . $lama_bulan . " bulan</p>";
    echo "<hr>";
    echo "<h3>Saldo Akhir setelah $lama_bulan bulan adalah: Rp. " . number_format($saldo_akhir, 2, ',', '.') . "</h3>";

    // --- INI ADALAH TAMBAHAN TOMBOL 'RESET' (KEMBALI KE FORM) ---
    echo "<br>";
    echo "<a href='soal1.html'>Hitung Lagi (Reset Form)</a>";
    // -----------------------------------------------------------

} else {
    echo "Akses ditolak. Silakan isi form terlebih dahulu.";
    // Tambahan link kembali jika akses ditolak
    echo "<br><br><a href='soal1.html'>Kembali ke Form</a>";
}
?>