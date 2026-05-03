<<<<<<< HEAD
<?php
session_start();
include '../koneksi.php';

// proteksi admin
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// ambil data produk
$data = mysqli_query($conn, "SELECT * FROM produk");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<!-- NAVBAR -->
<div class="bg-white shadow px-6 py-4 flex justify-between items-center">
    <h1 class="text-xl font-bold text-[#49A7A1]">ADMIN PANEL</h1>

    <div class="flex items-center gap-4">
        <span class="text-sm">Halo, <?= $_SESSION['username']; ?></span>
        <a href="../logout.php" class="bg-red-500 text-white px-4 py-2 rounded">Logout</a>
    </div>
</div>

<!-- CONTENT -->
<div class="p-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold">Data Produk</h2>
        <a href="tambah.php" class="bg-green-500 text-white px-4 py-2 rounded">
            + Tambah Produk
        </a>
    </div>

    <!-- TABLE -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3">No</th>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>

            <?php $no = 1; while($d = mysqli_fetch_assoc($data)) { ?>
                <tr class="border-t">
                    <td class="p-3"><?= $no++; ?></td>

                    <td>
                        <img src="../img/<?= $d['gambar']; ?>" class="w-16 h-16 object-cover">
                    </td>

                    <td><?= $d['nama_produk']; ?></td>

                    <td class="text-green-600 font-semibold">
                        Rp <?= number_format($d['harga'],0,',','.'); ?>
                    </td>

                    <td class="flex gap-2 p-2">
                        <a href="edit.php?id=<?= $d['id']; ?>" 
                           class="bg-yellow-400 px-3 py-1 rounded text-white">
                           Edit
                        </a>

                        <a href="hapus.php?id=<?= $d['id']; ?>" 
                           class="bg-red-500 px-3 py-1 rounded text-white"
                           onclick="return confirm('Yakin hapus?')">
                           Hapus
                        </a>
                    </td>
                </tr>
            <?php } ?>

            </tbody>
        </table>
    </div>

</div>

</body>
</html>
=======
<?php 
include '../koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM produk");
?>

<h2>Data Produk</h2>
<a href="tambah.php">+ Tambah Produk</a>
<br><br>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Harga</th>
    <th>Aksi</th>
</tr>

<?php $no=1; while($d = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $d['nama_produk']; ?></td>
    <td><?= $d['harga']; ?></td>
    <td>
        <a href="edit.php?id=<?= $d['id']; ?>">Edit</a> |
        <a href="hapus.php?id=<?= $d['id']; ?>" onclick="return confirm('Hapus?')">Hapus</a>
    </td>
</tr>
<?php } ?>

</table>
>>>>>>> c2b21082946279740ebf1e03dacbd50afeed8892
