@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 mb-8">
        <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-2">
            <span class="w-8 h-8 bg-blue-600 text-white rounded-lg flex items-center justify-center text-sm">+</span>
            Tambah Kos Baru
        </h2>
        
        <form action="#" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase mb-1 ml-1">Nama Kos</label>
                    <input type="text" name="nama" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none bg-slate-50 transition" placeholder="Contoh: Kos Al-Barokah 1">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase mb-1 ml-1">Lokasi</label>
                    <input type="text" name="lokasi" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none bg-slate-50 transition" placeholder="Contoh: Banjarmasin Utara">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase mb-1 ml-1">Deskripsi Singkat</label>
                <textarea name="deskripsi" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none bg-slate-50 transition" placeholder="Ceritakan fasilitas singkat kos..."></textarea>
            </div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3 rounded-xl transition shadow-lg shadow-blue-100 transform active:scale-95">
                Simpan Data
            </button>
        </form>
    </div>

    <div class="flex items-center justify-between mb-4 ml-2">
        <h3 class="text-lg font-bold text-slate-800">Daftar Kos Aktif</h3>
        <span class="text-xs font-semibold text-slate-400">Total: 4 Kos</span>
    </div>

    <div class="space-y-3">
        @php $sampleKos = ['Kos Al-Barokah 1', 'Kos Berkah Mandiri', 'Kos Indah Lestari', 'Kos Putri Melati']; @endphp
        
        @foreach($sampleKos as $namaKos)
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between group hover:border-blue-200 transition duration-300">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                </div>
                <div>
                    <span class="font-bold text-slate-700 block">{{ $namaKos }}</span>
                    <span class="text-xs text-slate-400">Terakhir diupdate: 2 jam yang lalu</span>
                </div>
            </div>
            <div class="flex gap-2">
                <button class="bg-blue-50 text-blue-600 font-bold px-5 py-2 rounded-lg hover:bg-blue-600 hover:text-white transition text-sm">
                    Edit
                </button>
                <button class="bg-rose-50 text-rose-500 font-bold px-5 py-2 rounded-lg hover:bg-rose-500 hover:text-white transition text-sm">
                    Hapus
                </button>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection