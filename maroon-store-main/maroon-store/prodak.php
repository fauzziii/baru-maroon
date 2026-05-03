<?php 
include 'koneksi.php'; 
$data = mysqli_query($conn, "SELECT * FROM produk");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Produk - Maroon Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <!-- NAVBAR -->
    <div class="fixed top-0 left-0 right-0 z-20 bg-white shadow-md">
        <div class="flex items-center justify-between px-[3%] py-4">
            <div>
                <a href="index.php" class="text-2xl font-bold text-[#49A7A1]">METSTORE</a>
            </div>

            <div class="hidden md:flex gap-6">
                <a href="index.php#Kategori" class="font-bold hover:text-[#49A7A1]">Kategori</a>
                <a href="index.php#TentangKami" class="font-bold hover:text-[#49A7A1]">Tentang Kami</a>
                <a href="index.php#tes" class="font-bold hover:text-[#49A7A1]">Testimoni</a>
            </div>

            <div class="flex gap-3">
                <a href="#" class="bg-[#49A7A1] text-white px-4 py-2 rounded-full">Daftar</a>
                <a href="#" class="border border-[#49A7A1] px-4 py-2 rounded-full text-[#49A7A1]">Login</a>
            </div>
        </div>
    </div>

    <!-- TITLE -->
    <h2 class="text-2xl font-bold text-center mt-24">Semua Produk</h2>

    <!-- PRODUK DINAMIS -->
    <div class="max-w-7xl mx-auto grid grid-cols-2 md:grid-cols-3 gap-6 p-6">

        <?php while($d = mysqli_fetch_assoc($data)) { ?>
            <div class="bg-white p-4 rounded-xl shadow hover:shadow-lg transition">
                <img src="img/<?= $d['gambar']; ?>" class="w-full h-44 object-cover rounded-lg">
                
                <h3 class="mt-2 font-semibold">
                    <?= $d['nama_produk']; ?>
                </h3>

                <p class="text-sm text-gray-500">
                    <?= $d['deskripsi']; ?>
                </p>

                <p class="text-[#49A7A1] font-bold mt-2">
                    Rp <?= number_format($d['harga'], 0, ',', '.'); ?>
                </p>
            </div>
        <?php } ?>

    </div>

    <!-- FOOTER -->
    <footer class="bg-gray-900 text-white py-10">
        <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-3 gap-8">

            <div>
                <h3 class="font-bold mb-3">Menu</h3>
                <ul class="space-y-1 text-sm text-gray-300">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php#TentangKami">Tentang Kami</a></li>
                    <li><a href="produk.php">Produk</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-bold mb-3">Kategori</h3>
                <ul class="text-sm text-gray-300">
                    <li>Kursi</li>
                    <li>Meja</li>
                    <li>Sofa</li>
                    <li>Lemari</li>
                </ul>
            </div>

            <div>
                <h3 class="font-bold mb-3">Kontak</h3>
                <p class="text-sm text-gray-300">
                    Senin - Jumat: 08.00 - 17.00
                </p>
            </div>

        </div>

        <div class="text-center text-gray-400 text-xs mt-8">
            © 2026 METSTORE
        </div>
    </footer>

</body>
</html>