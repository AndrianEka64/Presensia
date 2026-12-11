@extends('layouts.master')
@section('presensi', 'active')
@section('content')
<div
    class="header-main flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h1
            class="text-2xl md:text-3xl font-bold text-slate-900">
            Presensi Siswa
        </h1>
        <p class="text-slate-500 text-sm mt-2">
            Catat kehadiran dengan cepat, pastikan setiap siswa
            terdata.
        </p>
    </div>
    <button
        class="btn card mobile-stat bg-white rounded-lg px-4 py-3 text-sm font-semibold text-slate-700">
        <i class="bi bi-clock-history mr-2"></i>Riwayat presensi
    </button>
</div>
<section
    class="toolbar-card p-5 bg-white card mobile-stat rounded-xl mt-5 md:mt-6 flex flex-col md:flex-row md:items-end gap-4 md:gap-5">
    <div class="flex-1 grid md:grid-cols-2 gap-4">
        <label class="text-xs font-semibold text-slate-700">Jam pelajaran<input
                class="mt-2 w-full card mobile-stat rounded-lg p-3 text-sm text-slate-500 outline-none focus:ring-2 focus:ring-blue-100"
                value="08.00–12.00" /></label><label class="text-xs font-semibold text-slate-700">Tanggal presensi<input
                type="date"
                class="mt-2 w-full card mobile-stat rounded-lg p-3 text-sm text-slate-500 outline-none focus:ring-2 focus:ring-blue-100"
                value="2026-10-23" /></label>
    </div>
    <div class="desktop-controls flex gap-3">
        <button
            id="markAll"
            class="btn card mobile-stat rounded-lg px-4 py-3 text-sm font-semibold text-slate-700 whitespace-nowrap">
            <i class="bi bi-check2-all mr-2"></i>Tandai semua
            hadir</button><button
            class="bg-blue-600 hover:bg-blue-700 text-white rounded-lg px-4 py-3 text-sm font-semibold whitespace-nowrap">
            <i class="bi bi-plus-lg mr-2"></i>Tambah siswa
        </button>
    </div>
</section>
<section
    class="bg-white card mobile-stat rounded-xl mt-6 md:mt-6 p-4 md:p-6">
    <div
        class="flex flex-col md:flex-row md:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 flex-wrap">
                <h2
                    class="font-semibold text-lg text-slate-800">
                    Daftar siswa Kelas 2
                </h2>
                <span
                    class="text-xs bg-amber-50 text-amber-700 px-2 py-1 rounded-md">● Draf perubahan</span>
            </div>
            <p class="text-xs text-slate-500 mt-2">
                Jumat, 23 Oktober 2026 • 32 dari 32 siswa sudah
                diisi
            </p>
        </div>
        <input
            id="searchStudent"
            placeholder="⌕  Cari nama atau NIS siswa..."
            class="w-full md:w-64 card mobile-stat rounded-lg px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-100" />
    </div>
    <div class="flex gap-4 text-xs mt-5 mb-5">
        <span><b
                class="text-green-600 text-base mr-1"
                id="countHadir">28</b>Hadir</span><span><b
                class="text-amber-700 text-base mr-1"
                id="countSakit">2</b>Sakit</span><span><b
                class="text-blue-600 text-base mr-1"
                id="countIzin">1</b>Izin</span><span><b
                class="text-red-600 text-base mr-1"
                id="countAlpa">1</b>Alpa</span>
    </div>
    <div class="desktop-students overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 text-xs text-slate-500">
                    <th class="text-left px-4 py-3 rounded-l-lg">
                        No.
                    </th>
                    <th class="text-left px-4 py-3">
                        Nama siswa
                    </th>
                    <th class="text-left px-4 py-3">
                        Status kehadiran
                    </th>
                    <th class="text-left px-4 py-3">Catatan</th>
                    <th class="px-4 py-3 rounded-r-lg">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">

                <!-- Baris 1: Aditya Pratama -->
                <tr class="hover:bg-slate-50">
                    <td class="px-3 py-3 text-center text-xs text-slate-500">01</td>

                    <td class="px-3 py-3">
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-50 text-[11px] font-medium text-blue-600">
                                AP
                            </div>
                            <div>
                                <p class="text-[13px] font-medium text-slate-800">Aditya Pratama</p>
                                <p class="mt-0.5 text-[11px] text-slate-400">NIS 240801</p>
                            </div>
                        </div>
                    </td>

                    <td class="px-3 py-3">
                        <div class="flex items-center gap-1.5">
                            <button class="rounded-md border border-green-500 bg-green-50 px-2.5 py-2 text-[11px] font-medium text-green-600">
                                <i class="bi bi-check-lg"></i> Hadir
                            </button>
                            <button class="rounded-md border border-slate-200 bg-white px-2.5 py-2 text-[11px] text-slate-500">
                                Sakit
                            </button>
                            <button class="rounded-md border border-slate-200 bg-white px-2.5 py-2 text-[11px] text-slate-500">
                                Izin
                            </button>
                            <button class="rounded-md border border-slate-200 bg-white px-2.5 py-2 text-[11px] text-slate-500">
                                Alpa
                            </button>
                        </div>
                    </td>

                    <td class="px-3 py-3 text-[11px] text-slate-400">
                        Tambah catatan...
                    </td>

                    <td class="px-3 py-3">
                        <div class="flex items-center justify-center gap-4 text-slate-500">
                            <button type="button" class="hover:text-blue-600">
                                <i class="bi bi-pencil-fill text-xs"></i>
                            </button>
                            <button type="button" class="hover:text-blue-600">
                                <i class="bi bi-three-dots text-base"></i>
                            </button>
                        </div>
                    </td>
                </tr>

                <!-- Baris 2: Bagas Saputra -->
                <tr class="hover:bg-slate-50">
                    <td class="px-3 py-3 text-center text-xs text-slate-500">02</td>

                    <td class="px-3 py-3">
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-50 text-[11px] font-medium text-blue-600">
                                BS
                            </div>
                            <div>
                                <p class="text-[13px] font-medium text-slate-800">Bagas Saputra</p>
                                <p class="mt-0.5 text-[11px] text-slate-400">NIS 240803</p>
                            </div>
                        </div>
                    </td>

                    <td class="px-3 py-3">
                        <div class="flex items-center gap-1.5">
                            <button class="rounded-md border border-slate-200 bg-white px-2.5 py-2 text-[11px] text-slate-500">
                                Hadir
                            </button>
                            <button class="rounded-md border border-amber-500 bg-amber-50 px-2.5 py-2 text-[11px] font-medium text-amber-700">
                                <i class="bi bi-check-lg"></i> Sakit
                            </button>
                            <button class="rounded-md border border-slate-200 bg-white px-2.5 py-2 text-[11px] text-slate-500">
                                Izin
                            </button>
                            <button class="rounded-md border border-slate-200 bg-white px-2.5 py-2 text-[11px] text-slate-500">
                                Alpa
                            </button>
                        </div>
                    </td>

                    <td class="px-3 py-3 text-[11px] text-slate-500">
                        Demam • surat terverifikasi
                    </td>

                    <td class="px-3 py-3">
                        <div class="flex items-center justify-center gap-4 text-slate-500">
                            <button type="button" class="hover:text-blue-600">
                                <i class="bi bi-pencil-fill text-xs"></i>
                            </button>
                            <button type="button" class="hover:text-blue-600">
                                <i class="bi bi-three-dots text-base"></i>
                            </button>
                        </div>
                    </td>
                </tr>

                <!-- Baris 3: Dimas Ramadhan -->
                <tr class="hover:bg-slate-50">
                    <td class="px-3 py-3 text-center text-xs text-slate-500">03</td>

                    <td class="px-3 py-3">
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-50 text-[11px] font-medium text-blue-600">
                                DR
                            </div>
                            <div>
                                <p class="text-[13px] font-medium text-slate-800">Dimas Ramadhan</p>
                                <p class="mt-0.5 text-[11px] text-slate-400">NIS 240805</p>
                            </div>
                        </div>
                    </td>

                    <td class="px-3 py-3">
                        <div class="flex items-center gap-1.5">
                            <button class="rounded-md border border-slate-200 bg-white px-2.5 py-2 text-[11px] text-slate-500">
                                Hadir
                            </button>
                            <button class="rounded-md border border-slate-200 bg-white px-2.5 py-2 text-[11px] text-slate-500">
                                Sakit
                            </button>
                            <button class="rounded-md border border-slate-200 bg-white px-2.5 py-2 text-[11px] text-slate-500">
                                Izin
                            </button>
                            <button class="rounded-md border border-red-500 bg-red-50 px-2.5 py-2 text-[11px] font-medium text-red-600">
                                <i class="bi bi-check-lg"></i> Alpa
                            </button>
                        </div>
                    </td>

                    <td class="px-3 py-3 text-[11px] text-slate-500">
                        Belum ada keterangan
                    </td>

                    <td class="px-3 py-3">
                        <div class="flex items-center justify-center gap-4 text-slate-500">
                            <button type="button" class="hover:text-blue-600">
                                <i class="bi bi-pencil-fill text-xs"></i>
                            </button>
                            <button type="button" class="hover:text-blue-600">
                                <i class="bi bi-three-dots text-base"></i>
                            </button>
                        </div>
                    </td>
                </tr>

                <!-- Baris 4: Farah Azzahra -->
                <tr class="hover:bg-slate-50">
                    <td class="px-3 py-3 text-center text-xs text-slate-500">04</td>

                    <td class="px-3 py-3">
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-50 text-[11px] font-medium text-blue-600">
                                FA
                            </div>
                            <div>
                                <p class="text-[13px] font-medium text-slate-800">Farah Azzahra</p>
                                <p class="mt-0.5 text-[11px] text-slate-400">NIS 240806</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-3 py-3">
                        <div class="flex items-center gap-1.5">
                            <button class="rounded-md border border-slate-200 bg-white px-2.5 py-2 text-[11px] text-slate-500">
                                Hadir
                            </button>
                            <button class="rounded-md border border-slate-200 bg-white px-2.5 py-2 text-[11px] text-slate-500">
                                Sakit
                            </button>
                            <button class="rounded-md border border-blue-500 bg-blue-50 px-2.5 py-2 text-[11px] font-medium text-blue-600">
                                <i class="bi bi-check-lg"></i> Izin
                            </button>
                            <button class="rounded-md border border-slate-200 bg-white px-2.5 py-2 text-[11px] text-slate-500">
                                Alpa
                            </button>
                        </div>
                    </td>
                    <td class="px-3 py-3 text-[11px] text-slate-500">
                        Keperluan keluarga
                    </td>
                    <td class="px-3 py-3">
                        <div class="flex items-center justify-center gap-4 text-slate-500">
                            <button type="button" class="hover:text-blue-600">
                                <i class="bi bi-pencil-fill text-xs"></i>
                            </button>
                            <button type="button" class="hover:text-blue-600">
                                <i class="bi bi-three-dots text-base"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
        <div
            class="flex justify-between items-center text-xs text-slate-500 border-t mt-3 pt-4">
            <span>M menampilkan 1–4 dari 32 data</span>
            <div class="flex gap-2">
                <button class="px-2">‹</button><button
                    class="bg-blue-50 text-blue-600 px-3 py-2 rounded">
                    1</button><button class="px-2">2</button><span>…</span><button class="px-2">4</button><button class="px-2">›</button>
            </div>
        </div>
    </div>
    <div
        class="mobile-student space-y-4"
        id="mobileStudents"></div>
    <div class="text-xs text-slate-500 mt-4 md:hidden">
        Menampilkan 1–4 dari 32 data
    </div>
    <div
        class="md:hidden flex justify-center gap-3 bg-white card mobile-stat rounded-xl py-4 mt-5 text-sm font-semibold text-slate-600">
        <button>‹</button><button class="text-blue-600">1</button><button>2</button><span>…</span><button>4</button><button>›</button>
    </div>
</section>
<section class="bg-white card mobile-stat rounded-xl mt-5 p-4 md:p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div class="flex gap-3 items-start">
        <i
            class="bi bi-check-circle text-emerald-600 text-lg mt-1"></i>
        <div>
            <div class="font-semibold text-slate-800 text-sm">
                Semua siswa sudah terdata
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Perubahan belum disimpan. Periksa kembali
                sebelum menyimpan.
            </p>
        </div>
    </div>
    <div class="flex flex-col-reverse md:flex-row gap-3">
        <button
            class="card mobile-stat rounded-lg px-5 py-3 text-sm font-semibold text-slate-700">
            Batal</button><button
            id="saveAttendance"
            class="bg-blue-600 hover:bg-blue-700 text-white rounded-lg px-5 py-3 text-sm font-semibold">
            <i class="bi bi-floppy mr-2"></i>Simpan presensi
        </button>
    </div>
</section>
<footer class="text-xs text-slate-500 mt-6 mb-10">
    SD Tangk il 02 • Seluruh nama dan kontak adalah data contoh.
</footer>

@endsection