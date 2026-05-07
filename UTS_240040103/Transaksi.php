<?php

require_once 'Config/Database.php';
require_once 'Classes/Produk.php';

$db = new Database();

$produk = new Produk($db->conn);

// transaksi pembelian
$produk->transaksi(1, 2);

?>