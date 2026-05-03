<?php
session_start();
include '../koneksi.php';

// proteksi admin
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];

    // upload gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    // pindahkan file
    move_uploaded_file($tmp, "../img/" . $gambar);

    // simpan ke database
    mysqli_query($conn, "INSERT INTO produk 
    (nama_produk, deskripsi, harga, gambar) 
    VALUES ('$nama','$deskripsi','$harga','$gambar')");

    // redirect
    header("Location: index.php");
}
?>