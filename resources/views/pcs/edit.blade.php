@extends('layouts.app')

@section('title', 'Edit Unit PC')
@section('header', 'Edit Unit PC')

@section('content')
<div class="max-w-xl bg-zinc-900 rounded-lg border border-zinc-800 p-6">
    <form action="{{ route('pcs.update', $pc) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="kode_pc" class="block text-xs font-medium text-zinc-300 mb-1.5">Kode PC</label>
            <input type="text" id="kode_pc" name="kode_pc" value="{{ old('kode_pc', $pc->kode_pc) }}" required
                class="w-full rounded-md bg-zinc-950 border border-zinc-800 px-3 py-2 text-sm font-mono text-zinc-100 focus:border-zinc-500 focus:outline-none">
        </div>

        <div>
            <label for="pc_category_id" class="block text-xs font-medium text-zinc-300 mb-1.5">Kategori</label>
            <select id="pc_category_id" name="pc_category_id" required
                class="w-full rounded-md bg-zinc-950 border border-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-zinc-500 focus:outline-none">
                @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('pc_category_id', $pc->pc_category_id) == $category->id)>
                    {{ $category->nama_kategori }} — Rp {{ number_format($category->tarif_per_jam, 0, ',', '.') }}/jam
                </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="spesifikasi" class="block text-xs font-medium text-zinc-300 mb-1.5">Spesifikasi</label>
            <textarea id="spesifikasi" name="spesifikasi" rows="3"
                class="w-full rounded-md bg-zinc-950 border border-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-zinc-500 focus:outline-none">{{ old('spesifikasi', $pc->spesifikasi) }}</textarea>
        </div>

        <div>
            <label for="status" class="block text-xs font-medium text-zinc-300 mb-1.5">Status</label>
            @if($pc->status === 'digunakan')
                <input type="text" value="DIGUNAKAN (Sesi Aktif)" disabled
                    class="w-full rounded-md bg-zinc-950/60 border border-zinc-800 px-3 py-2 text-sm font-mono text-sky-300 cursor-not-allowed">
                <p class="text-xs text-zinc-500 mt-1">Status tidak dapat diubah secara manual selama sesi billing berjalan.</p>
            @else
                <select id="status" name="status" required
                    class="w-full rounded-md bg-zinc-950 border border-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-zinc-500 focus:outline-none">
                    <option value="tersedia" @selected(old('status', $pc->status) === 'tersedia')>Tersedia</option>
                    <option value="maintenance" @selected(old('status', $pc->status) === 'maintenance')>Maintenance</option>
                </select>
            @endif
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="rounded-md bg-zinc-100 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-white transition cursor-pointer">
                Simpan Perubahan
            </button>
            <a href="{{ route('pcs.index') }}" class="rounded-md border border-zinc-800 px-4 py-2 text-sm text-zinc-300 hover:bg-zinc-800 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection