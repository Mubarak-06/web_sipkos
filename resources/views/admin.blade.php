@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto">

    <!-- Header -->
    <div class="flex items-center justify-between mb-6">

        <div>
            <h1 class="text-3xl font-black text-slate-800">
                Dashboard Admin
            </h1>

            <p class="text-slate-500 text-sm mt-1">
                Kelola data kos menggunakan DataTables.
            </p>
        </div>

        <button
            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-semibold transition shadow-lg shadow-blue-100">
            + Tambah Kos
        </button>

    </div>

    <!-- Card -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 overflow-x-auto">

        <!-- Table -->
        <table id="tableKos" class="display w-full">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Gambar</th>
                    <th>Nama Kos</th>
                    <th>Lokasi</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td>1</td>

                    <td>
                        <img
                            src="https://images.pexels.com/photos/1643383/pexels-photo-1643383.jpeg"
                            class="w-20 h-16 object-cover rounded-lg">
                    </td>

                    <td>Kos Al-Barokah</td>
                    <td>Banjarmasin Utara</td>
                    <td>Rp 750.000</td>

                    <td>
                        <span
                            class="bg-emerald-100 text-emerald-600 px-3 py-1 rounded-full text-xs font-semibold">
                            Tersedia
                        </span>
                    </td>

                    <td>
                        <div class="flex gap-2">

                            <button
                                class="bg-blue-50 text-blue-600 px-4 py-2 rounded-lg text-sm font-semibold">
                                Edit
                            </button>

                            <button
                                class="bg-rose-50 text-rose-500 px-4 py-2 rounded-lg text-sm font-semibold">
                                Hapus
                            </button>

                        </div>
                    </td>
                </tr>

                <tr>
                    <td>2</td>

                    <td>
                        <img
                            src="https://images.pexels.com/photos/271624/pexels-photo-271624.jpeg"
                            class="w-20 h-16 object-cover rounded-lg">
                    </td>

                    <td>Kos Putri Melati</td>
                    <td>Banjarmasin Tengah</td>
                    <td>Rp 900.000</td>

                    <td>
                        <span
                            class="bg-emerald-100 text-emerald-600 px-3 py-1 rounded-full text-xs font-semibold">
                            Tersedia
                        </span>
                    </td>

                    <td>
                        <div class="flex gap-2">

                            <button
                                class="bg-blue-50 text-blue-600 px-4 py-2 rounded-lg text-sm font-semibold">
                                Edit
                            </button>

                            <button
                                class="bg-rose-50 text-rose-500 px-4 py-2 rounded-lg text-sm font-semibold">
                                Hapus
                            </button>

                        </div>
                    </td>
                </tr>

                <tr>
                    <td>3</td>

                    <td>
                        <img
                            src="https://images.pexels.com/photos/1457842/pexels-photo-1457842.jpeg"
                            class="w-20 h-16 object-cover rounded-lg">
                    </td>

                    <td>Kos Berkah Mandiri</td>
                    <td>Banjarmasin Selatan</td>
                    <td>Rp 650.000</td>

                    <td>
                        <span
                            class="bg-amber-100 text-amber-600 px-3 py-1 rounded-full text-xs font-semibold">
                            Penuh
                        </span>
                    </td>

                    <td>
                        <div class="flex gap-2">

                            <button
                                class="bg-blue-50 text-blue-600 px-4 py-2 rounded-lg text-sm font-semibold">
                                Edit
                            </button>

                            <button
                                class="bg-rose-50 text-rose-500 px-4 py-2 rounded-lg text-sm font-semibold">
                                Hapus
                            </button>

                        </div>
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</div>

@endsection

@push('scripts')

<script>

$(document).ready(function () {

    $('#tableKos').DataTable({

        searching: true,
        ordering: true,
        paging: true,
        info: true,

        pageLength: 5,

        language: {

            search: "Cari Data:",

            lengthMenu: "Tampilkan _MENU_ data",

            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",

            zeroRecords: "Data tidak ditemukan",

            paginate: {
                previous: "Sebelumnya",
                next: "Berikutnya"
            }
        }
    });

});

</script>

@endpush