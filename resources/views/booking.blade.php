@extends('layouts.app')

@section('content')

<a href="{{ route('detail') }}"
    class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-blue-600 mb-6 transition">

    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M10 19l-7-7m0 0l7-7m-7 7h18">
        </path>
    </svg>

    Kembali
</a>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Kiri -->
    <div class="lg:col-span-2">

        <!-- Gallery -->
        <div class="grid grid-cols-3 gap-4 mb-6">

            <!-- Gambar Utama -->
            <div class="col-span-2">
                <img
                    src="https://images.pexels.com/photos/1643383/pexels-photo-1643383.jpeg"
                    class="w-full h-[420px] object-cover rounded-3xl shadow-sm">
            </div>

            <!-- Gambar Samping -->
            <div class="grid grid-rows-2 gap-4">

                <img
                    src="https://images.pexels.com/photos/271624/pexels-photo-271624.jpeg"
                    class="w-full h-[200px] object-cover rounded-2xl">

                <img
                    src="https://images.pexels.com/photos/1457842/pexels-photo-1457842.jpeg"
                    class="w-full h-[200px] object-cover rounded-2xl">

            </div>

        </div>

        <!-- Info -->
        <div class="flex flex-col md:flex-row justify-between gap-6">

            <!-- Nama -->
            <div>
                <h1 class="text-3xl font-black text-slate-800 mb-2">
                    Nama Kos
                </h1>

                <p class="text-slate-500 max-w-xl">
                    Deskripsi kos nyaman dekat kampus dengan fasilitas lengkap,
                    WiFi cepat, kamar mandi dalam, dan area parkir luas.
                </p>
            </div>

            <!-- Harga -->
            <div class="text-right">

                <span class="text-sm text-slate-400 uppercase font-bold">
                    Harga Kos
                </span>

                <h2 class="text-3xl font-black text-slate-800 mt-1">
                    Rp 750.000
                </h2>

                <span class="text-slate-500 text-sm">
                    / bulan
                </span>

            </div>

        </div>

        <!-- Bantuan -->
        <div class="mt-8 bg-white rounded-3xl p-6 border border-slate-100 shadow-sm">

            <h3 class="font-bold text-slate-800 text-lg mb-4">
                Layanan Bantuan Pindahan
            </h3>

            <img
                src="https://images.pexels.com/photos/4246120/pexels-photo-4246120.jpeg"
                class="w-full h-64 object-cover rounded-2xl mb-4">

            <button
                class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-2xl font-semibold transition w-full">

                Tambah Jasa

            </button>

        </div>

    </div>

    <!-- Kanan -->
    <div>

        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sticky top-24">

            <h2 class="text-2xl font-black text-slate-800 mb-6">
                Booking Kos
            </h2>

            <!-- Tanggal -->
            <div class="mb-5">

                <label class="block text-sm font-semibold text-slate-600 mb-2">
                    Pilih Tanggal Check-in
                </label>

                <input
                    type="date"
                    class="w-full border border-slate-200 rounded-2xl px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500">

            </div>

            <!-- Durasi -->
            <div class="mb-6">

                <label class="block text-sm font-semibold text-slate-600 mb-3">
                    Pilih Durasi Sewa
                </label>

                <div class="grid grid-cols-2 gap-3">

                    <button
                        class="border-2 border-blue-500 text-blue-600 font-bold py-3 rounded-2xl">
                        1 Bulan
                    </button>

                    <button
                        class="border border-slate-300 hover:border-blue-500 py-3 rounded-2xl font-semibold transition">
                        3 Bulan
                    </button>

                    <button
                        class="border border-slate-300 hover:border-blue-500 py-3 rounded-2xl font-semibold transition col-span-2">
                        6 Bulan
                    </button>

                    <button
                        class="border border-slate-300 hover:border-blue-500 py-3 rounded-2xl font-semibold transition col-span-2">
                        12 Bulan
                    </button>

                </div>

            </div>

            <!-- Ringkasan -->
            <div class="border border-slate-200 rounded-2xl p-5 mb-6">

                <div class="flex justify-between text-sm mb-3">
                    <span class="text-slate-500">Durasi</span>
                    <span class="font-semibold">1 Bulan</span>
                </div>

                <div class="flex justify-between text-sm mb-3">
                    <span class="text-slate-500">Harga Sewa</span>
                    <span class="font-semibold">Rp 750.000</span>
                </div>

                <div class="flex justify-between text-sm mb-4">
                    <span class="text-slate-500">Biaya Layanan</span>
                    <span class="font-semibold">Rp 50.000</span>
                </div>

                <hr class="mb-4">

                <div class="flex justify-between">
                    <span class="font-bold text-slate-800">
                        Total Pembayaran
                    </span>

                    <span class="font-black text-blue-600 text-lg">
                        Rp 800.000
                    </span>
                </div>

            </div>

            <!-- Tombol -->
            <button
                class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-4 rounded-2xl transition">

                Booking

            </button>

        </div>

    </div>

</div>

@endsection