<!DOCTYPE html>
<html>
<head>
    <title>Create By Alifiya</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 800px;
        }

        table, th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }

        h2 {
            margin-top: 40px;
        }
    </style>
</head>
<body>

    <h2>Form Peminjaman Buku Perpustakaan</h2>

    <form method="POST" action="">
        <label for="nama">Nama Peminjam:</label><br>
        <input type="text" id="nama" name="nama" required><br><br>

        <label for="kelas">Kelas:</label><br>
        <select name="kelas" id="kelas" required>
            <option value="">-- Pilih Kelas --</option>
            <option value="X">X</option>
            <option value="XI">XI</option>
            <option value="XII">XII</option>
        </select><br><br>

        <label for="jurusan">Jurusan:</label><br>
        <select name="jurusan" id="jurusan" required>
            <option value="">-- Pilih Jurusan --</option>
            <option value="TKJ">TKJ</option>
            <option value="RPL">RPL</option>
            <option value="AKL">AKL</option>
            <option value="MPLB">MPLB</option>
            <option value="PS">PS</option>
            <option value="TM">TM</option>
            <option value="TO">TO</option>
            <option value="DKV">DKV</option>
            <option value="TL">TL</option>
            <option value="KL">KL</option>
        </select><br><br>

        <label for="judul">Judul Buku:</label><br>
        <select name="judul" id="judul" required>
            <option value="">-- Pilih Judul Buku --</option>
            <option value="Dunia Anna">Dunia Anna</option>
            <option value="Laskar Pelangi">Laskar Pelangi</option>
            <option value="Dear J">Dear J</option>
            <option value="Dilan 1990">Dilan 1990</option>
            <option value="Bumi">Bumi</option>
            <option value="Ayat-Ayat Cinta">Ayat-Ayat Cinta</option>
        </select><br><br>

        <label for="tanggal_pinjam">Tanggal Pinjam:</label><br>
        <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" required><br><br>

        <label for="tanggal_kembali">Tanggal Kembali:</label><br>
        <input type="date" id="tanggal_kembali" name="tanggal_kembali" required><br><br>

        <input type="submit" value="Simpan">
    </form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];
    $judul = $_POST['judul'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'];

    echo "<h2>Data Peminjaman Buku</h2>";
    echo "<table>";
    echo "<tr>
            <th>No</th>
            <th>Nama Peminjam</th>
            <th>Kelas</th>
            <th>Jurusan</th>
            <th>Judul Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
          </tr>";
    echo "<tr>
            <td>1</td>
            <td>" . htmlspecialchars($nama) . "</td>
            <td>" . htmlspecialchars($kelas) . "</td>
            <td>" . htmlspecialchars($jurusan) . "</td>
            <td>" . htmlspecialchars($judul) . "</td>
            <td>" . htmlspecialchars($tanggal_pinjam) . "</td>
            <td>" . htmlspecialchars($tanggal_kembali) . "</td>
          </tr>";
    echo "</table>";

    echo "<br><a href=''>← Kembali ke Form</a>";
}
?>

</body>
</html>