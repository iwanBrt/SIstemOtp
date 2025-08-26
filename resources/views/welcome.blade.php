<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>thrifStar - Jual Beli Barang Bekas Berkualitas</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        'brand-cream': '#FDF8F0',
                        'brand-teal': '#4A908A',
                        'brand-dark': '#333333',
                        'brand-light-gray': '#F1F1F1',
                        'brand-accent': '#E8A87C',
                    }
                }
            }
        }
    </script>
    <!-- Feather Icons for simple icons -->
    <script src="https://unpkg.com/feather-icons"></script>
</head>
<body class="font-sans antialiased bg-brand-cream text-brand-dark">

    <div class="relative min-h-screen">
        <!-- Header/Navigation -->
        <header class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-sm shadow-sm">
            <div class="container mx-auto px-6 py-4">
                <div class="flex items-center justify-between">
                    <!-- Logo -->
                    <a href="/" class="text-2xl font-bold text-brand-teal">
                        thrifStar<span class="text-brand-accent">.</span>
                    </a>

                    <!-- Desktop Navigation -->
                    <nav class="hidden md:flex items-center space-x-8">
                        <a href="#features" class="text-gray-600 hover:text-brand-teal transition">Fitur</a>
                        <a href="#new-items" class="text-gray-600 hover:text-brand-teal transition">Barang Terbaru</a>
                        <a href="#how-it-works" class="text-gray-600 hover:text-brand-teal transition">Cara Kerja</a>
                    </nav>

                    <!-- Auth Buttons -->
                    <div class="flex items-center space-x-4">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="px-5 py-2 text-sm font-medium text-brand-dark bg-gray-200 rounded-full hover:bg-gray-300 transition">
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="hidden sm:block text-gray-600 hover:text-brand-teal transition">
                                    Masuk
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-5 py-2 text-sm font-medium text-white bg-brand-teal rounded-full shadow-md hover:bg-opacity-90 transition">
                                        Daftar
                                    </a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main>
            <!-- Hero Section -->
            <section class="pt-32 pb-20 bg-white">
                <div class="container mx-auto px-6">
                    <div class="flex flex-col md:flex-row items-center justify-between gap-12">
                        <!-- Hero Text -->
                        <div class="w-full md:w-1/2 text-center md:text-left">
                            <h1 class="text-4xl md:text-5xl font-bold leading-tight text-brand-dark">
                                Temukan <span class="text-brand-teal">Harta Karun</span>, Beri Kehidupan Kedua.
                            </h1>
                            <p class="mt-6 text-lg text-gray-600">
                                thrifStar adalah tempat terbaik untuk menemukan barang bekas berkualitas dan menjual barang yang sudah tidak terpakai. Mudah, aman, dan ramah lingkungan.
                            </p>
                            <div class="mt-8 flex justify-center md:justify-start space-x-4">
                                <a href="#new-items" class="px-8 py-3 font-semibold text-white bg-brand-teal rounded-full shadow-lg hover:bg-opacity-90 transition transform hover:scale-105">
                                    Mulai Belanja
                                </a>
                                <a href="#" class="px-8 py-3 font-semibold text-brand-dark bg-gray-200 rounded-full hover:bg-gray-300 transition">
                                    Jual Barang
                                </a>
                            </div>
                        </div>
                        <!-- Hero Image -->
                        <div class="w-full md:w-1/2">
                            <img src="https://placehold.co/600x400/FDF8F0/4A908A?text=Gaya+Unik+Kamu" alt="Ilustrasi barang-barang bekas yang stylish" class="rounded-2xl shadow-2xl">
                        </div>
                    </div>
                </div>
            </section>

            <!-- Features Section -->
            <section id="features" class="py-20">
                <div class="container mx-auto px-6 text-center">
                    <h2 class="text-3xl font-bold mb-3">Kenapa thrifStar?</h2>
                    <p class="text-gray-600 mb-12 max-w-2xl mx-auto">Kami membuat proses jual beli barang bekas menjadi pengalaman yang menyenangkan dan menguntungkan untuk semua.</p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <!-- Feature 1 -->
                        <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-2">
                            <div class="bg-brand-teal/10 inline-block p-4 rounded-full mb-4">
                                <i data-feather="search" class="text-brand-teal"></i>
                            </div>
                            <h3 class="text-xl font-semibold mb-2">Pencarian Cerdas</h3>
                            <p class="text-gray-500">Temukan barang impianmu dengan filter pencarian yang canggih dan mudah digunakan.</p>
                        </div>
                        <!-- Feature 2 -->
                        <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-2">
                             <div class="bg-brand-accent/10 inline-block p-4 rounded-full mb-4">
                                <i data-feather="shield" class="text-brand-accent"></i>
                            </div>
                            <h3 class="text-xl font-semibold mb-2">Transaksi Aman</h3>
                            <p class="text-gray-500">Sistem pembayaran kami yang aman menjamin setiap transaksi berjalan lancar dan tanpa khawatir.</p>
                        </div>
                        <!-- Feature 3 -->
                        <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-2">
                             <div class="bg-brand-teal/10 inline-block p-4 rounded-full mb-4">
                                <i data-feather="camera" class="text-brand-teal"></i>
                            </div>
                            <h3 class="text-xl font-semibold mb-2">Upload Mudah</h3>
                            <p class="text-gray-500">Jual barangmu hanya dalam beberapa menit. Ambil foto, tulis deskripsi, dan publikasikan.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- New Items Section -->
            <section id="new-items" class="py-20 bg-white">
                <div class="container mx-auto px-6">
                    <h2 class="text-3xl font-bold text-center mb-12">Baru Ditambahkan</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                        <!-- Product Card Example -->
                        <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300 group">
                            <img src="https://placehold.co/400x300/E8A87C/FFFFFF?text=Kamera+Vintage" alt="Produk 1" class="w-full h-48 object-cover">
                            <div class="p-4">
                                <h3 class="font-semibold text-lg group-hover:text-brand-teal transition">Kamera Analog Vintage</h3>
                                <p class="text-gray-500 text-sm">Kondisi 9/10, berfungsi normal.</p>
                                <p class="font-bold text-brand-dark mt-2">Rp 750.000</p>
                            </div>
                        </div>
                        <!-- Product Card Example -->
                        <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300 group">
                            <img src="https://placehold.co/400x300/4A908A/FFFFFF?text=Jaket+Denim" alt="Produk 2" class="w-full h-48 object-cover">
                            <div class="p-4">
                                <h3 class="font-semibold text-lg group-hover:text-brand-teal transition">Jaket Denim Klasik</h3>
                                <p class="text-gray-500 text-sm">Ukuran L, warna tidak pudar.</p>
                                <p class="font-bold text-brand-dark mt-2">Rp 250.000</p>
                            </div>
                        </div>
                        <!-- Product Card Example -->
                        <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300 group">
                            <img src="https://placehold.co/400x300/F1F1F1/333333?text=Sepatu+Kulit" alt="Produk 3" class="w-full h-48 object-cover">
                            <div class="p-4">
                                <h3 class="font-semibold text-lg group-hover:text-brand-teal transition">Sepatu Kulit Pria</h3>
                                <p class="text-gray-500 text-sm">Ukuran 42, jarang dipakai.</p>
                                <p class="font-bold text-brand-dark mt-2">Rp 400.000</p>
                            </div>
                        </div>
                        <!-- Product Card Example -->
                        <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300 group">
                            <img src="https://placehold.co/400x300/333333/FFFFFF?text=Tas+Ransel" alt="Produk 4" class="w-full h-48 object-cover">
                            <div class="p-4">
                                <h3 class="font-semibold text-lg group-hover:text-brand-teal transition">Tas Ransel Gunung</h3>
                                <p class="text-gray-500 text-sm">Kapasitas 60L, kuat dan awet.</p>
                                <p class="font-bold text-brand-dark mt-2">Rp 550.000</p>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-12">
                        <a href="#" class="px-8 py-3 font-semibold text-brand-dark bg-gray-200 rounded-full hover:bg-gray-300 transition">
                            Lihat Semua
                        </a>
                    </div>
                </div>
            </section>
            
            <!-- How It Works Section -->
            <section id="how-it-works" class="py-20">
                <div class="container mx-auto px-6">
                    <h2 class="text-3xl font-bold text-center mb-12">Hanya 3 Langkah Mudah</h2>
                    <div class="flex flex-col md:flex-row justify-center items-center gap-8 md:gap-16">
                        <!-- Step 1 -->
                        <div class="text-center max-w-xs">
                            <div class="relative">
                                <div class="bg-white w-24 h-24 rounded-full mx-auto flex items-center justify-center shadow-lg">
                                    <span class="text-4xl font-bold text-brand-accent">1</span>
                                </div>
                            </div>
                            <h3 class="text-xl font-semibold mt-6 mb-2">Buat Akun</h3>
                            <p class="text-gray-500">Daftar gratis dan lengkapi profilmu untuk mulai.</p>
                        </div>
                        <!-- Step 2 -->
                        <div class="text-center max-w-xs">
                            <div class="relative">
                                <div class="bg-white w-24 h-24 rounded-full mx-auto flex items-center justify-center shadow-lg">
                                    <span class="text-4xl font-bold text-brand-accent">2</span>
                                </div>
                            </div>
                            <h3 class="text-xl font-semibold mt-6 mb-2">Cari atau Jual</h3>
                            <p class="text-gray-500">Jelajahi ribuan barang unik atau posting barangmu sendiri.</p>
                        </div>
                        <!-- Step 3 -->
                        <div class="text-center max-w-xs">
                            <div class="relative">
                                <div class="bg-white w-24 h-24 rounded-full mx-auto flex items-center justify-center shadow-lg">
                                    <span class="text-4xl font-bold text-brand-accent">3</span>
                                </div>
                            </div>
                            <h3 class="text-xl font-semibold mt-6 mb-2">Transaksi & Kirim</h3>
                            <p class="text-gray-500">Lakukan pembayaran aman dan kirim barang ke pemilik barunya.</p>
                        </div>
                    </div>
                </div>
            </section>

        </main>

        <!-- Footer -->
        <footer class="bg-brand-dark text-white">
            <div class="container mx-auto px-6 py-10">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div>
                        <h3 class="text-xl font-bold">thrifStar.</h3>
                        <p class="mt-4 text-gray-400 text-sm">Platform jual beli barang bekas favoritmu.</p>
                    </div>
                    <div>
                        <h4 class="font-semibold">Jelajahi</h4>
                        <ul class="mt-4 space-y-2 text-sm">
                            <li><a href="#" class="text-gray-400 hover:text-white transition">Kategori</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition">Tentang Kami</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition">Blog</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold">Dukungan</h4>
                        <ul class="mt-4 space-y-2 text-sm">
                            <li><a href="#" class="text-gray-400 hover:text-white transition">Pusat Bantuan</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition">Hubungi Kami</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition">Kebijakan Privasi</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold">Ikuti Kami</h4>
                        <div class="flex mt-4 space-x-4">
                            <a href="#" class="text-gray-400 hover:text-white transition"><i data-feather="instagram"></i></a>
                            <a href="#" class="text-gray-400 hover:text-white transition"><i data-feather="facebook"></i></a>
                            <a href="#" class="text-gray-400 hover:text-white transition"><i data-feather="twitter"></i></a>
                        </div>
                    </div>
                </div>
                <div class="border-t border-gray-700 mt-8 pt-6 text-center text-sm text-gray-500">
                    &copy; {{ date('Y') }} thrifStar. All rights reserved.
                </div>
            </div>
        </footer>

    </div>

    <script>
        // Script to activate Feather Icons
        feather.replace();
    </script>

</body>
</html>
