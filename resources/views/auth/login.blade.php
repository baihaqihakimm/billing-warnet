<!DOCTYPE html>
<html lang="id" style="color-scheme: dark;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — {{ config('app.name', 'Billing Warnet') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-950 text-zinc-100 flex items-center justify-center p-4 antialiased">
    <div class="w-full max-w-sm">
        <div class="mb-6">
            <h1 class="text-xl font-semibold tracking-tight text-zinc-100">Billing Warnet</h1>
            <p class="text-sm text-zinc-400 mt-1">Masuk dengan akun admin atau petugas.</p>
        </div>

        <div class="bg-zinc-900 rounded-lg border border-zinc-800 p-6">
            @include('partials.alerts')

            <form action="{{ route('login.authenticate') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-medium text-zinc-300 mb-1.5">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                        placeholder="admin@warnet.test"
                        class="w-full rounded-md bg-zinc-950 border border-zinc-800 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-600 focus:border-zinc-500 focus:outline-none">
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium text-zinc-300 mb-1.5">Password</label>
                    <input type="password" id="password" name="password" required
                        placeholder="••••••••"
                        class="w-full rounded-md bg-zinc-950 border border-zinc-800 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-600 focus:border-zinc-500 focus:outline-none">
                </div>

                <div class="flex items-center pt-1">
                    <input type="checkbox" id="remember" name="remember"
                        class="h-4 w-4 rounded bg-zinc-950 border-zinc-700 accent-zinc-100">
                    <label for="remember" class="ml-2 text-xs text-zinc-400">Ingat saya</label>
                </div>

                <button type="submit" class="w-full rounded-md bg-zinc-100 px-4 py-2.5 text-sm font-semibold text-zinc-950 hover:bg-white transition cursor-pointer">
                    Masuk
                </button>
            </form>
        </div>
    </div>
</body>
</html>