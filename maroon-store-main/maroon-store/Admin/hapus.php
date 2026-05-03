<?php
include '../koneksi.php';

// CEK ID ADA ATAU NGGAK
if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan!";
    exit;
}

// AMANKAN ID
$id = (int) $_GET['id'];

// HAPUS DATA
mysqli_query($conn, "DELETE FROM produk WHERE id=$id");

// KEMBALI KE HALAMAN ADMIN
header("Location: indexx.php");
?>