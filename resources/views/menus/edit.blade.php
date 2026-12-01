@extends('layouts.app')

@section('title', 'Edit Menu Kantin')
@section('header', 'Edit Menu Kantin')

@section('content')
<div class="max-w-xl bg-zinc-900 rounded-lg border border-zinc-800 p-6">
    <form action="{{ route('menus.update', $menu) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="nama_menu" class="block text-xs font-medium text-zinc-300 mb-1.5">Nama Menu</label>
            <input type="text" id="nama_menu" name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu) }}" required
                class="w-full rounded-md bg-zinc-950 border border-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-zinc-500 focus:outline-none">
        </div>

        <div>
            <label for="kategori" class="block text-xs font-medium text-zinc-300 mb-1.5">Kategori</label>
            <select id="kategori" name="kategori" required
                class="w-full rounded-md bg-zinc-950 border border-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-zinc-500 focus:outline-none">
                <option value="makanan" @selected(old('kategori', $menu->kategori) === 'makanan')>Makanan</option>
                <option value="minuman" @selected(old('kategori', $menu->kategori) === 'minuman')>Minuman</option>
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="harga" class="block text-xs font-medium text-zinc-300 mb-1.5">Harga (Rp)</label>
                <input type="number" id="harga" name="harga" value="{{ old('harga', $menu->harga) }}" min="500" step="500" required
                    class="w-full rounded-md bg-zinc-950 border border-zinc-800 px-3 py-2 text-sm font-mono text-zinc-100 focus:border-zinc-500 focus:outline-none">
            </div>

            <div>
                <label for="stok" class="block text-xs font-medium text-zinc-300 mb-1.5">Stok</label>
                <input type="number" id="stok" name="stok" value="{{ old('stok', $menu->stok) }}" min="0" required
                    class="w-full rounded-md bg-zinc-950 border border-zinc-800 px-3 py-2 text-sm font-mono text-zinc-100 focus:border-zinc-500 focus:outline-none">
            </div>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="rounded-md bg-zinc-100 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-white transition cursor-pointer">
                Simpan Perubahan
            </button>
            <a href="{{ route('menus.index') }}" class="rounded-md border border-zinc-800 px-4 py-2 text-sm text-zinc-300 hover:bg-zinc-800 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection