@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <h2 class="text-2xl font-bold text-slate-800 mb-1">Riwayat Booking Kamu</h2>
    <p class="text-sm text-slate-500 mb-6">Berikut adalah status pemesanan kamar kos kamu saat ini.</p>

    <div class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-50 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 00-2 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                </div>
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-500 bg-amber-50 px-2 py-0.5 rounded">Pending Payment</span>
                    <h3 class="font-bold text-slate-800 mt-1">Nama Kos Al-Barokah 1</h3>
                    <p class="text-xs text-slate-400">Menunggu konfirmasi pembayaran</p>
                </div>
            </div>
            <div class="text-right">
                <span class="text-sm font-bold text-slate-800 block">Rp 750.000</span>
            </div>
        </div>
    </div>
</div>
@endsection