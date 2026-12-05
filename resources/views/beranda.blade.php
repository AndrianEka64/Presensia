@extends('layouts.master')
@section('beranda', 'active')
@section('content')
<div>
    <!-- Greeting -->
    <section class="flex items-start justify-between gap-4 mb-6 max-md:block">
        <div>
            <h1 class="text-[28px] max-md:text-[24px] font-bold tracking-tight">Selamat pagi, Ibu Rina</h1>
            <p class="muted text-sm mt-1.5">Pantau kehadiran dan siapkan kegiatan belajar hari ini.</p>
            <div class="mobile-semester text-xs text-blue-700 bg-blue-50 rounded-md px-2 py-2 mt-5"><i
                    class="bi bi-dot"></i> Semester ganjil &nbsp;·&nbsp; Wali Kelas 2</div>
        </div>
        <button
            class="desktop-input-btn bg-blue-600 hover:bg-blue-700 text-white rounded-lg px-4 py-3 text-sm font-medium whitespace-nowrap max-md:w-full max-md:mt-6"><i
                class="bi bi-plus-lg mr-2"></i>Input presensi</button>
    </section>
    <!-- Date -->
    <section class="date-row flex items-end justify-between gap-5 mb-6">
        <div>
            <label class="block text-xs font-semibold mb-2">Tanggal</label>
            <div
                class="date-field w-55.5 flex items-center justify-between bg-white border border-slate-200 rounded-lg px-3 py-2.5 text-sm text-slate-700">
                <span>23 Oktober 2026</span><i class="bi bi-calendar3 text-slate-500 text-base"></i>
            </div>
        </div>
        <div class="refresh-info text-[11px] muted pb-6"><i class="bi bi-arrow-repeat mr-1.5"></i> Diperbarui hari ini,
            08.16</div>
    </section>
    <button class="mobile-input-btn hidden bg-blue-600 hover:bg-blue-700 text-white rounded-lg px-4 py-3 text-sm font-medium w-full mb-5">
        <i class="bi bi-plus-lg mr-2"></i>Input presensi
    </button>
    <!-- Stats -->
    <section class="stats-grid grid grid-cols-4 gap-4 mb-6">
        <article class="card mobile-stat p-5">
            <div class="flex items-center justify-between mb-4"><span class="muted text-xs">Hadir hari ini</span><span
                    class="w-8 h-8 rounded-lg bg-green-50 text-green-600 flex items-center justify-center"><i
                        class="bi bi-person-check"></i></span></div>
            <div class="text-[32px] max-md:text-[29px] font-bold text-slate-900 leading-none">28</div>
            <p class="muted text-[11px] mt-4 max-md:hidden">87,5% dari 32 siswa</p>
        </article>
        <article class="card mobile-stat p-5">
            <div class="flex items-center justify-between mb-4"><span class="muted text-xs">Sakit</span><span
                    class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center"><i
                        class="bi bi-heart-pulse"></i></span></div>
            <div class="text-[32px] max-md:text-[29px] font-bold text-slate-900 leading-none">2</div>
            <p class="muted text-[11px] mt-4 max-md:hidden">Surat sakit terverifikasi</p>
        </article>
        <article class="card mobile-stat p-5">
            <div class="flex items-center justify-between mb-4"><span class="muted text-xs">Izin</span><span
                    class="w-8 h-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center"><i
                        class="bi bi-file-earmark-arrow-up"></i></span></div>
            <div class="text-[32px] max-md:text-[29px] font-bold text-slate-900 leading-none">1</div>
            <p class="muted text-[11px] mt-4 max-md:hidden">Keperluan keluarga</p>
        </article>
        <article class="card mobile-stat p-5">
            <div class="flex items-center justify-between mb-4"><span class="muted text-xs">Alpa</span><span
                    class="w-8 h-8 rounded-lg bg-red-50 text-red-500 flex items-center justify-center"><i
                        class="bi bi-person-x"></i></span></div>
            <div class="text-[32px] max-md:text-[29px] font-bold text-slate-900 leading-none">1</div>
            <p class="muted text-[11px] mt-4 max-md:hidden">Perlu tindak lanjut</p>
        </article>
    </section>
    <!-- Chart + schedule -->
    <section class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_315px] gap-6">
        <!-- Trend chart -->
        <article class="card chart-card p-6 max-md:p-4">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="font-medium text-base">Tren kehadiran</h2>
                    <p class="muted text-xs mt-1.5">19–23 Oktober 2026 • Jumlah siswa hadir</p>
                </div>
                <button
                    class="max-md:hidden border border-slate-200 rounded-lg px-3 py-2 text-xs font-medium flex items-center gap-2"><i
                        class="bi bi-chevron-down muted"></i> Minggu ini</button>
            </div>
            <div class="flex items-center justify-between mt-6">
                <div class="flex items-baseline gap-3"><strong class="text-[28px] max-md:text-[26px]">87,5%</strong><span
                        class="muted text-xs max-md:hidden">kehadiran hari ini</span></div>
                <span class="text-xs text-blue-700 bg-blue-50 rounded-md px-2 py-1.5 max-md:hidden"><i
                        class="bi bi-dot"></i> Kelas 2</span>
                <span class="text-[11px] text-blue-600 text-right md:hidden">Minggu ini<br>Kelas 2</span>
            </div>
            <!-- Chart is intentionally CSS-only for easy replacement with Laravel data later -->
            <div class="chart-area h-55 mt-7 flex">
                <div class="flex flex-col justify-between text-[10px] muted pr-3 py-0.5">
                    <span>32</span><span>24</span><span>16</span><span>8</span><span>0</span>
                </div>
                <div class="flex-1 flex items-end justify-around gap-3 border-b border-slate-100">
                    <div class="flex flex-col items-center justify-end h-full flex-1"><span
                            class="muted text-xs mb-2">29</span>
                        <div class="chart-bar" style="height:90.6%"></div>
                    </div>
                    <div class="flex flex-col items-center justify-end h-full flex-1"><span
                            class="muted text-xs mb-2">30</span>
                        <div class="chart-bar" style="height:93.75%"></div>
                    </div>
                    <div class="flex flex-col items-center justify-end h-full flex-1"><span
                            class="muted text-xs mb-2">28</span>
                        <div class="chart-bar" style="height:87.5%"></div>
                    </div>
                    <div class="flex flex-col items-center justify-end h-full flex-1"><span
                            class="muted text-xs mb-2">31</span>
                        <div class="chart-bar" style="height:96.8%"></div>
                    </div>
                    <div class="flex flex-col items-center justify-end h-full flex-1"><span
                            class="text-blue-600 text-xs font-medium mb-2">28</span>
                        <div class="chart-bar today" style="height:87.5%"></div>
                    </div>
                </div>
            </div>
            <div class="chart-labels flex ml-8 justify-around muted text-[10px] mt-3"><span>Sen, 19</span><span>Sel,
                    20</span><span>Rab, 21</span><span>Kam, 22</span><span class="text-blue-600 font-medium">Jum, 23</span>
            </div>
        </article>


        <!-- Schedule -->
        <article class="card schedule-card p-6">
            <div class="flex items-center justify-between">
                <h2 class="font-medium text-base">Jadwal Pelajaran</h2><i class="bi bi-calendar3 muted text-base"></i>
            </div>
            <p class="muted text-xs mt-1.5">Jumat, 23 Oktober 2026</p>
            <div class="schedule-active bg-blue-50 rounded-xl p-4 mt-5">
                <div class="flex items-center justify-between text-[11px] text-blue-700 font-medium">
                    <span>08.00–09.20</span><span class="bg-green-50 text-green-700 rounded-md px-2 py-1"><i
                            class="bi bi-dot"></i> Selesai</span>
                </div>
                <h3 class="text-base font-medium mt-3">Matematika</h3>
                <p class="muted text-xs mt-3">Kelas 2 • 32 siswa</p>
                <p class="text-green-600 text-[11px] mt-3"><i class="bi bi-check-circle mr-1"></i> Presensi tersimpan pukul
                    08.15</p>
            </div>
            <div class="mt-4 px-1">
                <div class="flex items-center justify-between text-[10px] muted">
                    <span>10.00–11.20</span><span>Berikutnya</span>
                </div>
                <h3 class="font-medium text-sm mt-2">Bahasa Indonesia</h3>
                <p class="muted text-xs mt-3">Kelas 2 • 32 siswa</p>
            </div>
            <button
                class="w-full border border-slate-200 rounded-lg py-2.5 mt-3 text-sm font-medium text-slate-700 hover:bg-slate-50"><i
                    class="bi bi-clipboard-check mr-2 muted"></i>Mulai presensi</button>
        </article>
    </section>
    <footer class="muted text-[11px] mt-7 max-md:mt-5">SD Tangkil 02 • Seluruh nama dan kontak adalah data contoh.
    </footer>
</div>
@endsection