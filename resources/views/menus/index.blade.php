@extends('layouts.app')

@section('title', 'Menu Kantin')
@section('header', 'Menu Kantin')

@section('content')
<div class="flex items-center justify-between gap-4 mb-5">
    <p class="text-sm text-zinc-400">Total {{ $menus->count() }} menu</p>
    <a href="{{ route('menus.create') }}" class="rounded-md bg-zinc-100 px-3.5 py-2 text-sm font-semibold text-zinc-950 hover:bg-white transition">
        Tambah Menu
    </a>
</div>

<div class="bg-zinc-900 rounded-lg border border-zinc-800 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-zinc-950/60 border-b border-zinc-800 text-[11px] font-mono uppercase tracking-wider text-zinc-400">
                <tr>
                    <th class="px-5 py-3.5 font-medium">Nama Menu</th>
                    <th class="px-5 py-3.5 font-medium w-40 text-center whitespace-nowrap">Kategori</th>
                    <th class="px-5 py-3.5 font-medium w-40 text-right whitespace-nowrap">Harga</th>
                    <th class="px-5 py-3.5 font-medium w-28 text-center whitespace-nowrap">Stok</th>
                    <th class="px-5 py-3.5 font-medium w-32 text-right whitespace-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                @forelse($menus as $menu)
                <tr class="hover:bg-zinc-800/40">
                    <td class="px-5 py-3.5 font-medium text-zinc-100">{{ $menu->nama_menu }}</td>
                    <td class="px-5 py-3.5 text-center whitespace-nowrap">
                        <span class="inline-block px-2 py-0.5 rounded border border-zinc-700 bg-zinc-950 text-[11px] font-mono uppercase tracking-wider text-zinc-300">
                            {{ $menu->kategori }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 font-mono tabular-nums text-zinc-200 text-right whitespace-nowrap">
                        Rp {{ number_format($menu->harga, 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-3.5 font-mono tabular-nums text-center whitespace-nowrap {{ $menu->stok === 0 ? 'text-red-400 font-semibold' : 'text-zinc-200' }}">
                        {{ $menu->stok }}
                    </td>
                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-3">
                            <a href="{{ route('menus.edit', $menu) }}" class="text-xs font-medium text-zinc-300 hover:text-white">
                                Edit
                            </a>
                            <form action="{{ route('menus.destroy', $menu) }}" method="POST"
                                data-confirm="Hapus menu {{ $menu->nama_menu }} secara permanen?"
                                data-confirm-title="Hapus Menu"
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
                    <td colspan="5" class="px-5 py-8 text-center text-zinc-500">Belum ada data menu kantin.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection