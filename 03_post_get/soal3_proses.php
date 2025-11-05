<?php
if (isset($_GET['submit'])) {
    
    $nama = $_GET['nama'];
    $tempat_lahir = $_GET['tempat_lahir'];
    $tgl = $_GET['tgl'];
    $bln = $_GET['bln'];
    $thn = $_GET['thn'];
    $alamat = $_GET['alamat'];
    $jk = isset($_GET['jk']) ? $_GET['jk'] : '[Tidak diisi]'; 
    $asal_sekolah = $_GET['asal_sekolah'];
    $nilai_uan = $_GET['nilai_uan'];
    
    $tanggal_lahir = "$tgl-$bln-$thn";

    echo "Terimakasih $nama sudah mengisi form pendaftaran.<br><br>";
    echo "<b>Data yang Anda Isikan:</b><br>";
    echo "Nama Lengkap : $nama <br>";
    echo "Tempat Lahir : $tempat_lahir <br>";
    echo "Tanggal Lahir : $tanggal_lahir <br>";
    echo "Alamat Rumah : $alamat <br>";
    echo "Jenis Kelamin : $jk <br>";
    echo "Asal Sekolah : $asal_sekolah <br>";
    echo "Nilai UAN : $nilai_uan <br>";

} else {
    echo "Akses ditolak. Silakan isi form terlebih dahulu.";
}
?>