<!DOCTYPE html>
<html lang="id" style="color-scheme: dark;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — {{ config('app.name', 'Billing Warnet') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-950 text-zinc-100 antialiased selection:bg-zinc-100 selection:text-zinc-950 print:bg-white print:text-black">
    <div class="min-h-screen flex">
        @include('partials.sidebar')

        <div class="flex-1 flex flex-col min-w-0 lg:pl-60 print:pl-0">
            <header class="print:hidden sticky top-0 z-20 h-14 bg-zinc-950/90 backdrop-blur border-b border-zinc-800 flex items-center justify-between px-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <button type="button" id="sidebar-toggle" class="lg:hidden p-1.5 rounded-md border border-zinc-800 text-zinc-400 hover:text-zinc-100 hover:bg-zinc-900 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="text-sm font-semibold tracking-tight text-zinc-100">@yield('header', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-3">
                    <span class="hidden sm:inline text-xs text-zinc-400">{{ auth()->user()->name }}</span>
                    <span class="px-2 py-0.5 rounded border text-[11px] font-mono uppercase tracking-wider {{ auth()->user()->role === 'admin' ? 'bg-zinc-100 text-zinc-950 border-zinc-100 font-semibold' : 'bg-zinc-900 text-zinc-300 border-zinc-700' }}">
                        {{ auth()->user()->role }}
                    </span>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 max-w-7xl w-full mx-auto print:p-0 print:max-w-none">
                @include('partials.alerts')
                @yield('content')
            </main>
        </div>
    </div>

    <div id="sidebar-backdrop" class="hidden fixed inset-0 z-30 bg-black/70 lg:hidden"></div>

    @include('partials.confirm-modal')

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.getElementById('sidebar-toggle');
            const backdrop = document.getElementById('sidebar-backdrop');

            const closeSidebar = () => {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            };

            if (toggle) {
                toggle.addEventListener('click', () => {
                    sidebar.classList.toggle('-translate-x-full');
                    backdrop.classList.toggle('hidden');
                });
            }

            if (backdrop) {
                backdrop.addEventListener('click', closeSidebar);
            }
        });
    </script>
    @stack('scripts')
</body>
</html>