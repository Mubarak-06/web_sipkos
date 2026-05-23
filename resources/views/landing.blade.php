<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPKOS - Temukan Kos Impianmu</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800">

    <!-- Navbar -->
    <nav class="bg-white border-b border-slate-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            
            <h1 class="text-2xl font-black text-blue-600 tracking-wider">
                SIPKOS
            </h1>

            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}"
                   class="px-5 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:text-blue-600 transition">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-xl text-sm font-semibold transition shadow-lg shadow-blue-100">
                    Register
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-6 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            <!-- Text -->
            <div>
                <span class="bg-blue-100 text-blue-600 text-sm font-semibold px-4 py-2 rounded-full">
                    Sistem Informasi Pencarian Kos
                </span>

                <h1 class="text-5xl font-black leading-tight mt-6 mb-6">
                    Temukan Kos Nyaman
                    <span class="text-blue-600">Dengan Mudah</span>
                </h1>

                <p class="text-slate-500 text-lg leading-relaxed mb-8">
                    SIPKOS membantu kamu mencari kos terbaik dengan lokasi strategis,
                    fasilitas lengkap, dan harga yang sesuai kebutuhanmu.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('register') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-2xl font-semibold transition shadow-xl shadow-blue-100">
                        Mulai Sekarang
                    </a>

                    <a href="{{ route('login') }}"
                       class="border border-slate-200 hover:border-blue-600 hover:text-blue-600 px-8 py-4 rounded-2xl font-semibold transition">
                        Saya Sudah Punya Akun
                    </a>
                </div>
            </div>

            <!-- Illustration -->
            <div class="relative">
                <div class="bg-gradient-to-tr from-blue-500 to-indigo-500 rounded-[2rem] p-10 shadow-2xl">
                    
                    <div class="bg-white rounded-3xl p-6 shadow-lg mb-4">
                        <h3 class="font-bold text-lg mb-2">
                            Kos Al-Barokah
                        </h3>

                        <p class="text-sm text-slate-500 mb-4">
                            Dekat kampus, WiFi cepat, kamar nyaman.
                        </p>

                        <div class="flex items-center justify-between">
                            <span class="font-bold text-blue-600">
                                Rp 750.000 / bulan
                            </span>

                            <span class="bg-emerald-100 text-emerald-600 text-xs px-3 py-1 rounded-full font-semibold">
                                Tersedia
                            </span>
                        </div>
                    </div>

                    <div class="bg-white rounded-3xl p-6 shadow-lg ml-10">
                        <h3 class="font-bold text-lg mb-2">
                            Kos Putri Melati
                        </h3>

                        <p class="text-sm text-slate-500 mb-4">
                            Aman, bersih, fasilitas lengkap.
                        </p>

                        <div class="flex items-center justify-between">
                            <span class="font-bold text-blue-600">
                                Rp 900.000 / bulan
                            </span>

                            <span class="bg-blue-100 text-blue-600 text-xs px-3 py-1 rounded-full font-semibold">
                                Favorit
                            </span>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <!-- Features -->
    <section class="max-w-7xl mx-auto px-6 pb-20">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-black mb-3">
                Kenapa Memilih SIPKOS?
            </h2>

            <p class="text-slate-500">
                Platform pencarian kos modern untuk mahasiswa dan pekerja.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
                <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mb-5">
                    🔍
                </div>

                <h3 class="font-bold text-lg mb-2">
                    Pencarian Mudah
                </h3>

                <p class="text-slate-500 text-sm leading-relaxed">
                    Cari kos berdasarkan lokasi, harga, dan fasilitas dengan cepat.
                </p>
            </div>

            <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
                <div class="w-14 h-14 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center mb-5">
                    🏠
                </div>

                <h3 class="font-bold text-lg mb-2">
                    Banyak Pilihan
                </h3>

                <p class="text-slate-500 text-sm leading-relaxed">
                    Tersedia berbagai pilihan kos putra, putri, dan campur.
                </p>
            </div>

            <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
                <div class="w-14 h-14 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center mb-5">
                    ⭐
                </div>

                <h3 class="font-bold text-lg mb-2">
                    Informasi Lengkap
                </h3>

                <p class="text-slate-500 text-sm leading-relaxed">
                    Lihat detail fasilitas, harga, dan rekomendasi kos terbaik.
                </p>
            </div>

        </div>
    </section>

</body>
</html>