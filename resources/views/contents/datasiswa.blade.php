@extends('layouts.master')
@section('siswa', 'active')
@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-slate-900">Data Siswa</h1>
        <p class="text-slate-500 text-sm mt-2">Kelola identitas siswa, kelas, dan kontak orang tua dalam
            satu tempat.</p>
    </div>
    <div class="desktop-actions flex gap-3"><button
            class="card mobile-stat rounded-lg bg-white px-4 py-3 text-sm font-semibold text-slate-700"><i
                class="bi bi-upload mr-2"></i>Impor data</button><button
            class="bg-blue-600 text-white rounded-lg px-4 py-3 text-sm font-semibold"><i
                class="bi bi-plus-lg mr-2"></i>Tambah siswa</button></div>
</div>
<div class="mobile-actions grid grid-cols-1 gap-3 mt-5">
    <button class="bg-blue-600 text-white rounded-lg py-3 font-semibold text-sm"><i
            class="bi bi-plus-lg mr-2"></i>Tambah siswa</button>
    <div class="grid grid-cols-2 gap-3">
        <button class="bg-white card mobile-stat rounded-lg py-3 font-semibold text-sm">Impor
            data</button>
        <button class="bg-white card mobile-stat rounded-lg py-3 font-semibold text-sm">Ekspor</button>
    </div>
</div>
<section class="bg-white card mobile-stat rounded-xl p-4 md:p-6 mt-5 md:mt-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div>
            <h2 class="text-lg font-medium text-slate-800">Daftar siswa</h2>
            <p class="text-xs text-slate-500 mt-2">Wali kelas: Rina Nurhayati • Tahun ajaran 2026/2027</p>
        </div><span class="self-start bg-green-50 text-green-700 text-xs px-3 py-2 rounded-lg">● 32 siswa
            aktif</span>
    </div>
    <div class="grid md:grid-cols-[1fr_170px_auto] gap-4 mt-6 items-end"><label
            class="text-xs text-slate-600 md:col-span-1">Cari siswa<input id="search"
                placeholder="Cari nama atau NIS siswa..."
                class="block mt-2 w-full card mobile-stat rounded-lg p-3 text-sm outline-none focus:ring-2 focus:ring-blue-100"></label><label
            class="text-xs text-slate-600">Status siswa<select id="filterStatus"
                class="block mt-2 w-full card mobile-stat rounded-lg p-3 text-sm bg-white">
                <option value="Aktif">Aktif</option>
                <option value="Semua">Semua status</option>
                <option value="Nonaktif">Nonaktif</option>
            </select></label><button
            class="hidden md:block card mobile-stat rounded-lg px-4 py-3 text-sm font-semibold text-slate-700"><i
                class="bi bi-download mr-2"></i>Ekspor</button></div>
    <div class="desktop-table overflow-x-auto mt-5">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 text-xs text-slate-500">
                    <th class="text-left px-4 py-3">No</th>
                    <th class="text-left px-4 py-3">Nama siswa</th>
                    <th class="text-left px-4 py-3">Jenis Kelamin</th>
                    <th class="text-left px-4 py-3">NIS</th>
                    <th class="text-left px-4 py-3">Kelas</th>
                    <th class="text-left px-4 py-3">Orang tua / wali</th>
                    <th class="text-left px-4 py-3">Nomor WhatsApp</th>
                    <th class="text-left px-4 py-3">Status</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="px-4 py-4">
                        <div class="w-8 h-8 bg-blue-50 rounded-full text-blue-600 text-xs flex items-center justify-center">1</div>
                    </td>
                    <td class="px-4 py-4">Siswa 1</td>
                    <td class="px-4 py-4">Laki-laki</td>
                    <td class="px-4 py-4 text-slate-500">12345/2026</td>
                    <td class="px-4 py-4">2</td>
                    <td class="px-4 py-4">Orang Tua 1</td>
                    <td class="px-4 py-4">081234567890</td>
                    <td class="px-4 py-4"><span class="bg-green-50 text-green-700 px-2 py-1 rounded-md text-xs">● Aktif</span></td>
                    <td class="px-4 py-4 text-center text-slate-500"><i class="bi bi-pencil-square"></i>　<i class="bi bi-three-dots"></i></td>
                </tr>
            </tbody>
        </table>
        <div class="flex justify-between items-center text-xs text-slate-500 border-t mt-3 pt-4">
            <span>Menampilkan 1–3 dari 32 data</span>
            <div class="flex gap-2"><button>‹</button><button
                    class="bg-blue-50 text-blue-600 rounded px-3 py-2">1</button><button>2</button><span>…</span><button>4</button><button>›</button>
            </div>
        </div>
    </div>
    <div class="mobile-cards space-y-4 mt-5" id="mobileCards"></div>
    <div class="text-xs text-slate-500 mt-4 md:hidden">Menampilkan 1–3 dari 32 data</div>
    <div
        class="md:hidden flex justify-center gap-3 bg-white card mobile-stat rounded-xl py-4 mt-5 text-sm font-semibold text-slate-600">
        <button>‹</button><button
            class="text-blue-600">1</button><button>2</button><span>…</span><button>4</button><button>›</button>
    </div>
</section>
<div class="bg-emerald-50 text-emerald-700 rounded-lg p-3 mt-5 text-xs">
    <i class="bi bi-shield-check mr-2"></i>
    Kontak orang tua digunakan untuk pemberitahuan kehadiran.
    Pastikan nomor WhatsApp selalu diperbarui.
</div>
<div class="info-panels grid md:grid-cols-2 gap-5 mt-6">
    <section class="bg-white card mobile-stat rounded-xl p-5">
        <div class="flex justify-between">
            <h3 class="text-lg text-slate-800">Kelas 2</h3><i
                class="bi bi-building text-slate-500 text-xl"></i>
        </div>
        <p class="text-xs text-slate-500 mt-2">32 siswa aktif</p>
        <div class="flex justify-between text-xs mt-5"><span class="text-slate-500">Wali kelas</span><b
                class="text-slate-800">Rina Nurhayati</b></div>
    </section>
    <section class="bg-white card mobile-stat rounded-xl p-5">
        <div class="flex justify-between">
            <h3 class="text-lg text-slate-800">Data yang rapi, komunikasi lebih lancar</h3><i
                class="bi bi-lock text-slate-500 text-xl"></i>
        </div>
        <p class="text-xs text-slate-500 mt-2">Identitas dan kontak hanya dapat diubah oleh pengguna
            berwenang.</p>
        <p class="text-xs text-slate-500 mt-5">Terakhir diperbarui oleh Admin Sekolah • 22 Oktober 2026,
            14.30</p>
    </section>
</div>
<footer class="text-xs text-slate-500 mt-6 mb-10">SD Tangk il 02 • Seluruh nama dan kontak adalah data
    contoh.
</footer>
@endsection