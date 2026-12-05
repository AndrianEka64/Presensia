<!-- Desktop top bar -->
<header class="desktop-topbar h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8">
    <div class="flex items-center gap-3 text-xs"><span class="muted">Ruang guru</span><i
            class="bi bi-chevron-right text-slate-400"></i><span class="font-medium text-slate-800">Beranda</span></div>
    <div class="flex items-center gap-5">
        <span class="desktop-semester text-xs text-blue-700 bg-blue-50 rounded-md px-3 py-1.5 font-medium"><i
                class="bi bi-dot"></i> Semester ganjil</span>
        <button class="relative text-slate-500 text-xl"><i class="bi bi-bell"></i><span
                class="absolute top-0 right-0 w-1.5 h-1.5 bg-blue-600 rounded-full"></span></button>
        <div class="h-8 border-l border-slate-200"></div>
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-blue-50 flex items-center justify-center text-blue-700 text-xs">RN</div>
            <div class="text-xs">
                <div class="font-semibold text-slate-900">Rina Nurhayati</div>
                <div class="muted mt-0.5">Wali Kelas 2</div>
            </div>
            <i class="bi bi-chevron-down text-slate-500 text-xs"></i>
        </div>
    </div>
</header>
<!-- Mobile top bar -->
<header class="mobile-menu h-25 bg-white items-center justify-between px-5">
    <div class="flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-lg bg-blue-600 text-white flex items-center justify-center"><i
                class="bi bi-journal-check"></i></div>
        <span class="font-bold text-xl tracking-tight">Presensia</span>
    </div>
    <div class="flex items-center gap-3 text-slate-500 text-xl">
        <button aria-label="Notifikasi" class="relative"><i class="bi bi-bell"></i><span
                class="absolute top-0 right-0 w-1.5 h-1.5 bg-blue-600 rounded-full"></span></button>
        <button aria-label="Buka menu" onclick="toggleSidebar()"><i class="bi bi-list text-2xl"></i></button>
    </div>
</header>