@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto mb-10">
    <div class="flex gap-2 p-2 bg-white rounded-2xl shadow-md border border-slate-100">
        <button class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 rounded-xl transition flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
            Filter
        </button>
        <input type="text" class="w-full px-4 bg-transparent focus:outline-none text-sm" placeholder="Cari Lokasi Kos...">
        <button class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-6 py-2.5 rounded-xl transition shadow-md shadow-blue-100">
            Cari
        </button>
    </div>
</div>

<h2 class="text-xl font-bold text-slate-800 text-center mb-8 tracking-wide">Temukan Kos Impian Anda</h2>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @for ($i = 1; $i <= 3; $i++)
    <div class="bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-xl transition duration-300 flex flex-col">
        <div class="bg-slate-200 h-48 w-full flex items-center justify-center text-slate-400 relative">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            <span class="absolute top-3 left-3 bg-blue-600 text-white text-xs px-2.5 py-1 rounded-full font-semibold">Putra</span>
        </div>
        <div class="p-5 flex-grow">
            <h3 class="font-bold text-lg text-slate-800 mb-1">Nama Kos Al-Barokah {{ $i }}</h3>
            <p class="text-sm text-slate-500 mb-4">Deskripsi singkat letak strategis kos dekat kampus.</p>
            
            <a href="{{ route('detail') }}" class="block text-center bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white font-semibold py-2.5 rounded-xl transition duration-300 text-sm">
                Lihat Kos
            </a>
        </div>
    </div>
    @endfor
</div>
@endsection