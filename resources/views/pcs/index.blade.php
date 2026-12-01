@extends('layouts.app')

@section('title', 'Unit PC')
@section('header', 'Unit PC')

@section('content')
<div class="flex items-center justify-between gap-4 mb-5">
    <p class="text-sm text-zinc-400">Total {{ $pcs->count() }} unit</p>
    <a href="{{ route('pcs.create') }}" class="rounded-md bg-zinc-100 px-3.5 py-2 text-sm font-semibold text-zinc-950 hover:bg-white transition">
        Tambah Unit PC
    </a>
</div>

<div class="bg-zinc-900 rounded-lg border border-zinc-800 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-zinc-950/60 border-b border-zinc-800 text-[11px] font-mono uppercase tracking-wider text-zinc-400">
                <tr>
                    <th class="px-5 py-3.5 font-medium w-28 whitespace-nowrap">Kode PC</th>
                    <th class="px-5 py-3.5 font-medium w-32 whitespace-nowrap">Kategori</th>
                    <th class="px-5 py-3.5 font-medium w-36 whitespace-nowrap">Tarif / Jam</th>
                    <th class="px-5 py-3.5 font-medium">Spesifikasi</th>
                    <th class="px-5 py-3.5 font-medium w-36 text-center whitespace-nowrap">Status</th>
                    <th class="px-5 py-3.5 font-medium w-32 text-right whitespace-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                @forelse($pcs as $pc)
                @php
                    $statusClasses = match ($pc->status) {
                        'tersedia' => 'bg-emerald-950/60 text-emerald-300 border-emerald-800/80',
                        'digunakan' => 'bg-sky-950/60 text-sky-300 border-sky-800/80',
                        'maintenance' => 'bg-amber-950/60 text-amber-300 border-amber-800/80',
                    };
                @endphp
                <tr class="hover:bg-zinc-800/40">
                    <td class="px-5 py-3.5 font-mono font-medium text-zinc-100 whitespace-nowrap">{{ $pc->kode_pc }}</td>
                    <td class="px-5 py-3.5 text-zinc-200 whitespace-nowrap">{{ $pc->category->nama_kategori }}</td>
                    <td class="px-5 py-3.5 font-mono tabular-nums text-zinc-300 whitespace-nowrap">
                        Rp {{ number_format($pc->category->tarif_per_jam, 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-3.5 text-zinc-400">{{ $pc->spesifikasi ?? '-' }}</td>
                    <td class="px-5 py-3.5 text-center whitespace-nowrap">
                        <span class="inline-block px-2 py-0.5 rounded border text-[11px] font-mono uppercase tracking-wider {{ $statusClasses }}">
                            {{ $pc->status }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-3">
                            <a href="{{ route('pcs.edit', $pc) }}" class="text-xs font-medium text-zinc-300 hover:text-white">
                                Edit
                            </a>
                            @if($pc->status !== 'digunakan')
                            <form action="{{ route('pcs.destroy', $pc) }}" method="POST"
                                data-confirm="Hapus unit {{ $pc->kode_pc }} secara permanen?"
                                data-confirm-title="Hapus Unit PC"
                                data-confirm-button="Hapus">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-medium text-red-400 hover:text-red-300 cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                            @else
                            <span class="text-xs text-zinc-600">Aktif</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-8 text-center text-zinc-500">Belum ada data unit PC.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection