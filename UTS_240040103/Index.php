<?php

require_once 'Config/Database.php';
require_once 'Classes/Produk.php';

$db = new Database();
$produk = new Produk($db->conn);

if(isset($_POST['tambah'])) {

    $produk->tambahProduk(
        $_POST['nama'],
        $_POST['jenis'],
        $_POST['stok'],
        $_POST['harga']
    );
}

if(isset($_POST['kurangi'])) {

    $produk->transaksi(
        $_POST['id_produk'],
        $_POST['jumlah']
    );
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistem Inventaris</title>
</head>
<body>

<h2>Tambah Produk</h2>

<form method="POST">

    Nama Produk :
    <input type="text" name="nama" required>
    <br><br>

    Jenis Produk :
    <select name="jenis">
        <option value="Laptop">Laptop</option>
        <option value="Smartphone">Smartphone</option>
    </select>
    <br><br>

    Stok :
    <input type="number" name="stok" required>
    <br><br>

    Harga :
    <input type="number" name="harga" required>
    <br><br>

    <button type="submit" name="tambah">
        Tambah Produk
    </button>

</form>

<hr>

<h2>Kurangi Stok Produk</h2>

<form method="POST">

    ID Produk :
    <input type="number" name="id_produk" required>
    <br><br>

    Jumlah :
    <input type="number" name="jumlah" required>
    <br><br>

    <button type="submit" name="kurangi">
        Kurangi Stok
    </button>

</form>

<hr>

<?php

$produk->dashboard();

echo "<hr>";

$produk->tampilProduk();

?>

</body>
</html>