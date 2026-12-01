<aside id="sidebar" class="print:hidden fixed inset-y-0 left-0 z-40 w-60 bg-zinc-900 border-r border-zinc-800 flex flex-col transition-transform duration-150 -translate-x-full lg:translate-x-0">
    <div class="h-14 flex items-center justify-between px-4 border-b border-zinc-800">
        <div class="flex items-center gap-2.5">
            <span class="text-sm font-semibold tracking-tight text-zinc-100">BILLING WARNET</span>
        </div>
    </div>

    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-6">
        <div>
            <p class="px-2.5 mb-1.5 text-[10px] font-mono uppercase tracking-widest text-zinc-500">Operasional</p>
            <div class="space-y-0.5">
                <a href="{{ route('dashboard') }}" class="flex items-center justify-between px-2.5 py-2 rounded-md text-sm transition {{ request()->routeIs('dashboard') ? 'bg-zinc-800 text-zinc-100 font-medium' : 'text-zinc-400 hover:bg-zinc-800/60 hover:text-zinc-100' }}">
                    <span>Dashboard</span>
                </a>
                <a href="{{ Route::has('sessions.index') ? route('sessions.index') : '#' }}" class="flex items-center justify-between px-2.5 py-2 rounded-md text-sm transition {{ request()->routeIs('sessions.index', 'sessions.create', 'sessions.show') ? 'bg-zinc-800 text-zinc-100 font-medium' : 'text-zinc-400 hover:bg-zinc-800/60 hover:text-zinc-100' }}">
                    <span>Sesi Billing</span>
                </a>
                <a href="{{ Route::has('sessions.report') ? route('sessions.report') : '#' }}" class="flex items-center justify-between px-2.5 py-2 rounded-md text-sm transition {{ request()->routeIs('sessions.report') ? 'bg-zinc-800 text-zinc-100 font-medium' : 'text-zinc-400 hover:bg-zinc-800/60 hover:text-zinc-100' }}">
                    <span>Laporan</span>
                </a>
            </div>
        </div>

        @if(auth()->user()->role === 'admin')
        <div>
            <p class="px-2.5 mb-1.5 text-[10px] font-mono uppercase tracking-widest text-zinc-500">Data</p>
            <div class="space-y-0.5">
                <a href="{{ Route::has('pc-categories.index') ? route('pc-categories.index') : '#' }}" class="flex items-center justify-between px-2.5 py-2 rounded-md text-sm transition {{ request()->routeIs('pc-categories.*') ? 'bg-zinc-800 text-zinc-100 font-medium' : 'text-zinc-400 hover:bg-zinc-800/60 hover:text-zinc-100' }}">
                    <span>Kategori PC</span>
                </a>
                <a href="{{ Route::has('pcs.index') ? route('pcs.index') : '#' }}" class="flex items-center justify-between px-2.5 py-2 rounded-md text-sm transition {{ request()->routeIs('pcs.*') ? 'bg-zinc-800 text-zinc-100 font-medium' : 'text-zinc-400 hover:bg-zinc-800/60 hover:text-zinc-100' }}">
                    <span>Unit PC</span>
                </a>
                <a href="{{ Route::has('menus.index') ? route('menus.index') : '#' }}" class="flex items-center justify-between px-2.5 py-2 rounded-md text-sm transition {{ request()->routeIs('menus.*') ? 'bg-zinc-800 text-zinc-100 font-medium' : 'text-zinc-400 hover:bg-zinc-800/60 hover:text-zinc-100' }}">
                    <span>Menu Kantin</span>
                </a>
            </div>
        </div>
        @endif

        <div>
            <p class="px-2.5 mb-1.5 text-[10px] font-mono uppercase tracking-widest text-zinc-500">Sistem</p>
            <div class="space-y-0.5">
                <a href="{{ route('profile.show') }}" class="flex items-center justify-between px-2.5 py-2 rounded-md text-sm transition {{ request()->routeIs('profile.*') ? 'bg-zinc-800 text-zinc-100 font-medium' : 'text-zinc-400 hover:bg-zinc-800/60 hover:text-zinc-100' }}">
                    <span>Profil Akun</span>
                </a>
            </div>
        </div>
    </nav>

    <div class="p-3 border-t border-zinc-800">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full px-3 py-2 rounded-md border border-zinc-800 bg-zinc-950 text-xs font-medium text-zinc-300 hover:border-red-900/70 hover:bg-red-950/40 hover:text-red-300 transition cursor-pointer">
                Keluar
            </button>
        </form>
    </div>
</aside>