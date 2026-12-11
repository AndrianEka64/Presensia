@extends('layouts.master')
@section('izin', 'active')
@section('content')
<main class="main">
    <div class="flex justify-between items-start mb-6">
        <div>
            <h1 class="page-title text-[27px] font-bold">Surat Izin</h1>
            <p class="text-sm muted mt-1">
                Simpan dokumen pendukung dan verifikasi ketidakhadiran
                siswa.
            </p>
        </div>
        <button class="btn card mobile-stat bg-white rounded-lg px-4 py-3 text-sm font-semibold text-slate-700">
            <i class="bi bi-download mr-2"></i>Unduh rekap
        </button>
    </div>
    <div class="grid grid-cols-[1.8fr_1fr] gap-5 two-col">

        <section class="bg-white card mobile-stat rounded-xl p-4 md:p-5">

            <!-- Header daftar surat -->
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-medium text-slate-800">Daftar surat</h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Kelas 2 • Jumat, 23 Oktober 2026
                    </p>
                </div>

                <span class="bg-blue-50 text-blue-600 text-xs px-3 py-2 rounded-lg whitespace-nowrap">
                    ● 3 dokumen
                </span>
            </div>

            <!-- Pencarian dan filter -->
            <div class="grid grid-cols-1 md:grid-cols-[1fr_auto] gap-2 mt-5 mb-4">

                <label class="relative">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-500"></i>

                    <input
                        type="text"
                        placeholder="Cari nama siswa atau dokumen..."
                        class="block w-full card mobile-stat rounded-lg py-3 pl-9 pr-3 text-xs outline-none">
                </label>

                <button class="card mobile-stat rounded-lg px-4 py-3 text-xs font-semibold text-slate-700 whitespace-nowrap">
                    <i class="bi bi-filter mr-2"></i>Semua jenis
                </button>

            </div>

            <!-- Tabel Desktop -->
            <div class="desktop-table overflow-x-auto">

                <table class="w-full text-sm">

                    <thead>
                        <tr class="bg-slate-50 text-xs text-slate-500">
                            <th class="text-left px-3 py-3">No</th>
                            <th class="text-left px-3 py-3">Siswa</th>
                            <th class="text-left px-3 py-3">Jenis</th>
                            <th class="text-left px-3 py-3">Tanggal izin</th>
                            <th class="text-center px-3 py-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <!-- Data 1 -->
                        <tr class="border-b border-slate-200">
                            <td class="px-4 py-4">
                                <div class="w-8 h-8 bg-blue-50 rounded-full text-blue-600 text-xs flex items-center justify-center">1</div>
                            </td>
                            <td class="px-3 py-4">
                                <div class="text-sm font-medium text-slate-800">
                                    Bagas Saputra
                                </div>
                                <div class="text-[10px] text-slate-500 mt-1">
                                    sakit_bagas.pdf
                                </div>
                            </td>

                            <td class="px-3 py-4">
                                <span class="bg-yellow-50 text-yellow-700 px-2 py-1 rounded-md text-xs">
                                    ● Sakit
                                </span>
                            </td>

                            <td class="px-3 py-4 text-xs text-slate-500">
                                23 Okt 2026
                            </td>

                            <td class="px-3 py-4 text-center text-slate-500">
                                <i class="bi bi-eye"></i>
                            </td>
                        </tr>

                        <!-- Data 2 -->
                        <tr class="border-b border-slate-200">
                            <td class="px-4 py-4">
                                <div class="w-8 h-8 bg-blue-50 rounded-full text-blue-600 text-xs flex items-center justify-center">2</div>
                            </td>
                            <td class="px-3 py-4">
                                <div class="text-sm font-medium text-slate-800">
                                    Farah Azzahra
                                </div>
                                <div class="text-[10px] text-slate-500 mt-1">
                                    izin_farah.pdf • 242 KB
                                </div>
                            </td>

                            <td class="px-3 py-4">
                                <span class="bg-blue-50 text-blue-600 px-2 py-1 rounded-md text-xs">
                                    ● Izin
                                </span>
                            </td>

                            <td class="px-3 py-4 text-xs text-slate-500">
                                23 Okt 2026
                            </td>

                            <td class="px-3 py-4 text-center text-blue-600">
                                <i class="bi bi-eye"></i>
                            </td>
                        </tr>

                        <!-- Data 3 -->
                        <tr class="border-b border-slate-200">
                            <td class="px-4 py-4">
                                <div class="w-8 h-8 bg-blue-50 rounded-full text-blue-600 text-xs flex items-center justify-center">3</div>
                            </td>
                            <td class="px-3 py-4">
                                <div class="text-sm font-medium text-slate-800">
                                    Hana Safitri
                                </div>
                                <div class="text-[10px] text-slate-500 mt-1">
                                    sakit_hana.pdf
                                </div>
                            </td>

                            <td class="px-3 py-4">
                                <span class="bg-yellow-50 text-yellow-700 px-2 py-1 rounded-md text-xs">
                                    ● Sakit
                                </span>
                            </td>

                            <td class="px-3 py-4 text-xs text-slate-500">
                                23 Okt 2026
                            </td>

                            <td class="px-3 py-4 text-center text-slate-500">
                                <i class="bi bi-eye"></i>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

            <!-- Pagination Desktop -->
            <div class="flex justify-between items-center text-xs text-slate-500 border-t mt-3 pt-4">
                <span>Menampilkan 1–3 dari 3 data</span>

                <div class="flex items-center gap-2">
                    <button>‹</button>
                    <button class="bg-blue-50 text-blue-600 rounded px-3 py-2">1</button>
                    <button>›</button>
                </div>
            </div>

        </section>


        <section class="bg-white card mobile-stat rounded-xl p-4 md:p-5">

            <h2 class="font-semibold">Rekap Surat Izin</h2>
            <p class="text-xs muted mt-1">
                Lengkapi informasi dan lengkapi dokumen
            </p>
            <form class="mt-5">

                <!-- Nama siswa -->
                <label class="block text-xs font-semibold text-slate-700">
                    Nama siswa
                    <select
                        class="block w-full card mobile-stat rounded-lg p-3 text-sm bg-white mt-2 outline-none">
                        <option selected disabled>Pilih siswa</option>
                        <option>Aditya Pratama</option>
                        <option>Bagas Saputra</option>
                        <option>Dimas Ramadhan</option>
                        <option>Farah Azzahra</option>
                        <option>Hana Safitri</option>
                    </select>
                </label>

                <!-- Tanggal mulai dan selesai -->
                <div class="grid grid-cols-2 gap-3 mt-4">

                    <label class="block text-xs font-semibold text-slate-700">
                        Tanggal mulai
                        <input
                            type="text"
                            value="26 Okt 2026"
                            class="block w-full card mobile-stat rounded-lg p-3 text-sm mt-2 outline-none">
                    </label>

                    <label class="block text-xs font-semibold text-slate-700">
                        Tanggal selesai
                        <input
                            type="text"
                            value="26 Okt 2026"
                            class="block w-full card mobile-stat rounded-lg p-3 text-sm mt-2 outline-none">
                    </label>

                </div>

                <!-- Alasan / keterangan -->
                <label class="block text-xs font-semibold text-slate-700 mt-4">
                    Alasan / keterangan
                    <textarea
                        rows="4"
                        placeholder="Tuliskan alasan ketidakhadiran siswa..."
                        class="block w-full card mobile-stat rounded-lg p-3 text-sm mt-2 outline-none resize-none"></textarea>
                </label>

                <!-- Dokumen pendukung -->
                <div class="mt-4">

                    <label class="block text-xs font-semibold text-slate-700 mb-2">
                        Dokumen pendukung
                    </label>

                    <label for="dokumen"
                        class="flex flex-col items-center justify-center bg-slate-50 border border-dashed border-slate-200 rounded-lg p-5 text-center cursor-pointer">

                        <i class="bi bi-cloud-upload text-2xl text-blue-500 mb-2"></i>

                        <span class="text-xs font-semibold text-blue-600">
                            Klik untuk unggah dokumen
                        </span>

                        <span class="text-[10px] text-slate-500 mt-2">
                            PDF, JPG, atau PNG • Maks. 5 MB
                        </span>

                        <input
                            type="file"
                            id="dokumen"
                            accept=".pdf,.jpg,.jpeg,.png"
                            class="hidden">

                    </label>

                </div>

                <!-- Persetujuan -->
                <label class="flex items-start gap-2 mt-4 text-[10px] text-slate-500 cursor-pointer">

                    <input
                        type="checkbox"
                        class="mt-0.5 accent-blue-600">

                    <span>
                        Saya memastikan informasi dan dokumen yang dilampirkan sudah sesuai.
                    </span>

                </label>

                <!-- Tombol simpan -->
                <button
                    type="button"
                    class="w-full bg-blue-600 text-white rounded-lg px-4 py-3 text-sm font-semibold mt-5">

                    <i class="bi bi-upload mr-2"></i>
                    Simpan Surat Izin

                </button>

            </form>

        </section>

    </div>
    <footer class="text-[11px] text-slate-500 mt-8">
        SD Tangk il 02 • Seluruh nama dan kontak adalah data contoh.
    </footer>
</main>
@endsection