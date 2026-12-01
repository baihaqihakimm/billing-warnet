@extends('layouts.app')

@section('title', 'Tambah Kategori PC')
@section('header', 'Tambah Kategori PC')

@section('content')
<div class="max-w-xl bg-zinc-900 rounded-lg border border-zinc-800 p-6">
    <form action="{{ route('pc-categories.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label for="nama_kategori" class="block text-xs font-medium text-zinc-300 mb-1.5">Nama Kategori</label>
            <input type="text" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori') }}" required
                placeholder="Contoh: Reguler, Gaming, VIP"
                class="w-full rounded-md bg-zinc-950 border border-zinc-800 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-600 focus:border-zinc-500 focus:outline-none">
        </div>

        <div>
            <label for="tarif_per_jam" class="block text-xs font-medium text-zinc-300 mb-1.5">Tarif per Jam (Rp)</label>
            <input type="number" id="tarif_per_jam" name="tarif_per_jam" value="{{ old('tarif_per_jam') }}" min="1000" step="500" required
                placeholder="5000"
                class="w-full rounded-md bg-zinc-950 border border-zinc-800 px-3 py-2 text-sm font-mono text-zinc-100 placeholder-zinc-600 focus:border-zinc-500 focus:outline-none">
        </div>

        <div>
            <label for="deskripsi" class="block text-xs font-medium text-zinc-300 mb-1.5">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="3"
                class="w-full rounded-md bg-zinc-950 border border-zinc-800 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-600 focus:border-zinc-500 focus:outline-none">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="rounded-md bg-zinc-100 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-white transition cursor-pointer">
                Simpan
            </button>
            <a href="{{ route('pc-categories.index') }}" class="rounded-md border border-zinc-800 px-4 py-2 text-sm text-zinc-300 hover:bg-zinc-800 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection