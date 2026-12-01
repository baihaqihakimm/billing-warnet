@extends('layouts.app')

@section('title', 'Profil Akun')
@section('header', 'Profil Akun')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 max-w-4xl">
    <div class="bg-zinc-900 rounded-lg border border-zinc-800 p-6">
        <div class="pb-4 mb-4 border-b border-zinc-800">
            <h2 class="text-sm font-semibold text-zinc-100">Informasi Akun</h2>
            <p class="text-xs text-zinc-400 mt-0.5">Detail operator yang sedang aktif.</p>
        </div>

        <dl class="divide-y divide-zinc-800 text-sm">
            <div class="py-3 flex items-center justify-between gap-4">
                <dt class="text-zinc-400">Nama</dt>
                <dd class="font-medium text-zinc-100">{{ $user->name }}</dd>
            </div>
            <div class="py-3 flex items-center justify-between gap-4">
                <dt class="text-zinc-400">Email</dt>
                <dd class="font-mono text-xs text-zinc-200">{{ $user->email }}</dd>
            </div>
            <div class="py-3 flex items-center justify-between gap-4">
                <dt class="text-zinc-400">Hak Akses</dt>
                <dd>
                    <span class="px-2 py-0.5 rounded border text-[11px] font-mono uppercase tracking-wider {{ $user->role === 'admin' ? 'bg-zinc-100 text-zinc-950 border-zinc-100 font-semibold' : 'bg-zinc-950 text-zinc-300 border-zinc-700' }}">
                        {{ $user->role }}
                    </span>
                </dd>
            </div>
        </dl>
    </div>

    <div class="bg-zinc-900 rounded-lg border border-zinc-800 p-6">
        <div class="pb-4 mb-4 border-b border-zinc-800">
            <h2 class="text-sm font-semibold text-zinc-100">Ubah Password</h2>
            <p class="text-xs text-zinc-400 mt-0.5">Minimal 6 karakter.</p>
        </div>

        <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="block text-xs font-medium text-zinc-300 mb-1.5">Password Saat Ini</label>
                <input type="password" id="current_password" name="current_password" required
                    class="w-full rounded-md bg-zinc-950 border border-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-zinc-500 focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-xs font-medium text-zinc-300 mb-1.5">Password Baru</label>
                <input type="password" id="password" name="password" required
                    class="w-full rounded-md bg-zinc-950 border border-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-zinc-500 focus:outline-none">
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-medium text-zinc-300 mb-1.5">Konfirmasi Password Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                    class="w-full rounded-md bg-zinc-950 border border-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-zinc-500 focus:outline-none">
            </div>

            <div class="pt-1">
                <button type="submit" class="rounded-md bg-zinc-100 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-white transition cursor-pointer">
                    Simpan Password
                </button>
            </div>
        </form>
    </div>
</div>
@endsection