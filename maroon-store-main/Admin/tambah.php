<?php
include '../koneksi.php';

if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $gambar = $_POST['gambar'];

    mysqli_query($conn, "INSERT INTO produk (nama_produk, deskripsi, harga, gambar) 
    VALUES ('$nama', '$deskripsi', '$harga', '$gambar')");

    header("Location: indexx.php");
}
?>

<h2>Tambah Produk</h2>

<form method="POST">
    Nama: <input type="text" name="nama"><br><br>
    Deskripsi: <input type="text" name="deskripsi"><br><br>
    Harga: <input type="number" name="harga"><br><br>
    Gambar (nama file): <input type="text" name="gambar"><br><br>

    <button name="submit">Simpan</button>
</form>