<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>metstore</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<style>
    html {
        scroll-behavior: smooth;
    }

    body {
        padding-top: 80px;
    }
</style>

<body>
    <!-- NAVBAR -->
    <div class="fixed top-0 left-0 right-0 z-20 bg-white shadow-md">
        <div class="flex items-center justify-between px-[3%] py-4">
            <!-- LOGO -->
            <div class="logo w-auto">
                <a href="#Home" class="text-2xl font-bold text-[#49A7A1] tracking-wide"> METSTORE </a>
            </div>
            <!-- MENU -->
            <div class="hidden md:flex items-center gap-6">
                <a href="#Kategori" class="font-bold hover:text-[#49A7A1] transition duration-200">Kategori</a>
                <a href="#TentangKami" class="font-bold hover:text-[#49A7A1] transition duration-200">Tentang Kami</a>
                <a href="#tes" class="font-bold hover:text-[#49A7A1] transition duration-200">Testimoni</a>
            </div>
            <!-- LOGIN -->
            <div class="flex items-center gap-3">
<<<<<<< HEAD
                <a href="admin/register.php" class="bg-[#49A7A1] text-white px-6 py-2 rounded-full hover:bg-[#3b8f8a] transition">
                    Daftar
                </a>
                <a href="admin/login.php"
=======
                <a href="#" class="bg-[#49A7A1] text-white px-6 py-2 rounded-full hover:bg-[#3b8f8a] transition">
                    Daftar
                </a>
                <a href="#"
>>>>>>> c2b21082946279740ebf1e03dacbd50afeed8892
                    class="border border-[#49A7A1] text-[#49A7A1] px-6 py-2 rounded-full hover:bg-[#49A7A1] hover:text-white transition">
                    Login
                </a>
                <!-- KERANJANG -->
                <a href="#" class="relative flex items-center ml-2">
<<<<<<< HEAD
                    <img src="img/cart.png" class="w-[22px]" />
=======
                    <img src="/img/cart.png" class="w-[22px]" />
>>>>>>> c2b21082946279740ebf1e03dacbd50afeed8892
                </a>
            </div>
        </div>
    </div>
    <!-- HOME -->
    <div id="Home" class="pt-[100px] bg-[#f9fafb]">
        <div class="max-w-7xl mx-auto px-[3%] py-16 flex flex-col md:flex-row items-center justify-between gap-10">
            <!-- TEXT -->
            <div class="flex-1">
                <h1 class="text-4xl md:text-5xl font-bold leading-tight text-gray-800">
                    Temukan Furniture <br>
                    Terbaik untuk <span class="text-[#49A7A1]">Rumah & Kantor</span>
                </h1>
                <p class="mt-4 text-gray-500 text-lg">
                    METSTORE menyediakan berbagai pilihan furniture modern, minimalis, dan berkualitas tinggi.
                </p>
            </div>
            <!-- IMAGE -->
            <div class="flex-1">
                <img src="img/HOME.jpg" class="rounded-2xl shadow-lg">
            </div>
        </div>
    </div>
    <!-- KATEGORI -->
    <div id="Kategori" class="max-w-7xl mx-auto px-4 py-12">
        <!-- JUDUL -->
        <div class="flex justify-between mb-6">
            <h2 class="text-xl font-bold">Kategori</h2>
            <a href="prodak.php" class="text-[#49A7A1] text-lg font-medium hover:text-[#3b8f8a] transition">Lihat
                Semua -> </a>
        </div>
        <!-- GRID -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 text-center">
            <div class=" p-3 border rounded hover:shadow hover:scale-105 transition duration-200">
                <img src="img/KURSI KANTOR.jpg" class="mx-auto h-38">
                <p class="mt-2 text-sm font-medium">Kursi</p>
            </div>
            <div class=" p-3 border rounded hover:shadow hover:scale-105 transition duration-200">
                <img src="img/MEJA KANTOR.jpg" class="mx-auto h-38">
                <p class="mt-2 text-sm font-medium">Meja</p>
            </div>
            <div class=" p-3 border rounded hover:shadow hover:scale-105 transition duration-200">
                <img src="img/SOFA.jpg" class="mx-auto h-38">
                <p class="mt-2 text-sm font-medium">Sofa</p>
            </div>
            <div class=" p-3 border rounded hover:shadow hover:scale-105 transition duration-200">
                <img src="img/lemari.jpg" class="mx-auto h-38">
                <p class="mt-2 text-sm font-medium">Lemari</p>
            </div>
            <div class=" p-3 border rounded hover:shadow hover:scale-105 transition duration-200">
                <img src="img/MEJA LIPATT.jpg" class="mx-auto h-38">
                <p class="mt-2 text-sm font-medium">Meja Lipat</p>
            </div>
        </div>
    </div>
    <!-- about -->
    <div id="TentangKami" class="max-w-7xl mx-auto px-4 py-12">
        <div class="grid md:grid-cols-2 gap-8 items-center">
            <img src="img/about.png" class="w-full h-[300px] object-cover rounded-xl">
            <div>
                <h2 class="text-2xl font-bold mb-3">Tentang Kami</h2>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Gudang Furniture adalah toko yang menyediakan berbagai kebutuhan furniture berkualitas
                    seperti kursi, meja, sofa, dan lemari dengan desain modern dan harga terjangkau.
                </p>
                <p class="text-gray-600 text-sm mt-3 leading-relaxed">
                    Kami berkomitmen memberikan produk terbaik serta pelayanan yang cepat dan terpercaya
                    untuk memenuhi kebutuhan rumah maupun kantor Anda.
                </p>
                <a href="#" class="inline-block mt-4 text-[#49A7A1] font-semibold">
                    Lihat Selengkapnya →
                </a>
            </div>

        </div>

    </div>
    <!-- percaya -->
    <div class="max-w-7xl mx-auto px-4 py-12 text-center">
        <!-- JUDUL -->
        <h2 class="text-xl font-bold mt-8">Client Kami</h2>
        <p class="text-gray-500 text-sm mb-6 mt-2">
            Telah dipercaya berbagai perusahaan
        </p>
        <!-- LOGO -->
        <div class="grid grid-cols-3 md:grid-cols-6 gap-6 items-center">
            <img src="https://gudangfurniture.com/images/partnershiplogo/desktop/2025/AHM-1.png"
                class="h-12 mx-auto grayscale hover:grayscale-0 transition">
            <img src="https://gudangfurniture.com/images/partnershiplogo/desktop/2025/RSABDIWALUYO-1.png"
                class="h-12 mx-auto grayscale hover:grayscale-0 transition">
            <img src="https://gudangfurniture.com/images/partnershiplogo/desktop/2025/BPDLH-1.png"
                class="h-12 mx-auto grayscale hover:grayscale-0 transition">
            <img src="https://gudangfurniture.com/images/partnershiplogo/desktop/2025/KOMDIGI-1.png"
                class="h-12 mx-auto grayscale hover:grayscale-0 transition">
            <img src="https://gudangfurniture.com/images/partnershiplogo/desktop/2025/KOMINFO-1.png"
                class="h-12 mx-auto grayscale hover:grayscale-0 transition">
            <img src="https://gudangfurniture.com/images/partnershiplogo/desktop/2025/KAI-1.png"
                class="h-12 mx-auto grayscale hover:grayscale-0 transition">
        </div>
    </div>
    <!-- TESTIMONI -->
    <div id="tes" class="max-w-7xl mx-auto px-4 py-12">

        <!-- JUDUL -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold">Portofolio</h2>
                <p class="text-gray-500 text-sm">
                    Hasil proyek yang telah kami kerjakan
                </p>
            </div>

            <a href="#" class="text-[#49A7A1] text-lg font-medium hover:text-[#3b8f8a] transition">
                Lihat Semua →
            </a>
        </div>

        <!-- CONTENT -->
        <div class="grid md:grid-cols-4 gap-6">

            <!-- ITEM -->
            <div class="bg-white rounded-xl shadow overflow-hidden">
                <img src="https://gudangfurniture.com/storage/portfolio/prt-main-135-Artboard%2035.png"
                    class="w-full h-40 object-cover">
                <div class="p-3">
                    <p class="text-sm font-semibold">PT Transportasi Gas Indonesia</p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <img src="https://gudangfurniture.com/storage/portfolio/prt-main-116-IMG_0731.jpg"
                    class="w-full h-40 object-cover">
                <div class="p-3">
                    <p class="text-sm font-semibold">PT Transportasi Gas Indonesia</p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <img src="https://gudangfurniture.com/storage/portfolio/prt-main-119-IMG_4544.jpg"
                    class="w-full h-40 object-cover">
                <div class="p-3">
                    <p class="text-sm font-semibold">Badan Pengelola Dana Lingkungan Hidup (BPDLH)</p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <img src="https://gudangfurniture.com/storage/portfolio/prt-main-115-DSC_0538.jpg"
                    class="w-full h-40 object-cover">
                <div class="p-3">
                    <p class="text-sm font-semibold">Public Area Kanwil DJP Jakarta Pusat</p>
                </div>
            </div>

        </div>

    </div>
    <!-- FOOTER -->
    <footer class="bg-gray-900 text-white py-10">
        <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-3 gap-8">
            <!-- MENU -->
            <div>
                <h3 class="font-bold mb-3">Menu</h3>
                <ul class="space-y-1 text-sm text-gray-300">
                    <li><a href="#" class="hover:text-white">Home</a></li>
                    <li><a href="#" class="hover:text-white">Tentang Kami</a></li>
                    <li><a href="#" class="hover:text-white">Produk</a></li>
                    <li><a href="#" class="hover:text-white">Portofolio</a></li>
                </ul>
            </div>
            <!-- KATEGORI -->
            <div>
                <h3 class="font-bold mb-3">Kategori</h3>
                <ul class="space-y-1 text-sm text-gray-300">
                    <li>Kursi Kantor</li>
                    <li>Meja Kantor</li>
                    <li>Sofa</li>
                    <li>Lemari</li>
                </ul>
            </div>
            <!-- INFO -->
            <div>
                <h3 class="font-bold mb-3">Kontak</h3>
                <p class="text-sm text-gray-300">
                    Senin - Jumat: 08.00 - 17.00 <br>
                    Sabtu: 08.00 - 14.00
                </p>
                <!-- SOSMED -->
                <div class="flex gap-3 mt-4">
                    <img src="https://gudangfurniture.com/img/2025/icon/LOGO SOSMED-08.png" class="w-6">
                    <img src="https://gudangfurniture.com/img/2025/icon/LOGO SOSMED-09.png" class="w-6">
                    <img src="https://gudangfurniture.com/img/2025/icon/LOGO SOSMED-10.png" class="w-6">
                    <img src="https://gudangfurniture.com/img/2025/icon/LOGO SOSMED-14.png" class="w-6">
                </div>
            </div>

        </div>
        <!-- COPYRIGHT -->
        <div class="text-center text-gray-400 text-xs mt-8">
            © 2026 Gudang Furniture
        </div>
    </footer>
</body>

</html>