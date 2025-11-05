<!DOCTYPE html>
<html>
<head>
    <title>Soal 3 - Form Pendaftaran Mahasiswa</title>
</head>
<body>
    <h2>Form Pendaftaran Mahasiswa Baru</h2>
    
    <form method="get" action="soal3_proses.php">
        <table border="0" cellpadding="5">
            <tr>
                <td>Nama Lengkap:</td>
                <td><input type="text" name="nama" size="30"></td>
            </tr>
            <tr>
                <td>Tempat Lahir:</td>
                <td><input type="text" name="tempat_lahir" size="30"></td>
            </tr>
            <tr>
                <td>Tanggal Lahir:</td>
                <td>
                    <select name="tgl">
                        <option value="">Tanggal</option>
                        <?php
                        for ($i = 1; $i <= 31; $i++) {
                            echo "<option value='$i'>$i</option>";
                        }
                        ?>
                    </select>
                    <select name="bln">
                        <option value="">Bulan</option>
                        <?php
                        for ($i = 1; $i <= 12; $i++) {
                            echo "<option value='$i'>$i</option>";
                        }
                        ?>
                    </select>
                    <select name="thn">
                        <option value="">Tahun</option>
                        <?php
                        for ($i = 1980; $i <= 2005; $i++) {
                            echo "<option value='$i'>$i</option>";
                        }
                        ?>
                    </select>
                </td> 
            </tr>
            <tr>
                <td valign="top">Alamat Rumah:</td>
                <td><textarea name="alamat" rows="4" cols="30"></textarea></td> 
            </tr>
            <tr>
                <td>Jenis Kelamin:</td>
                <td>
                    <input type="radio" name="jk" value="Pria"> Pria
                    <input type="radio" name="jk" value="Wanita"> Wanita
                </td> 
            </tr>
            <tr>
                <td>Asal Sekolah:</td>
                <td><input type="text" name="asal_sekolah" size="30"></td> 
            </tr>
            <tr>
                <td>Nilai UAN:</td>
                <td><input type="text" name="nilai_uan" size="10"></td> 
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type="submit" name="submit" value="Submit"> 
                    <input type="reset" name="reset" value="Reset"> 
                </td>
            </tr>
        </table>
    </form>
</body>
</html>