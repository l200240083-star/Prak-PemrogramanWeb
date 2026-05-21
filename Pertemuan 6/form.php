<?php
$conn = mysqli_connect("localhost", "root", "", "databaseku");

$result = mysqli_query($conn, "SELECT * FROM barang");
?>

<h2>Data Barang</h2>

<table border="1" cellpadding="5">
    <tr>
        <th>Kode Barang</th>
        <th>Nama Barang</th>
        <th>Kode Gudang</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $row['kode_barang']; ?></td>
        <td><?= $row['nama_barang']; ?></td>
        <td><?= $row['kode_gudang']; ?></td>
    </tr>
    <?php } ?>
</table>