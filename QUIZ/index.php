<?php
// koneksi database
$conn = mysqli_connect("localhost", "root", "", "db_toko");

// ambil data barang
$data = mysqli_query($conn, "SELECT * FROM barang");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Inventaris</title>
</head>
<body>

<h2>Form Input Barang</h2>

<form method="POST" action="proses_tambah.php">
    Nama Barang: <input type="text" name="nama_barang" required><br><br>

    Kategori:
    <select name="kategori">
        <option value="Elektronik">Elektronik</option>
        <option value="Pakaian">Pakaian</option>
        <option value="Makanan">Makanan</option>
    </select><br><br>

    Stok: <input type="number" name="stok" required><br><br>

    Harga Satuan: <input type="number" name="harga_satuan" required><br><br>

    Tanggal Masuk: <input type="date" name="tanggal_masuk" required><br><br>

    <button type="submit">Simpan</button>
</form>

<hr>

<h2>Data Barang</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nama Barang</th>
        <th>Stok</th>
        <th>Harga</th>
        <th>Tanggal Masuk</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?= $row['id_barang']; ?></td>
        <td><?= $row['nama_barang']; ?></td>
        <td><?= $row['stok']; ?></td>
        <td><?= $row['harga_satuan']; ?></td>
        <td><?= $row['tanggal_masuk']; ?></td>
    </tr>
    <?php } ?>

</table>

</body>
</html>