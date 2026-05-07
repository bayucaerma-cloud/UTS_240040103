<?php

class Produk {

    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function tambahProduk($nama, $jenis, $stok, $harga) {

        if($stok < 0) {
            echo "Stok tidak boleh negatif";
            return;
        }

        $sql = "INSERT INTO produk
                (nama_produk, jenis_produk, stok, harga)
                VALUES
                ('$nama','$jenis','$stok','$harga')";

        $this->conn->query($sql);

        echo "Produk berhasil ditambahkan <br>";
    }

    public function tampilProduk() {

    $sql = "SELECT * FROM produk LIMIT 1";
    $result = $this->conn->query($sql);

    echo "<h2>Data Produk</h2>";

    while($row = $result->fetch_assoc()) {

        echo "ID : " . $row['id_produk'] . "<br>";
        echo "Nama : " . $row['nama_produk'] . "<br>";
        echo "Jenis : " . $row['jenis_produk'] . "<br>";
        echo "Stok : " . $row['stok'] . "<br>";
        echo "Harga : Rp " . number_format($row['harga']) . "<br>";

        if($row['stok'] < 5) {
            echo "<b style='color:red'>Stok Menipis!</b><br>";
        }

        echo "<hr>";
    }
}
    public function transaksi($id_produk, $jumlah) {

        $cek = $this->conn->query(
            "SELECT stok FROM produk
             WHERE id_produk='$id_produk'"
        );

        $data = $cek->fetch_assoc();

        if(!$data) {
            echo "Produk tidak ditemukan";
            return;
        }

        $stokSekarang = $data['stok'];

        if($jumlah > $stokSekarang) {
            echo "Stok tidak mencukupi";
            return;
        }

        $stokBaru = $stokSekarang - $jumlah;

        $this->conn->query(
            "UPDATE produk
             SET stok='$stokBaru'
             WHERE id_produk='$id_produk'"
        );

        $this->conn->query(
            "INSERT INTO transaksi(id_produk, jumlah_beli)
             VALUES('$id_produk','$jumlah')"
        );

        echo "Transaksi berhasil <br>";
    }

    public function dashboard() {

        $sql = "SELECT COUNT(*) as total_produk,
                       SUM(stok) as total_stok
                FROM produk";

        $result = $this->conn->query($sql);

        $data = $result->fetch_assoc();

        echo "<h2>Dashboard</h2>";

        echo "Total Produk : " . $data['total_produk'] . "<br>";
        echo "Total Stok : " . $data['total_stok'] . "<br>";
    }
}

?>