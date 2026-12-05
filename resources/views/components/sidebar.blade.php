<aside id="sidebar" class="sidebar fixed top-0 left-0 bottom-0 flex flex-col px-4.5 py-6 overflow-y-auto">
    <div class="flex items-center gap-3 px-1 mb-7">
        <div class="h-9 w-9 rounded-xl bg-blue-600 flex items-center justify-center text-white text-lg"><i
                class="bi bi-journal-check"></i></div>
        <span class="text-white text-[23px] font-bold tracking-tight">Presensia</span>
    </div>

    <div class="desktop-schoolbox border border-slate-700 rounded-lg px-3 py-3 mb-5">
        <div class="text-white text-xs font-semibold">SD Tangkil 02</div>
        <div class="text-[11px] mt-1">Tahun ajaran 2026/2027</div>
    </div>
    <div class="mobile-school text-[11px] px-1 mb-5">SD Tangkil 02 &nbsp;·&nbsp; 2026/2027</div>
    <div class="text-[10px] uppercase tracking-wide px-1">Ruang kerja</div>
    <nav class="space-y-1">
        <a href="/" class="nav-item @yield('beranda')"><i class="bi bi-grid text-lg"></i><span>Beranda</span></a>
        <a href="/presensi" class="nav-item @yield('presensi')"><i class="bi bi-clipboard-check text-lg"></i><span>Presensi Siswa</span></a>
        <a href="/datasiswa" class="nav-item @yield('siswa')"><i class="bi bi-people text-lg"></i><span>Data Siswa</span></a>
        <a href="/pemberitahuan" class="nav-item @yield('pemberitahuan')"><i class="bi bi-chat-square-text text-lg"></i><span>Pemberitahuan OrangTua</span></a>
        <a href="/izin" class="nav-item @yield('izin')"><i class="bi bi-file-earmark-arrow-up text-lg"></i><span>Surat Izin</span></a>
        <a href="/laporan" class="nav-item @yield('laporan')"><i class="bi bi-bar-chart-line text-lg"></i><span>Laporan Absensi</span></a>
    </nav>
    <div class="mt-5 border-t border-slate-700 pt-4 text-[11px] leading-relaxed">
        Presensi Lebih Mudah, Informasi Lebih Cepat.<br><br>
        <span class="text-slate-500">Presensia © 2026 • Data contoh</span>
    </div>
</aside>