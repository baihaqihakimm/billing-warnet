@extends('layouts.app')

@section('title', 'Laporan Pendapatan')
@section('header', 'Laporan Pendapatan')

@section('content')
<div class="print:hidden bg-zinc-900 rounded-lg border border-zinc-800 p-4 mb-6">
    <form action="{{ route('sessions.report') }}" method="GET" class="flex flex-wrap items-end gap-4">
        <div>
            <label for="start_date" class="block text-xs font-medium text-zinc-400 mb-1.5">Dari Tanggal</label>
            <input type="date" id="start_date" name="start_date" value="{{ $startDate }}"
                class="rounded-md bg-zinc-950 border border-zinc-800 px-3 py-2 text-sm font-mono text-zinc-100 focus:border-zinc-500 focus:outline-none">
        </div>

        <div>
            <label for="end_date" class="block text-xs font-medium text-zinc-400 mb-1.5">Sampai Tanggal</label>
            <input type="date" id="end_date" name="end_date" value="{{ $endDate }}"
                class="rounded-md bg-zinc-950 border border-zinc-800 px-3 py-2 text-sm font-mono text-zinc-100 focus:border-zinc-500 focus:outline-none">
        </div>

        <div class="flex items-center gap-2">
            <button type="submit" class="rounded-md bg-zinc-100 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-white transition cursor-pointer">
                Terapkan
            </button>
            <a href="{{ route('sessions.report') }}" class="rounded-md border border-zinc-800 px-3.5 py-2 text-sm text-zinc-300 hover:bg-zinc-800 transition">
                Reset
            </a>
        </div>

        <div class="ml-auto">
            <button type="button" onclick="window.print()" class="rounded-md border border-zinc-700 bg-zinc-950 px-3.5 py-2 text-sm font-medium text-zinc-200 hover:bg-zinc-800 transition cursor-pointer">
                Cetak Laporan
            </button>
        </div>
    </form>
</div>

<div class="hidden print:block mb-4 border-b border-black pb-2">
    <h1 class="text-base font-bold text-black">LAPORAN PENDAPATAN BILLING WARNET</h1>
    <p class="text-xs text-black mt-0.5">
        Periode: {{ \Illuminate\Support\Carbon::parse($startDate)->format('d/m/Y') }} — {{ \Illuminate\Support\Carbon::parse($endDate)->format('d/m/Y') }}
    </p>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6 print:grid-cols-4 print:gap-2 print:mb-4">
    <div class="bg-zinc-900 rounded-lg border border-zinc-800 p-4 print:bg-white print:border-zinc-400 print:p-2.5 print:rounded">
        <p class="text-[11px] font-mono uppercase tracking-wider text-zinc-400 print:text-zinc-600 print:text-[10px]">Total Sesi</p>
        <p class="text-2xl font-mono font-semibold tabular-nums text-zinc-100 print:text-black print:text-base mt-1">{{ $summary['total_sesi'] }}</p>
    </div>

    <div class="bg-zinc-900 rounded-lg border border-zinc-800 p-4 print:bg-white print:border-zinc-400 print:p-2.5 print:rounded">
        <p class="text-[11px] font-mono uppercase tracking-wider text-zinc-400 print:text-zinc-600 print:text-[10px]">Pendapatan PC</p>
        <p class="text-2xl font-mono font-semibold tabular-nums text-zinc-100 print:text-black print:text-base mt-1">
            Rp {{ number_format($summary['total_pc'], 0, ',', '.') }}
        </p>
    </div>

    <div class="bg-zinc-900 rounded-lg border border-zinc-800 p-4 print:bg-white print:border-zinc-400 print:p-2.5 print:rounded">
        <p class="text-[11px] font-mono uppercase tracking-wider text-zinc-400 print:text-zinc-600 print:text-[10px]">Pendapatan Kantin</p>
        <p class="text-2xl font-mono font-semibold tabular-nums text-zinc-100 print:text-black print:text-base mt-1">
            Rp {{ number_format($summary['total_fnb'], 0, ',', '.') }}
        </p>
    </div>

    <div class="bg-zinc-900 rounded-lg border border-zinc-800 p-4 print:bg-white print:border-zinc-400 print:p-2.5 print:rounded">
        <p class="text-[11px] font-mono uppercase tracking-wider text-zinc-400 print:text-zinc-600 print:text-[10px]">Grand Total</p>
        <p class="text-2xl font-mono font-semibold tabular-nums text-emerald-300 print:text-black print:text-base mt-1">
            Rp {{ number_format($summary['grand_total'], 0, ',', '.') }}
        </p>
    </div>
</div>

<div class="bg-zinc-900 rounded-lg border border-zinc-800 overflow-hidden print:overflow-visible print:bg-white print:border-zinc-400 print:rounded">
    <div class="overflow-x-auto print:overflow-visible">
        <table class="w-full text-sm text-left print:text-xs">
            <thead class="bg-zinc-950/60 border-b border-zinc-800 text-[11px] font-mono uppercase tracking-wider text-zinc-400 print:bg-zinc-100 print:border-zinc-400 print:text-black print:text-[10px]">
                <tr>
                    <th class="px-5 py-3.5 font-medium w-40 whitespace-nowrap print:w-auto print:px-2 print:py-2">Waktu Selesai</th>
                    <th class="px-5 py-3.5 font-medium w-28 whitespace-nowrap print:w-auto print:px-2 print:py-2">PC</th>
                    <th class="px-5 py-3.5 font-medium whitespace-nowrap print:w-auto print:px-2 print:py-2">Pelanggan</th>
                    <th class="px-5 py-3.5 font-medium w-24 text-center whitespace-nowrap print:w-auto print:px-2 print:py-2">Durasi</th>
                    <th class="px-5 py-3.5 font-medium w-36 text-right whitespace-nowrap print:w-auto print:px-2 print:py-2">Biaya PC</th>
                    <th class="px-5 py-3.5 font-medium w-36 text-right whitespace-nowrap print:w-auto print:px-2 print:py-2">Kantin</th>
                    <th class="px-5 py-3.5 font-medium w-36 text-right whitespace-nowrap print:w-auto print:px-2 print:py-2">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800 print:divide-zinc-300">
                @forelse($sessions as $session)
                <tr class="hover:bg-zinc-800/40 print:hover:bg-transparent">
                    <td class="px-5 py-3.5 font-mono text-xs text-zinc-300 print:text-black print:text-[11px] whitespace-nowrap print:px-2 print:py-2">
                        {{ $session->waktu_selesai->format('d/m/Y H:i') }}
                    </td>
                    <td class="px-5 py-3.5 whitespace-nowrap print:px-2 print:py-2">
                        <a href="{{ route('sessions.show', $session) }}" class="font-mono font-medium text-zinc-100 hover:underline print:text-black print:no-underline">
                            {{ $session->pc->kode_pc }}
                        </a>
                        <p class="text-[11px] text-zinc-500 print:text-zinc-600 print:text-[10px]">{{ $session->pc->category->nama_kategori }}</p>
                    </td>
                    <td class="px-5 py-3.5 print:px-2 print:py-2">
                        <p class="font-medium text-zinc-100 print:text-black">{{ $session->nama_pelanggan }}</p>
                        <p class="text-[11px] text-zinc-500 print:text-zinc-600 print:text-[10px]">Op: {{ $session->user->name }}</p>
                    </td>
                    <td class="px-5 py-3.5 font-mono text-xs text-zinc-300 print:text-black print:text-[11px] text-center whitespace-nowrap print:px-2 print:py-2">
                        {{ $session->durasi_menit }} mnt
                    </td>
                    <td class="px-5 py-3.5 font-mono tabular-nums text-zinc-300 print:text-black print:text-[11px] text-right whitespace-nowrap print:px-2 print:py-2">
                        Rp {{ number_format($session->biaya_pc, 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-3.5 font-mono tabular-nums text-zinc-300 print:text-black print:text-[11px] text-right whitespace-nowrap print:px-2 print:py-2">
                        Rp {{ number_format($session->biaya_fnb, 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-3.5 font-mono tabular-nums font-medium text-zinc-100 print:text-black print:text-[11px] text-right whitespace-nowrap print:px-2 print:py-2">
                        Rp {{ number_format($session->total_bayar, 0, ',', '.') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-5 py-8 text-center text-zinc-500">
                        Tidak ada transaksi selesai pada rentang tanggal ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
            @if($sessions->isNotEmpty())
            <tfoot class="bg-zinc-950/60 border-t border-zinc-800 font-mono text-xs print:bg-zinc-100 print:border-zinc-400 print:text-[11px]">
                <tr>
                    <td colspan="4" class="px-5 py-3.5 font-semibold uppercase tracking-wider text-zinc-300 print:text-black print:px-2 print:py-2">
                        Total Periode
                    </td>
                    <td class="px-5 py-3.5 text-right font-semibold text-zinc-200 print:text-black whitespace-nowrap print:px-2 print:py-2">
                        Rp {{ number_format($summary['total_pc'], 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-3.5 text-right font-semibold text-zinc-200 print:text-black whitespace-nowrap print:px-2 print:py-2">
                        Rp {{ number_format($summary['total_fnb'], 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-3.5 text-right font-semibold text-emerald-300 print:text-black whitespace-nowrap print:px-2 print:py-2">
                        Rp {{ number_format($summary['grand_total'], 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection