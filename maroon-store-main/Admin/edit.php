<?php
include '../koneksi.php';

// CEK ID ADA ATAU NGGAK
if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan!";
    exit;
}

$id = $_GET['id'];

// AMBIL DATA
$data = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id");
$d = mysqli_fetch_assoc($data);

// CEK DATA ADA ATAU NGGAK
if (!$d) {
    echo "Data tidak ditemukan!";
    exit;
}

// UPDATE
if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $gambar = $_POST['gambar'];

    mysqli_query($conn, "UPDATE produk SET
        nama_produk='$nama',
        deskripsi='$deskripsi',
        harga='$harga',
        gambar='$gambar'
        WHERE id=$id");

    header("Location: indexx.php");
}
?>