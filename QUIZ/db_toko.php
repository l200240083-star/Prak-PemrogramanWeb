CREATE DATABASE db_toko;

USE db_toko;

CREATE TABLE barang (
    id_barang INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(100),
    stok INT,
    harga_satuan DECIMAL(10,2),
    tanggal_masuk DATE
);