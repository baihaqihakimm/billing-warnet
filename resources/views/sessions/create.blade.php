@extends('layouts.app')

@section('title', 'Mulai Sesi Billing')
@section('header', 'Mulai Sesi Billing')

@section('content')
<div class="max-w-xl bg-zinc-900 rounded-lg border border-zinc-800 p-6">
    @if($availablePcs->isEmpty())
        <p class="text-sm text-zinc-300">Semua unit PC sedang digunakan atau dalam status maintenance.</p>
        <div class="mt-4">
            <a href="{{ route('dashboard') }}" class="inline-block rounded-md border border-zinc-800 px-4 py-2 text-sm text-zinc-300 hover:bg-zinc-800 transition">
                Kembali ke Dashboard
            </a>
        </div>
    @else
        <form action="{{ route('sessions.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="pc_id" class="block text-xs font-medium text-zinc-300 mb-1.5">Unit PC Tersedia</label>
                <select id="pc_id" name="pc_id" required
                    class="w-full rounded-md bg-zinc-950 border border-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-zinc-500 focus:outline-none">
                    <option value="">Pilih unit PC</option>
                    @foreach($availablePcs as $pc)
                        <option value="{{ $pc->id }}" @selected(old('pc_id', $selectedPcId) == $pc->id)>
                            {{ $pc->kode_pc }} — {{ $pc->category->nama_kategori }} (Rp {{ number_format($pc->category->tarif_per_jam, 0, ',', '.') }}/jam)
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="nama_pelanggan" class="block text-xs font-medium text-zinc-300 mb-1.5">Nama Pelanggan</label>
                <input type="text" id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" required autofocus
                    placeholder="Contoh: Budi"
                    class="w-full rounded-md bg-zinc-950 border border-zinc-800 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-600 focus:border-zinc-500 focus:outline-none">
            </div>

            <div class="rounded-md bg-zinc-950 border border-zinc-800 px-3.5 py-2.5 text-xs text-zinc-400">
                Skema Open Billing: durasi dihitung mulai saat check-in dengan pembulatan ke atas per 1 jam (minimal 1 jam).
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-md bg-zinc-100 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-white transition cursor-pointer">
                    Mulai Sesi
                </button>
                <a href="{{ route('dashboard') }}" class="rounded-md border border-zinc-800 px-4 py-2 text-sm text-zinc-300 hover:bg-zinc-800 transition">
                    Batal
                </a>
            </div>
        </form>
    @endif
</div>
@endsection