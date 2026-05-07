<?php

require_once 'config/Database.php';
require_once 'class/Produk.php';

$db = new Database();

$produk = new Produk($db->conn);

$produk->dashboard();

echo "<br><br>";

$produk->tampilProduk();

?>