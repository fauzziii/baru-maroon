<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    move_uploaded_file($tmp, "../img/" . $gambar);

    mysqli_query($conn, "INSERT INTO produk 
    (nama_produk, deskripsi, harga, gambar) 
    VALUES ('$nama', '$deskripsi', '$harga', '$gambar')");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<!-- NAVBAR -->
<div class="bg-white shadow px-6 py-4 flex justify-between">
    <h1 class="font-bold text-xl text-[#49A7A1]">Tambah Produk</h1>
    <a href="index.php" class="text-sm text-gray-600 hover:text-[#49A7A1]">
        ← Kembali
    </a>
</div>

<!-- FORM -->
<div class="flex justify-center items-center mt-10">
    <form method="POST" enctype="multipart/form-data"
        class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">

        <h2 class="text-xl font-bold mb-6 text-center">Form Tambah Produk</h2>

        <!-- NAMA -->
        <input type="text" name="nama" placeholder="Nama Produk"
            class="w-full mb-4 p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#49A7A1]" required>

        <!-- DESKRIPSI -->
        <textarea name="deskripsi" placeholder="Deskripsi"
            class="w-full mb-4 p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#49A7A1]" required></textarea>

        <!-- HARGA -->
        <input type="number" name="harga" placeholder="Harga"
            class="w-full mb-4 p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#49A7A1]" required>

        <!-- GAMBAR -->
        <input type="file" name="gambar"
            class="w-full mb-4 p-2 border rounded-lg bg-gray-50" required>

        <!-- BUTTON -->
        <button name="submit"
            class="w-full bg-[#49A7A1] text-white py-3 rounded-lg hover:bg-[#3b8f8a] transition">
            Simpan Produk
        </button>

    </form>
</div>

</body>
</html>