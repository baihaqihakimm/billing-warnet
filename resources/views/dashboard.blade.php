@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-zinc-900 rounded-lg border border-zinc-800 p-4">
        <p class="text-[11px] font-mono uppercase tracking-wider text-zinc-400">PC Aktif</p>
        <p class="text-2xl font-mono font-semibold tabular-nums text-sky-300 mt-1">{{ $stats['aktif'] }}</p>
    </div>

    <div class="bg-zinc-900 rounded-lg border border-zinc-800 p-4">
        <p class="text-[11px] font-mono uppercase tracking-wider text-zinc-400">PC Tersedia</p>
        <p class="text-2xl font-mono font-semibold tabular-nums text-emerald-300 mt-1">{{ $stats['tersedia'] }}</p>
    </div>

    <div class="bg-zinc-900 rounded-lg border border-zinc-800 p-4">
        <p class="text-[11px] font-mono uppercase tracking-wider text-zinc-400">Maintenance</p>
        <p class="text-2xl font-mono font-semibold tabular-nums text-amber-300 mt-1">{{ $stats['maintenance'] }}</p>
    </div>

    <div class="bg-zinc-900 rounded-lg border border-zinc-800 p-4">
        <p class="text-[11px] font-mono uppercase tracking-wider text-zinc-400">Pendapatan Hari Ini</p>
        <p class="text-2xl font-mono font-semibold tabular-nums text-zinc-100 mt-1">
            Rp {{ number_format($stats['pendapatan_hari_ini'], 0, ',', '.') }}
        </p>
    </div>
</div>

<div class="flex items-center justify-between gap-4 mb-4">
    <h2 class="text-sm font-semibold text-zinc-100">Status Unit PC ({{ $pcs->count() }})</h2>
    <a href="{{ route('sessions.create') }}" class="rounded-md bg-zinc-100 px-3.5 py-2 text-sm font-semibold text-zinc-950 hover:bg-white transition">
        Mulai Sesi
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
    @forelse($pcs as $pc)
        @php
            $badgeClass = match ($pc->status) {
                'tersedia' => 'bg-emerald-950/60 text-emerald-300 border-emerald-800/80',
                'digunakan' => 'bg-sky-950/60 text-sky-300 border-sky-800/80',
                'maintenance' => 'bg-amber-950/60 text-amber-300 border-amber-800/80',
            };
            $borderClass = $pc->status === 'digunakan' ? 'border-sky-800/70' : 'border-zinc-800';
        @endphp

        <div class="bg-zinc-900 rounded-lg border {{ $borderClass }} p-4 flex flex-col justify-between gap-4">
            <div>
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p class="text-base font-mono font-semibold text-zinc-100">{{ $pc->kode_pc }}</p>
                        <p class="text-xs text-zinc-400 mt-0.5">
                            {{ $pc->category->nama_kategori }} · Rp {{ number_format($pc->category->tarif_per_jam, 0, ',', '.') }}/jam
                        </p>
                    </div>
                    <span class="px-2 py-0.5 rounded border text-[10px] font-mono uppercase tracking-wider {{ $badgeClass }}">
                        {{ $pc->status }}
                    </span>
                </div>

                @if($pc->status === 'digunakan' && $pc->activeSession)
                    <div class="mt-4 pt-3 border-t border-zinc-800 space-y-1.5 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-zinc-400">Pelanggan</span>
                            <span class="font-medium text-zinc-100 truncate">{{ $pc->activeSession->nama_pelanggan }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-zinc-400">Durasi</span>
                            <span class="font-mono tabular-nums text-sky-300 font-medium live-timer"
                                data-start="{{ $pc->activeSession->waktu_mulai->toIso8601String() }}">
                                00:00:00
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-zinc-400">Kantin</span>
                            <span class="font-mono tabular-nums text-zinc-200">
                                Rp {{ number_format($pc->activeSession->biaya_fnb, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                @else
                    <p class="mt-4 pt-3 border-t border-zinc-800 text-xs text-zinc-500 line-clamp-2">
                        {{ $pc->spesifikasi ?? 'Tidak ada catatan spesifikasi.' }}
                    </p>
                @endif
            </div>

            <div>
                @if($pc->status === 'digunakan' && $pc->activeSession)
                    <a href="{{ route('sessions.show', $pc->activeSession) }}"
                        class="block w-full text-center rounded-md bg-zinc-100 px-3 py-2 text-xs font-semibold text-zinc-950 hover:bg-white transition">
                        Kelola Sesi
                    </a>
                @elseif($pc->status === 'tersedia')
                    <a href="{{ route('sessions.create', ['pc_id' => $pc->id]) }}"
                        class="block w-full text-center rounded-md border border-zinc-700 bg-zinc-950 px-3 py-2 text-xs font-medium text-zinc-200 hover:bg-zinc-800 hover:text-white transition">
                        Check-in PC
                    </a>
                @else
                    <button type="button" disabled
                        class="w-full rounded-md border border-zinc-800 bg-zinc-950/50 px-3 py-2 text-xs font-medium text-zinc-600 cursor-not-allowed">
                        Tidak Tersedia
                    </button>
                @endif
            </div>
        </div>
    @empty
        <div class="col-span-full bg-zinc-900 rounded-lg border border-zinc-800 p-8 text-center text-sm text-zinc-500">
            Belum ada unit PC terdaftar.
        </div>
    @endforelse
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const timers = document.querySelectorAll('.live-timer');
        if (!timers.length) return;

        const pad = (n) => String(n).padStart(2, '0');

        const updateTimers = () => {
            const now = Date.now();
            timers.forEach((el) => {
                const start = Date.parse(el.dataset.start);
                if (Number.isNaN(start)) return;

                const diffSec = Math.max(0, Math.floor((now - start) / 1000));
                const hours = Math.floor(diffSec / 3600);
                const minutes = Math.floor((diffSec % 3600) / 60);
                const seconds = diffSec % 60;

                el.textContent = `${pad(hours)}:${pad(minutes)}:${pad(seconds)}`;
            });
        };

        updateTimers();
        setInterval(updateTimers, 1000);
    });
</script>
@endpush