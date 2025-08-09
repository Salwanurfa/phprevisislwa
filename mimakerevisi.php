<?php
// Simulasi data barang
$barangList = [
    ["kode" => "BRG001", "nama" => "Sabun", "jenis" => "Kebutuhan Rumah Tangga", "harga" => 5000, "jumlah" => 10],
    ["kode" => "BRG002", "nama" => "Shampoo", "jenis" => "Kebutuhan Rumah Tangga", "harga" => 15000, "jumlah" => 0],
    ["kode" => "BRG003", "nama" => "Minyak Goreng", "jenis" => "Bahan Pokok", "harga" => 20000, "jumlah" => 12]
];

// Cek apakah form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kode = $_POST["kode"];
    $nama = $_POST["nama"];
    $jenis = $_POST["jenis"];
    $harga = $_POST["harga"];
    $jumlah = $_POST["jumlah"];

    // Tambahkan data baru
    $barangBaru = ["kode" => $kode, "nama" => $nama, "jenis" => $jenis, "harga" => $harga, "jumlah" => $jumlah];
    $barangList[] = $barangBaru;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mini Market</title>
</head>
<body>
    <h2>Mimake Mart SMKN 1 Subang</h2>
    <form method="POST">
        Kode Barang: <input type="text" name="kode" required><br><br>
        Nama Barang: <input type="text" name="nama" required><br><br>
        Jenis Produk:
        <select name="jenis" required>
            <option value="">-- Pilih Jenis --</option>
            <option value="Bahan Pokok">Bahan Pokok</option>
            <option value="Minuman">Minuman</option>
            <option value="Makanan Ringan">Makanan Ringan</option>
            <option value="Kebutuhan Rumah Tangga">Kebutuhan Rumah Tangga</option>
            <option value="Lainnya">Lainnya</option>
        </select><br><br>
        Harga: <input type="number" name="harga" required><br><br>
        Jumlah: <input type="number" name="jumlah" required><br><br>
        <input type="submit" value="Tambah Barang">
    </form>

    <h3>Daftar Barang</h3>
    <table border="1" cellpadding="5">
        <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>Jenis</th>
            <th>Harga</th>
            <th>Jumlah</th>
        </tr>
        <?php foreach ($barangList as $barang): ?>
        <tr>
            <td><?= htmlspecialchars($barang["kode"]); ?></td>
            <td><?= htmlspecialchars($barang["nama"]); ?></td>
            <td><?= htmlspecialchars($barang["jenis"]); ?></td>
            <td><?= number_format($barang["harga"], 0, ',', '.'); ?></td>
            <td><?= $barang["jumlah"]; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h3>Barang Kosong (jumlah = 0)</h3>
    <ul>
        <?php foreach ($barangList as $barang): ?>
            <?php if ($barang["jumlah"] == 0): ?>
                <li><?= htmlspecialchars($barang["kode"]); ?> - <?= htmlspecialchars($barang["nama"]); ?> (<?= $barang["jenis"]; ?>)</li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ul>

    <h3>Barang Yang Stoknya ada (Jumlah = 12)</h3>
    <ul>
        <?php foreach ($barangList as $barang): ?>
            <?php if ($barang["jumlah"] == 12): ?>
                <li><?= htmlspecialchars($barang["kode"]); ?> - <?= htmlspecialchars($barang["nama"]); ?> (<?= $barang["jenis"]; ?>)</li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ul>
</body>
</html>