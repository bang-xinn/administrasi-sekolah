<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Masuk - {{ config('app.name', 'Administrasi Sekolah') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-canvas min-h-screen flex items-center justify-center p-4">
    <div class="w-[380px] max-w-full bg-canvas border border-ash rounded-2xl p-8">
        {{-- Header: Logo Placeholder, School Name, Subtitle --}}
        <div class="text-center mb-6">
            <div class="w-12 h-12 rounded-lg bg-paper border border-ash flex items-center justify-center mx-auto mb-3">
                <span class="text-[10px] font-semibold text-ink-500">[LOGO]</span>
            </div>
            <h1 class="text-lg font-semibold text-ink-900 leading-tight">
                {{ config('app.name', 'Administrasi Sekolah') }}
            </h1>
            <p class="text-sm text-ink-600 mt-1">
                Administrasi TK & SD
            </p>
        </div>

        {{-- Session Status --}}
        @if (session('status'))
            <div class="mb-4 p-3 rounded-lg border border-blue-200 bg-blue-50 text-sm text-blue-800">
                {{ session('status') }}
            </div>
        @endif

        {{-- Form Login --}}
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            {{-- Email Field --}}
            <x-form-input
                name="email"
                label="Email"
                type="email"
                :value="old('email')"
                placeholder="nama@sekolah.test"
                required
                autofocus
            />

            {{-- Kata Sandi Field --}}
            <x-form-input
                name="password"
                label="Kata sandi"
                type="password"
                placeholder="Masukkan kata sandi"
                required
            />

            {{-- Remember Me & Forgot Password (optional) --}}
            <div class="flex items-center justify-between text-sm text-ink-600 pt-1">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                        class="rounded border-pebble text-electric focus:ring-2 focus:ring-electric"
                    >
                    <span class="ms-2">Ingat saya</span>
                </label>
            </div>

            {{-- Submit Button --}}
            <div class="pt-2">
                <x-button
                    type="submit"
                    variant="primary"
                    class="w-full"
                >
                    Masuk
                </x-button>
            </div>
        </form>
    </div>
</body>
</html>
