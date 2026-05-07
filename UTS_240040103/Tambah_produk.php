<?php
require_once 'Config/Database.php';
require_once 'Classes/Produk.php';

$db = new Database();
$produk = new Produk($db->conn);

$produk->tambahProduk(
    "Asus ROG",
    "Laptop",
    10,
    15000000
);
$produk->tambahProduk(
    "iphone 15",
    "Smartphone",
    3,
    20000000
);

?>