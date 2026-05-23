@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto mb-10">
    <div class="flex gap-2 p-2 bg-white rounded-2xl shadow-md border border-slate-100">

        <button
            class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 rounded-xl transition flex items-center gap-1">

            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z">
                </path>
            </svg>

            Filter
        </button>

        <input type="text"
            class="w-full px-4 bg-transparent focus:outline-none text-sm"
            placeholder="Cari Lokasi Kos...">

        <button
            class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-6 py-2.5 rounded-xl transition shadow-md shadow-blue-100">
            Cari
        </button>

    </div>
</div>

<h2 class="text-xl font-bold text-slate-800 text-center mb-8 tracking-wide">
    Temukan Kos Impian Anda
</h2>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    @for ($i = 1; $i <= 3; $i++)

        <div
            class="bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-xl transition duration-300 flex flex-col">

            <!-- Gambar -->
            <div class="relative">

                <img
                    src="https://images.pexels.com/photos/1643383/pexels-photo-1643383.jpeg"
                    alt="Kos"
                    class="h-52 w-full object-cover">

                <span
                    class="absolute top-3 left-3 bg-blue-600 text-white text-xs px-3 py-1 rounded-full font-semibold shadow">
                    Putra
                </span>

            </div>

            <!-- Content -->
            <div class="p-5 flex-grow flex flex-col">

                <div class="mb-3">

                    <h3 class="font-bold text-lg text-slate-800 mb-1">
                        Nama Kos Al-Barokah {{ $i }}
                    </h3>

                    <p class="text-sm text-slate-500">
                        Kos nyaman dekat kampus dengan fasilitas lengkap dan lingkungan aman.
                    </p>

                </div>

                <!-- Harga -->
                <div class="mb-4">

                    <span class="text-blue-600 font-extrabold text-lg">
                        Rp 750.000
                    </span>

                    <span class="text-sm text-slate-400">
                        / bulan
                    </span>

                </div>

                <!-- Fasilitas -->
                <div class="flex flex-wrap gap-2 mb-5">

                    <span class="bg-slate-100 text-slate-600 text-xs px-3 py-1 rounded-full">
                        WiFi
                    </span>

                    <span class="bg-slate-100 text-slate-600 text-xs px-3 py-1 rounded-full">
                        Parkir
                    </span>

                    <span class="bg-slate-100 text-slate-600 text-xs px-3 py-1 rounded-full">
                        K. Dalam
                    </span>

                </div>

                <!-- Button -->
                <a href="{{ route('detail') }}"
                    class="mt-auto block text-center bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white font-semibold py-3 rounded-xl transition duration-300 text-sm">

                    Lihat Detail Kos

                </a>

            </div>
        </div>

    @endfor

</div>

@endsection