@extends('layouts.master')
@section('pemberitahuan', 'active')
@section('content')
<main class="main">
    <div class="flex justify-between items-start mb-6 gap-3">
        <div>
            <h1 class="page-title text-[27px] font-bold">
                Pemberitahuan Orang Tua
            </h1>
            <p class="text-sm muted mt-1">
                Sampaikan kabar kehadiran dan pantau pengiriman pesan
                kepada orang tua.
            </p>
        </div>
        <button class="btn card mobile-stat bg-white rounded-lg px-4 py-3 text-sm font-semibold text-slate-700">
            <i class="bi bi-sliders mr-2"></i>Pengaturan pesan
        </button>
    </div>
    <div class="grid grid-cols-[1.8fr_1fr] gap-5 two-col">
        <section class="card mobile-stat p-5">
            <div class="flex justify-between">
                <div>
                    <h2 class="font-semibold">Riwayat pemberitahuan</h2>
                    <p class="text-xs muted mt-1">
                        Kelas VIII A • Jumat, 23 Oktober 2026
                    </p>
                </div>
                <i class="bi bi-three-dots text-slate-500"></i>
            </div>
            <div class="flex gap-6 border-b mt-5 text-xs">
                <span
                    class="text-blue-600 border-b-2 border-blue-600 pb-3 font-semibold">Semua (4)</span><span class="muted pb-3">Terkirim (3)</span><span class="muted pb-3">Gagal (1)</span>
            </div>
            <div class="flex gap-2 mt-4 mb-2">
                <input id="searchStudent" placeholder="⌕  Cari siswa atau orang tua..."
                    class="w-full md:w-64 card mobile-stat rounded-lg px-3 py-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-100" />
                <button class="btn whitespace-nowrap card mobile-stat bg-white rounded-lg px-4 py-3 text-sm font-semibold text-slate-700">
                    <i class="bi bi-calendar3 mr-2"></i>Hari ini
                </button>
            </div>
            <article class="border-b py-5">
                <div class="flex justify-between">
                    <div class="flex gap-3">
                        <span
                            class="bg-blue-50 text-blue-600 rounded-full w-9 h-9 flex items-center justify-center text-xs">BS</span>
                        <div>
                            <b class="text-sm">Agus Saputra</b>
                            <p class="text-[11px] muted">
                                Orang tua Bagas Saputra
                            </p>
                        </div>
                    </div>
                    <span class="badge bg-green-50 text-green-600 h-fit">● Terkirim</span>
                </div>
                <p class="text-xs muted mt-3">
                    Bagas tercatat Sakit. Terima kasih atas konfirmasi
                    dan surat yang telah dikirim.
                </p>
                <div
                    class="flex justify-between text-[10px] muted mt-3">
                    <span>WhatsApp • 0812-0000-0103 • 08.16</span><a class="text-blue-600" href="#">Lihat pesan</a>
                </div>
            </article>
            <article class="border-b py-5">
                <div class="flex justify-between">
                    <div class="flex gap-3">
                        <span
                            class="bg-blue-50 text-blue-600 rounded-full w-9 h-9 flex items-center justify-center text-xs">HS</span>
                        <div>
                            <b class="text-sm">Nurhayati</b>
                            <p class="text-[11px] muted">
                                Orang tua Hana Safitri
                            </p>
                        </div>
                    </div>
                    <span class="badge bg-green-50 text-green-600 h-fit">● Terkirim</span>
                </div>
                <p class="text-xs muted mt-3">
                    Hana tercatat Sakit pada pelajaran Matematika.
                    Semoga lekas pulih.
                </p>
                <div
                    class="flex justify-between text-[10px] muted mt-3">
                    <span>WhatsApp • 0812-0000-0108 • 08.16</span><a class="text-blue-600" href="#">Lihat pesan</a>
                </div>
            </article>
            <article class="py-5">
                <div class="flex justify-between">
                    <div class="flex gap-3">
                        <span
                            class="bg-blue-50 text-blue-600 rounded-full w-9 h-9 flex items-center justify-center text-xs">DR</span>
                        <div>
                            <b class="text-sm">Hendra Wijaya</b>
                            <p class="text-[11px] muted">
                                Orang tua Dimas Ramadhan
                            </p>
                        </div>
                    </div>
                    <span class="badge bg-red-50 text-red-600 h-fit">● Gagal</span>
                </div>
                <p class="text-xs muted mt-3">
                    Dimas tercatat Alpa. Mohon konfirmasi terkait
                    ketidakhadirannya hari ini.
                </p>
                <div
                    class="flex justify-between text-[10px] text-red-500 mt-3">
                    <span>Nomor WhatsApp tidak terdaftar • 08.16</span><a class="text-blue-600" href="#">Kirim ulang</a>
                </div>
            </article>
            <div class="flex justify-between text-xs muted mt-3">
                <span>Menampilkan 1–3 dari 3 data</span><span>‹　1　›</span>
            </div>
        </section>
        <section class="card mobile-stat p-5">
            <div class="flex justify-between">
                <div>
                    <h2 class="font-semibold">Buat pemberitahuan</h2>
                    <p class="text-xs muted mt-1">
                        Kirim informasi melalui WhatsApp
                    </p>
                </div>
                <span
                    class="bg-blue-50 text-blue-600 rounded-lg p-2 h-fit"><i class="bi bi-send"></i></span>
            </div>
            <form class="mt-5">

                <!-- Orang tua / wali penerima -->
                <label class="block text-xs font-semibold text-slate-700">
                    Orang tua / wali penerima
                    <select class="block mt-2 w-full card mobile-stat rounded-lg p-3 text-sm bg-white outline-none">
                        <option>Hendra Wijaya • Dimas Ramadhan</option>
                        <option>Agus Saputra • Bagas Saputra</option>
                        <option>Rudi Nugraha • Galih Nugraha</option>
                    </select>
                </label>

                <!-- Nomor WhatsApp -->
                <label class="block text-xs font-semibold text-slate-700 mt-4">
                    Nomor WhatsApp
                    <div class="relative mt-2">
                        <input
                            type="text"
                            value="0812-0000-0105"
                            readonly
                            class="block w-full card mobile-stat rounded-lg p-3 pr-10 text-sm outline-none text-slate-600">

                        <i class="bi bi-telephone absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 text-base"></i>
                    </div>
                </label>

                <!-- Templat pesan -->
                <label class="block text-xs font-semibold text-slate-700 mt-4">
                    Templat pesan
                    <select class="block mt-2 w-full card mobile-stat rounded-lg p-3 text-sm bg-white outline-none">
                        <option>Pemberitahuan ketidakhadiran</option>
                        <option>Konfirmasi surat izin</option>
                        <option>Pemberitahuan kehadiran</option>
                    </select>
                </label>

                <!-- Pesan -->
                <label class="block text-xs font-semibold text-slate-700 mt-4">
                    Pesan
                    <textarea
                        rows="7"
                        class="block w-full card mobile-stat rounded-lg p-3 text-sm outline-none resize-none mt-2 text-slate-700">Yth. Bapak Hendra Wijaya, kami informasikan bahwa Dimas Ramadhan (VIII A) tercatat Alpa pada pelajaran Matematika, Jumat, 23 Oktober 2026. Mohon konfirmasi terkait ketidakhadirannya. Terima kasih.

Rina Nurhayati
SMP Negeri 8 Bandung</textarea>
                </label>

                <!-- Keterangan -->
                <p class="text-[10px] text-slate-500 mt-2">
                    Periksa isi pesan dan nomor tujuan sebelum mengirim.
                </p>

                <!-- Tombol kirim -->
                <button
                    type="button"
                    class="w-full bg-blue-600 text-white rounded-lg px-4 py-3 text-sm font-semibold mt-5">
                    <i class="bi bi-send mr-2"></i>Kirim pemberitahuan
                </button>

            </form>

        </section>
    </div>
    <footer class="text-[11px] text-slate-500 mt-8">
        SD Tangk il 02 • Seluruh nama dan kontak adalah data contoh.
    </footer>
</main>
@endsection