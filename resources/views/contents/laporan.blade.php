@extends('layouts.master')
@section('laporan', 'active')
@section('content')

<main>

    <!-- Header Halaman -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-4 mb-6">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-slate-900">
                Laporan Absensi
            </h1>
            <p class="text-slate-500 text-sm mt-2">
                Rekap kehadiran yang jelas, siap ditinjau dan dibagikan.
            </p>
        </div>

        <div class="grid grid-cols-2 gap-2">
            <button class="bg-white border border-slate-200 rounded-lg px-3 py-3 text-xs md:text-sm font-semibold text-slate-700">
                <i class="bi bi-file-earmark-pdf mr-1 md:mr-2"></i>Ekspor PDF
            </button>

            <button class="bg-blue-600 text-white rounded-lg px-3 py-3 text-xs md:text-sm font-semibold">
                <i class="bi bi-download mr-1 md:mr-2"></i>Ekspor Excel
            </button>
        </div>
    </div>

    <!-- Filter Laporan -->
    <section class="bg-white card mobile-stat rounded-xl p-4 md:p-6 mb-5">

        <div class="flex gap-6 border-b border-slate-200 mb-5 text-xs">
            <span class="text-blue-600 border-b-2 border-blue-600 pb-3 font-semibold">
                Harian
            </span>
            <span class="text-slate-500 pb-3">Bulanan</span>
            <span class="text-slate-500 pb-3">Semester</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-[1fr_1.5fr_1fr_auto] gap-4 items-end">

            <label class="text-xs font-semibold text-slate-700">
                Kelas
                <select class="block mt-2 w-full border border-slate-200 rounded-lg p-3 text-sm bg-white">
                    <option>VIII A</option>
                    <option>VIII B</option>
                </select>
            </label>

            <label class="text-xs font-semibold text-slate-700">
                Mata pelajaran
                <select class="block mt-2 w-full border border-slate-200 rounded-lg p-3 text-sm bg-white">
                    <option>Matematika</option>
                    <option>Bahasa Indonesia</option>
                    <option>Bahasa Inggris</option>
                    <option>IPA</option>
                </select>
            </label>

            <label class="text-xs font-semibold text-slate-700">
                Tanggal
                <input
                    type="text"
                    value="23 Oktober 2026"
                    readonly
                    class="block mt-2 w-full border border-slate-200 rounded-lg p-3 text-sm">
            </label>

            <button class="bg-blue-600 text-white rounded-lg px-4 py-3 text-sm font-semibold whitespace-nowrap">
                <i class="bi bi-filter mr-2"></i>
                Tampilkan laporan
            </button>

        </div>
    </section>

    <!-- Ringkasan Kehadiran -->
    <section class="bg-white card mobile-stat rounded-xl p-4 md:p-6 mb-5">

        <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-3">
            <div>
                <h2 class="text-lg font-medium text-slate-800">
                    Ringkasan kehadiran
                </h2>
                <p class="text-xs text-slate-500 mt-2">
                    Jumat, 23 Oktober 2026 • VIII A • Matematika, 08.00–09.20
                </p>
            </div>

            <span class="self-start bg-green-50 text-green-700 text-xs px-3 py-2 rounded-lg">
                ● Presensi tersimpan
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-[200px_1fr] gap-5 items-center mt-6">

            <div>
                <div class="text-3xl md:text-4xl font-bold text-slate-900">
                    87,5%
                </div>
                <p class="text-xs text-slate-500 mt-2">
                    28 dari 32 siswa hadir
                </p>
            </div>

            <div>
                <!-- Progress Bar -->
                <div class="h-3 rounded-full overflow-hidden flex bg-slate-100">
                    <div class="bg-green-600 w-[87.5%]"></div>
                    <div class="bg-yellow-500 w-[6.25%]"></div>
                    <div class="bg-blue-500 w-[3.125%]"></div>
                    <div class="bg-red-500 w-[3.125%]"></div>
                </div>

                <!-- Keterangan -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-xs mt-4">
                    <span class="text-green-600">■ Hadir &nbsp;28</span>
                    <span class="text-yellow-600">■ Sakit &nbsp;2</span>
                    <span class="text-blue-600">■ Izin &nbsp;1</span>
                    <span class="text-red-500">■ Alpa &nbsp;1</span>
                </div>
            </div>

        </div>
    </section>

    <!-- Rekap Absensi Siswa -->
    <section class="bg-white card mobile-stat rounded-xl p-4 md:p-6">

        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3 mb-5">
            <div>
                <h2 class="text-lg font-medium text-slate-800">
                    Rekap absensi siswa
                </h2>
                <p class="text-xs text-slate-500 mt-2">
                    1 pertemuan • Setiap angka menunjukkan jumlah pertemuan
                </p>
            </div>

            <input
                type="text"
                placeholder="⌕  Cari nama atau NIS siswa..."
                class="w-full md:w-60 border border-slate-200 rounded-lg p-3 text-sm outline-none">
        </div>

        <!-- Tabel Desktop -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-sm">

                <thead>
                    <tr class="bg-slate-50 text-xs text-slate-500">
                        <th class="text-left px-4 py-3">Nama siswa</th>
                        <th class="text-left px-4 py-3">NIS</th>
                        <th class="text-center px-4 py-3">Hadir</th>
                        <th class="text-center px-4 py-3">Sakit</th>
                        <th class="text-center px-4 py-3">Izin</th>
                        <th class="text-center px-4 py-3">Alpa</th>
                        <th class="text-center px-4 py-3">Kehadiran</th>
                        <th class="text-center px-4 py-3">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200">

                    <tr>
                        <td class="px-4 py-4">
                            Aditya Pratama
                            <div class="text-xs text-slate-500 mt-1">VIII A</div>
                        </td>
                        <td class="px-4 py-4 text-slate-500">240801</td>
                        <td class="px-4 py-4 text-center">1</td>
                        <td class="px-4 py-4 text-center">0</td>
                        <td class="px-4 py-4 text-center">0</td>
                        <td class="px-4 py-4 text-center">0</td>
                        <td class="px-4 py-4 text-center font-semibold text-green-600">100%</td>
                        <td class="px-4 py-4 text-center text-slate-500">
                            <i class="bi bi-eye"></i>
                        </td>
                    </tr>

                    <tr>
                        <td class="px-4 py-4">
                            Alya Putri
                            <div class="text-xs text-slate-500 mt-1">VIII A</div>
                        </td>
                        <td class="px-4 py-4 text-slate-500">240802</td>
                        <td class="px-4 py-4 text-center">1</td>
                        <td class="px-4 py-4 text-center">0</td>
                        <td class="px-4 py-4 text-center">0</td>
                        <td class="px-4 py-4 text-center">0</td>
                        <td class="px-4 py-4 text-center font-semibold text-green-600">100%</td>
                        <td class="px-4 py-4 text-center text-slate-500">
                            <i class="bi bi-eye"></i>
                        </td>
                    </tr>

                    <tr>
                        <td class="px-4 py-4">
                            Bagas Saputra
                            <div class="text-xs text-slate-500 mt-1">VIII A</div>
                        </td>
                        <td class="px-4 py-4 text-slate-500">240803</td>
                        <td class="px-4 py-4 text-center">0</td>
                        <td class="px-4 py-4 text-center">1</td>
                        <td class="px-4 py-4 text-center">0</td>
                        <td class="px-4 py-4 text-center">0</td>
                        <td class="px-4 py-4 text-center font-semibold text-slate-500">0%</td>
                        <td class="px-4 py-4 text-center text-slate-500">
                            <i class="bi bi-eye"></i>
                        </td>
                    </tr>

                    <tr>
                        <td class="px-4 py-4">
                            Citra Lestari
                            <div class="text-xs text-slate-500 mt-1">VIII A</div>
                        </td>
                        <td class="px-4 py-4 text-slate-500">240804</td>
                        <td class="px-4 py-4 text-center">1</td>
                        <td class="px-4 py-4 text-center">0</td>
                        <td class="px-4 py-4 text-center">0</td>
                        <td class="px-4 py-4 text-center">0</td>
                        <td class="px-4 py-4 text-center font-semibold text-green-600">100%</td>
                        <td class="px-4 py-4 text-center text-slate-500">
                            <i class="bi bi-eye"></i>
                        </td>
                    </tr>

                    <tr>
                        <td class="px-4 py-4">
                            Dimas Ramadhan
                            <div class="text-xs text-slate-500 mt-1">VIII A</div>
                        </td>
                        <td class="px-4 py-4 text-slate-500">240805</td>
                        <td class="px-4 py-4 text-center">0</td>
                        <td class="px-4 py-4 text-center">0</td>
                        <td class="px-4 py-4 text-center">0</td>
                        <td class="px-4 py-4 text-center text-red-500">1</td>
                        <td class="px-4 py-4 text-center font-semibold text-slate-500">0%</td>
                        <td class="px-4 py-4 text-center text-slate-500">
                            <i class="bi bi-eye"></i>
                        </td>
                    </tr>

                    <tr>
                        <td class="px-4 py-4">
                            Farah Azzahra
                            <div class="text-xs text-slate-500 mt-1">VIII A</div>
                        </td>
                        <td class="px-4 py-4 text-slate-500">240806</td>
                        <td class="px-4 py-4 text-center">0</td>
                        <td class="px-4 py-4 text-center">0</td>
                        <td class="px-4 py-4 text-center">1</td>
                        <td class="px-4 py-4 text-center">0</td>
                        <td class="px-4 py-4 text-center font-semibold text-slate-500">0%</td>
                        <td class="px-4 py-4 text-center text-slate-500">
                            <i class="bi bi-eye"></i>
                        </td>
                    </tr>

                    <tr>
                        <td class="px-4 py-4">
                            Galih Nugraha
                            <div class="text-xs text-slate-500 mt-1">VIII A</div>
                        </td>
                        <td class="px-4 py-4 text-slate-500">240807</td>
                        <td class="px-4 py-4 text-center">1</td>
                        <td class="px-4 py-4 text-center">0</td>
                        <td class="px-4 py-4 text-center">0</td>
                        <td class="px-4 py-4 text-center">0</td>
                        <td class="px-4 py-4 text-center font-semibold text-green-600">100%</td>
                        <td class="px-4 py-4 text-center text-slate-500">
                            <i class="bi bi-eye"></i>
                        </td>
                    </tr>

                    <tr>
                        <td class="px-4 py-4">
                            Hana Safitri
                            <div class="text-xs text-slate-500 mt-1">VIII A</div>
                        </td>
                        <td class="px-4 py-4 text-slate-500">240808</td>
                        <td class="px-4 py-4 text-center">0</td>
                        <td class="px-4 py-4 text-center">1</td>
                        <td class="px-4 py-4 text-center">0</td>
                        <td class="px-4 py-4 text-center">0</td>
                        <td class="px-4 py-4 text-center font-semibold text-slate-500">0%</td>
                        <td class="px-4 py-4 text-center text-slate-500">
                            <i class="bi bi-eye"></i>
                        </td>
                    </tr>

                </tbody>

                <tfoot>
                    <tr class="bg-slate-50 font-semibold text-slate-700">
                        <td colspan="2" class="px-4 py-4">
                            Total kelas • 32 siswa
                        </td>
                        <td class="px-4 py-4 text-center">28</td>
                        <td class="px-4 py-4 text-center">2</td>
                        <td class="px-4 py-4 text-center">1</td>
                        <td class="px-4 py-4 text-center">1</td>
                        <td class="px-4 py-4 text-center">87,5%</td>
                        <td></td>
                    </tr>
                </tfoot>

            </table>
        </div>

        <!-- Tampilan Mobile -->
        <div class="md:hidden divide-y divide-slate-200">

            <article class="py-4">
                <div class="font-semibold text-sm">Aditya Pratama</div>
                <div class="text-xs text-slate-500 mt-1">NIS 240801 • VIII A</div>
                <div class="grid grid-cols-4 gap-2 mt-3 text-center text-xs">
                    <span>Hadir<br><b>1</b></span>
                    <span>Sakit<br><b>0</b></span>
                    <span>Izin<br><b>0</b></span>
                    <span>Alpa<br><b>0</b></span>
                </div>
                <div class="text-xs mt-3 font-semibold text-green-600">
                    Kehadiran: 100%
                </div>
            </article>

            <article class="py-4">
                <div class="font-semibold text-sm">Alya Putri</div>
                <div class="text-xs text-slate-500 mt-1">NIS 240802 • VIII A</div>
                <div class="grid grid-cols-4 gap-2 mt-3 text-center text-xs">
                    <span>Hadir<br><b>1</b></span>
                    <span>Sakit<br><b>0</b></span>
                    <span>Izin<br><b>0</b></span>
                    <span>Alpa<br><b>0</b></span>
                </div>
                <div class="text-xs mt-3 font-semibold text-green-600">
                    Kehadiran: 100%
                </div>
            </article>

            <article class="py-4">
                <div class="font-semibold text-sm">Bagas Saputra</div>
                <div class="text-xs text-slate-500 mt-1">NIS 240803 • VIII A</div>
                <div class="grid grid-cols-4 gap-2 mt-3 text-center text-xs">
                    <span>Hadir<br><b>0</b></span>
                    <span>Sakit<br><b>1</b></span>
                    <span>Izin<br><b>0</b></span>
                    <span>Alpa<br><b>0</b></span>
                </div>
                <div class="text-xs mt-3 font-semibold text-slate-500">
                    Kehadiran: 0%
                </div>
            </article>

            <article class="py-4">
                <div class="font-semibold text-sm">Citra Lestari</div>
                <div class="text-xs text-slate-500 mt-1">NIS 240804 • VIII A</div>
                <div class="grid grid-cols-4 gap-2 mt-3 text-center text-xs">
                    <span>Hadir<br><b>1</b></span>
                    <span>Sakit<br><b>0</b></span>
                    <span>Izin<br><b>0</b></span>
                    <span>Alpa<br><b>0</b></span>
                </div>
                <div class="text-xs mt-3 font-semibold text-green-600">
                    Kehadiran: 100%
                </div>
            </article>

            <article class="py-4">
                <div class="font-semibold text-sm">Dimas Ramadhan</div>
                <div class="text-xs text-slate-500 mt-1">NIS 240805 • VIII A</div>
                <div class="grid grid-cols-4 gap-2 mt-3 text-center text-xs">
                    <span>Hadir<br><b>0</b></span>
                    <span>Sakit<br><b>0</b></span>
                    <span>Izin<br><b>0</b></span>
                    <span>Alpa<br><b>1</b></span>
                </div>
                <div class="text-xs mt-3 font-semibold text-slate-500">
                    Kehadiran: 0%
                </div>
            </article>

            <article class="py-4">
                <div class="font-semibold text-sm">Farah Azzahra</div>
                <div class="text-xs text-slate-500 mt-1">NIS 240806 • VIII A</div>
                <div class="grid grid-cols-4 gap-2 mt-3 text-center text-xs">
                    <span>Hadir<br><b>0</b></span>
                    <span>Sakit<br><b>0</b></span>
                    <span>Izin<br><b>1</b></span>
                    <span>Alpa<br><b>0</b></span>
                </div>
                <div class="text-xs mt-3 font-semibold text-slate-500">
                    Kehadiran: 0%
                </div>
            </article>

            <article class="py-4">
                <div class="font-semibold text-sm">Galih Nugraha</div>
                <div class="text-xs text-slate-500 mt-1">NIS 240807 • VIII A</div>
                <div class="grid grid-cols-4 gap-2 mt-3 text-center text-xs">
                    <span>Hadir<br><b>1</b></span>
                    <span>Sakit<br><b>0</b></span>
                    <span>Izin<br><b>0</b></span>
                    <span>Alpa<br><b>0</b></span>
                </div>
                <div class="text-xs mt-3 font-semibold text-green-600">
                    Kehadiran: 100%
                </div>
            </article>

            <article class="py-4">
                <div class="font-semibold text-sm">Hana Safitri</div>
                <div class="text-xs text-slate-500 mt-1">NIS 240808 • VIII A</div>
                <div class="grid grid-cols-4 gap-2 mt-3 text-center text-xs">
                    <span>Hadir<br><b>0</b></span>
                    <span>Sakit<br><b>1</b></span>
                    <span>Izin<br><b>0</b></span>
                    <span>Alpa<br><b>0</b></span>
                </div>
                <div class="text-xs mt-3 font-semibold text-slate-500">
                    Kehadiran: 0%
                </div>
            </article>

        </div>

        <!-- Pagination -->
        <div class="flex flex-col md:flex-row justify-between items-center gap-3 text-xs text-slate-500 border-t mt-4 pt-4">
            <span>Menampilkan 1–8 dari 32 data</span>

            <div class="flex gap-2 items-center">
                <button>‹</button>
                <button class="bg-blue-50 text-blue-600 rounded px-3 py-2">1</button>
                <button>2</button>
                <span>...</span>
                <button>4</button>
                <button>›</button>
            </div>
        </div>

    </section>

    <!-- Footer -->
    <footer class="text-xs text-slate-500 mt-6 mb-10">
        SD Tangk il 02 • Seluruh nama dan kontak adalah data contoh.
    </footer>

</main>

@endsection