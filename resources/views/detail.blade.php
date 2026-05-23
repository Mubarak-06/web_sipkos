@extends('layouts.app')

@section('content')
    <a href="{{ route('home') }}"
        class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-blue-600 mb-6 transition">
        
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M10 19l-7-7m0 0l7-7m-7 7h18">
            </path>
        </svg>

        Kembali
    </a>

    <!-- Gallery -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-8">

        <!-- Gambar Utama -->
        <div class="lg:col-span-2">
            <img 
                src="https://images.pexels.com/photos/1643383/pexels-photo-1643383.jpeg"
                alt="Kos Utama"
                class="rounded-2xl h-80 w-full object-cover shadow-sm"
            >
        </div>

        <!-- Gambar Samping -->
        <div class="grid grid-rows-2 gap-4">

            <img 
                src="https://images.pexels.com/photos/271624/pexels-photo-271624.jpeg"
                alt="Kamar Kos"
                class="rounded-2xl h-[152px] w-full object-cover shadow-sm"
            >

            <img 
                src="https://images.pexels.com/photos/1457842/pexels-photo-1457842.jpeg"
                alt="Fasilitas Kos"
                class="rounded-2xl h-[152px] w-full object-cover shadow-sm"
            >

        </div>
    </div>

    <!-- Detail Kos -->
    <div
        class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-800 mb-1">
                Nama Kos Al-Barokah 1
            </h1>

            <p class="text-sm text-slate-500 max-w-xl">
                Deskripsi kos lengkap dengan kamar mandi dalam, kasur, lemari,
                WiFi cepat, parkiran luas, dan lingkungan nyaman dekat kampus.
            </p>
        </div>

        <div class="flex items-center gap-6 w-full md:w-auto justify-between md:justify-end">

            <div class="text-right">
                <span class="text-xs text-slate-400 block uppercase font-bold tracking-wider">
                    Harga Kos
                </span>

                <span class="text-xl font-extrabold text-slate-800">
                    Rp 750.000
                    <span class="text-sm font-normal text-slate-500">
                        / bln
                    </span>
                </span>
            </div>

            <a href="{{ route('booking.kos') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-xl transition shadow-lg shadow-blue-100 text-sm">
                Bookings
            </a>

        </div>
    </div>

    <!-- Fasilitas -->
    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm mb-10">

        <h3 class="text-lg font-bold text-slate-800 mb-4">
            Fasilitas Kos
        </h3>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

            <div class="bg-slate-50 p-4 rounded-xl text-center">
                <div class="text-2xl mb-2">📶</div>
                <span class="text-sm font-medium text-slate-700">
                    WiFi
                </span>
            </div>

            <div class="bg-slate-50 p-4 rounded-xl text-center">
                <div class="text-2xl mb-2">🛏️</div>
                <span class="text-sm font-medium text-slate-700">
                    Kasur
                </span>
            </div>

            <div class="bg-slate-50 p-4 rounded-xl text-center">
                <div class="text-2xl mb-2">🚿</div>
                <span class="text-sm font-medium text-slate-700">
                    K. Mandi Dalam
                </span>
            </div>

            <div class="bg-slate-50 p-4 rounded-xl text-center">
                <div class="text-2xl mb-2">🅿️</div>
                <span class="text-sm font-medium text-slate-700">
                    Parkir
                </span>
            </div>

        </div>
    </div>

    <!-- Rekomendasi -->
    <h3 class="text-lg font-bold text-slate-800 mb-4">
        Rekomendasi Kos Sekitar Lainnya
    </h3>

    <div class="space-y-4">

        @for ($i = 1; $i <= 2; $i++)

            <div
                class="bg-white p-4 rounded-xl border border-slate-100 shadow-sm flex items-center justify-between gap-4">

                <div class="flex items-center gap-4">

                    <img 
                        src="https://images.pexels.com/photos/271618/pexels-photo-271618.jpeg"
                        alt="Kos Rekomendasi"
                        class="w-20 h-20 rounded-lg object-cover flex-shrink-0"
                    >

                    <div>
                        <h4 class="font-bold text-slate-800">
                            Nama Kos Rekomendasi {{ $i }}
                        </h4>

                        <p class="text-xs text-slate-500 mb-1">
                            Deskripsi singkat alternatif hunian sekitar.
                        </p>

                        <span class="text-sm font-bold text-blue-600">
                            Rp 800.000 / bln
                        </span>
                    </div>
                </div>

                <a href="{{ route('detail') }}"
                    class="bg-slate-50 hover:bg-blue-600 text-blue-600 hover:text-white text-xs font-bold px-4 py-2.5 rounded-lg transition">

                    Lihat Kos

                </a>
            </div>

        @endfor

    </div>
@endsection