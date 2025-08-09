<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);


if (!isset($_SESSION['saldo'])) {
    $_SESSION['saldo'] = 1000000;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $no_rekening = $_POST['no_rekening'];
    $nama_pemilik = $_POST['nama_pemilik'];
    $kelompok_nasabah = $_POST['kelompok_nasabah'];
    $tanggal = $_POST['tanggal'];
    $jenis_transaksi = $_POST['jenis_transaksi'];
    $jumlah = $_POST['jumlah'];

    
    if (!is_numeric($jumlah) || $jumlah <= 0) {
        $pesan = "<p style='color:red;'>Jumlah harus berupa angka positif.</p>";
    } else {
        if ($jenis_transaksi == "Setoran") {
            $_SESSION['saldo'] += $jumlah;
            $pesan = "<p style='color:green;'>Setoran berhasil. Saldo sekarang: " . number_format($_SESSION['saldo'], 0, ',', '.') . "</p>";
        } elseif ($jenis_transaksi == "Penarikan") {
            if ($_SESSION['saldo'] >= $jumlah) {
                $_SESSION['saldo'] -= $jumlah;
                $pesan = "<p style='color:green;'>Penarikan berhasil. Saldo sekarang: " . number_format($_SESSION['saldo'], 0, ',', '.') . "</p>";
            } else {
                $pesan = "<p style='color:red;'>Saldo tidak mencukupi.</p>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bank Mini SMKN 1 Subang</title>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 8px;
        }
    </style>
</head>
<body>
    <h2>Bank Mini SMKN 1 Subang</h2>

    <form method="post" action="">
        <label>No Rekening/Nasabah:</label><br>
        <input type="text" name="no_rekening" required><br>

        <label>Nama Pemilik Rekening:</label><br>
        <input type="text" name="nama_pemilik" required><br>

        <label>Kelompok Nasabah:</label><br>
        <select name="kelompok_nasabah" required>
            <option value="">--Pilih--</option>
            <option value="Guru">Guru</option>
            <option value="Siswa">Siswa</option>
            <option value="Umum">Umum</option>
        </select><br><br>

        <label>Tanggal:</label><br>
        <input type="date" name="tanggal" required><br><br>

        <label>Jenis Transaksi:</label><br>
        <select name="jenis_transaksi" required>
            <option value="">Pilih</option>
            <option value="Setoran">Setoran</option>
            <option value="Penarikan">Penarikan</option>
        </select><br><br>

        <label>Jumlah Uang:</label><br>
        <input type="number" name="jumlah" required><br><br>

        <input type="submit" value="Proses">
    </form>

    <?php
    
    echo "<p>Saldo Anda saat ini: <strong>" . number_format($_SESSION['saldo'], 0, ',', '.') . "</strong></p>";


    echo $pesan;

    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo "<h2>Data Transaksi Nasabah</h2>";
        echo "<table>
                <tr>
                    <th>No Rekening</th>
                    <th>Nama Pemilik</th>
                    <th>Kelompok Nasabah</th>
                    <th>Tanggal</th>
                    <th>Jenis Transaksi</th>
                    <th>Saldo</th>
                </tr>
                <tr>
                    <td>" . htmlspecialchars($no_rekening) . "</td>
                    <td>" . htmlspecialchars($nama_pemilik) . "</td>
                    <td>" . htmlspecialchars($kelompok_nasabah) . "</td>
                    <td>" . htmlspecialchars($tanggal) . "</td>
                    <td>" . htmlspecialchars($jenis_transaksi) . "</td>
                    <td>" . number_format($_SESSION['saldo'], 0, ',', '.') . "</td>
                </tr>
              </table>";
    }
    ?>
</body>
</html>