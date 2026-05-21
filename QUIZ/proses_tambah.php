<?php
$conn = mysqli_connect("localhost", "root", "", "db_toko");

// ambil data dari form
$nama_barang = $_POST['nama_barang'];
$kategori = $_POST['kategori']; // (tidak disimpan karena tidak ada di tabel)
$stok = $_POST['stok'];
$harga = $_POST['harga_satuan'];
$tanggal = $_POST['tanggal_masuk'];

// simpan ke database
mysqli_query($conn, "INSERT INTO barang 
(nama_barang, stok, harga_satuan, tanggal_masuk) 
VALUES 
('$nama_barang', '$stok', '$harga', '$tanggal')");

// redirect balik ke index
header("Location: index.php");
exit;
?>