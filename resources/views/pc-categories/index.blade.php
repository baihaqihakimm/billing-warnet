@extends('layouts.app')

@section('title', 'Kategori PC')
@section('header', 'Kategori PC')

@section('content')
<div class="flex items-center justify-between gap-4 mb-5">
    <p class="text-sm text-zinc-400">Total {{ $categories->count() }} kategori</p>
    <a href="{{ route('pc-categories.create') }}" class="rounded-md bg-zinc-100 px-3.5 py-2 text-sm font-semibold text-zinc-950 hover:bg-white transition">
        Tambah Kategori
    </a>
</div>

<div class="bg-zinc-900 rounded-lg border border-zinc-800 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-zinc-950/60 border-b border-zinc-800 text-[11px] font-mono uppercase tracking-wider text-zinc-400">
                <tr>
                    <th class="px-5 py-3.5 font-medium w-44 whitespace-nowrap">Kategori</th>
                    <th class="px-5 py-3.5 font-medium w-40 whitespace-nowrap">Tarif / Jam</th>
                    <th class="px-5 py-3.5 font-medium w-32 text-center whitespace-nowrap">Jumlah PC</th>
                    <th class="px-5 py-3.5 font-medium">Deskripsi</th>
                    <th class="px-5 py-3.5 font-medium w-32 text-right whitespace-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                @forelse($categories as $category)
                <tr class="hover:bg-zinc-800/40">
                    <td class="px-5 py-3.5 font-medium text-zinc-100 whitespace-nowrap">{{ $category->nama_kategori }}</td>
                    <td class="px-5 py-3.5 font-mono tabular-nums text-zinc-200 whitespace-nowrap">
                        Rp {{ number_format($category->tarif_per_jam, 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-3.5 font-mono tabular-nums text-zinc-300 text-center whitespace-nowrap">{{ $category->pcs_count }}</td>
                    <td class="px-5 py-3.5 text-zinc-400">{{ $category->deskripsi ?? '-' }}</td>
                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-3">
                            <a href="{{ route('pc-categories.edit', $category) }}" class="text-xs font-medium text-zinc-300 hover:text-white">
                                Edit
                            </a>
                            <form action="{{ route('pc-categories.destroy', $category) }}" method="POST"
                                data-confirm="Hapus kategori {{ $category->nama_kategori }} secara permanen?"
                                data-confirm-title="Hapus Kategori"
                                data-confirm-button="Hapus">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-medium text-red-400 hover:text-red-300 cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-8 text-center text-zinc-500">Belum ada data kategori PC.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection