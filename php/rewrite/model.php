<?php
require "koneksi.php";

function hitungData($koneksi, $tabel)
{
    $hasil = $koneksi->query("SELECT COUNT(*) AS total FROM $tabel");
    $data = $hasil->fetch_assoc();
    return (int) $data["total"];
}

function ambilStokRendah($koneksi)
{
    $produk = [];
    $hasil = $koneksi->query("SELECT nama_barang, stok_awal, batas_stok FROM `2products` WHERE stok_awal < batas_stok ORDER BY stok_awal ASC");
    while ($data = $hasil->fetch_assoc()) {
        $produk[] = $data;
    }
    return $produk;
}

function tambahKategori($koneksi, $kode_kategori, $nama_kategori, $kategori_induk, $deskripsi, $status)
{
    $stmt = $koneksi->prepare("INSERT INTO `1categories` (kode_kategori, nama_kategori, kategori_induk, deskripsi, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $kode_kategori, $nama_kategori, $kategori_induk, $deskripsi, $status);
    $hasil = $stmt->execute();
    $stmt->close();
    return $hasil;
}
