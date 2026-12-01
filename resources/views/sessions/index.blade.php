@extends('layouts.app')

@section('title', 'Sesi Billing')
@section('header', 'Sesi Billing')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-5">
    <div class="inline-flex rounded-md border border-zinc-800 bg-zinc-900 p-1 text-xs">
        <a href="{{ route('sessions.index') }}"
            class="px-3 py-1.5 rounded transition {{ !$status ? 'bg-zinc-800 text-zinc-100 font-medium' : 'text-zinc-400 hover:text-zinc-200' }}">
            Semua
        </a>
        <a href="{{ route('sessions.index', ['status' => 'aktif']) }}"
            class="px-3 py-1.5 rounded transition {{ $status === 'aktif' ? 'bg-zinc-800 text-zinc-100 font-medium' : 'text-zinc-400 hover:text-zinc-200' }}">
            Aktif
        </a>
        <a href="{{ route('sessions.index', ['status' => 'selesai']) }}"
            class="px-3 py-1.5 rounded transition {{ $status === 'selesai' ? 'bg-zinc-800 text-zinc-100 font-medium' : 'text-zinc-400 hover:text-zinc-200' }}">
            Selesai
        </a>
    </div>

    <a href="{{ route('sessions.create') }}" class="rounded-md bg-zinc-100 px-3.5 py-2 text-sm font-semibold text-zinc-950 hover:bg-white transition">
        Mulai Sesi Baru
    </a>
</div>

<div class="bg-zinc-900 rounded-lg border border-zinc-800 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-zinc-950/60 border-b border-zinc-800 text-[11px] font-mono uppercase tracking-wider text-zinc-400">
                <tr>
                    <th class="px-5 py-3.5 font-medium w-28 whitespace-nowrap">PC</th>
                    <th class="px-5 py-3.5 font-medium whitespace-nowrap">Pelanggan</th>
                    <th class="px-5 py-3.5 font-medium w-44 whitespace-nowrap">Waktu Mulai</th>
                    <th class="px-5 py-3.5 font-medium w-28 text-center whitespace-nowrap">Durasi</th>
                    <th class="px-5 py-3.5 font-medium w-36 text-right whitespace-nowrap">Kantin</th>
                    <th class="px-5 py-3.5 font-medium w-36 text-right whitespace-nowrap">Total Bayar</th>
                    <th class="px-5 py-3.5 font-medium w-28 text-center whitespace-nowrap">Status</th>
                    <th class="px-5 py-3.5 font-medium w-24 text-right whitespace-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                @forelse($sessions as $session)
                <tr class="hover:bg-zinc-800/40">
                    <td class="px-5 py-3.5 whitespace-nowrap">
                        <p class="font-mono font-medium text-zinc-100">{{ $session->pc->kode_pc }}</p>
                        <p class="text-[11px] text-zinc-500">{{ $session->pc->category->nama_kategori }}</p>
                    </td>
                    <td class="px-5 py-3.5">
                        <p class="font-medium text-zinc-100">{{ $session->nama_pelanggan }}</p>
                        <p class="text-[11px] text-zinc-500">Op: {{ $session->user->name }}</p>
                    </td>
                    <td class="px-5 py-3.5 font-mono text-xs text-zinc-300 whitespace-nowrap">
                        {{ $session->waktu_mulai->format('d/m/Y H:i') }}
                    </td>
                    <td class="px-5 py-3.5 font-mono text-xs text-center whitespace-nowrap">
                        @if($session->status === 'aktif')
                            <span class="text-sky-300">Berjalan</span>
                        @else
                            <span class="text-zinc-300">{{ $session->durasi_menit }} mnt</span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 font-mono tabular-nums text-zinc-300 text-right whitespace-nowrap">
                        Rp {{ number_format($session->biaya_fnb, 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-3.5 font-mono tabular-nums text-zinc-100 text-right whitespace-nowrap">
                        @if($session->status === 'selesai')
                            Rp {{ number_format($session->total_bayar, 0, ',', '.') }}
                        @else
                            <span class="text-zinc-500">-</span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 text-center whitespace-nowrap">
                        @if($session->status === 'aktif')
                            <span class="inline-block px-2 py-0.5 rounded border text-[11px] font-mono uppercase tracking-wider bg-sky-950/60 text-sky-300 border-sky-800/80">
                                aktif
                            </span>
                        @else
                            <span class="inline-block px-2 py-0.5 rounded border text-[11px] font-mono uppercase tracking-wider bg-zinc-950 text-zinc-400 border-zinc-700">
                                selesai
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                        <a href="{{ route('sessions.show', $session) }}" class="text-xs font-medium text-zinc-200 hover:text-white">
                            {{ $session->status === 'aktif' ? 'Kelola' : 'Detail' }}
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-5 py-8 text-center text-zinc-500">Belum ada transaksi sesi billing.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($sessions->hasPages())
<div class="flex items-center justify-between gap-4 mt-4 text-xs text-zinc-400">
    <p>Halaman {{ $sessions->currentPage() }} dari {{ $sessions->lastPage() }}</p>
    <div class="inline-flex items-center gap-2">
        @if($sessions->onFirstPage())
            <span class="px-3 py-1.5 rounded-md border border-zinc-800 text-zinc-600 cursor-not-allowed">Sebelumnya</span>
        @else
            <a href="{{ $sessions->previousPageUrl() }}" class="px-3 py-1.5 rounded-md border border-zinc-800 bg-zinc-900 text-zinc-200 hover:bg-zinc-800 transition">Sebelumnya</a>
        @endif

        @if($sessions->hasMorePages())
            <a href="{{ $sessions->nextPageUrl() }}" class="px-3 py-1.5 rounded-md border border-zinc-800 bg-zinc-900 text-zinc-200 hover:bg-zinc-800 transition">Berikutnya</a>
        @else
            <span class="px-3 py-1.5 rounded-md border border-zinc-800 text-zinc-600 cursor-not-allowed">Berikutnya</span>
        @endif
    </div>
</div>
@endif
@endsection