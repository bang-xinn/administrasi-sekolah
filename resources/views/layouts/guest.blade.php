<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Administrasi Sekolah') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-ink-900 antialiased bg-canvas">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-canvas">
            <div class="flex items-center gap-2.5 mb-6">
                <div class="w-9 h-9 rounded-lg bg-paper border border-ash flex items-center justify-center shrink-0">
                    <span class="text-[10px] font-semibold text-ink-500">[LOGO]</span>
                </div>
                <span class="text-sm font-semibold text-ink-900">{{ config('app.name', 'Administrasi Sekolah') }}</span>
            </div>

            <div class="w-full sm:max-w-md px-6 py-6 bg-canvas border border-ash overflow-hidden sm:rounded-2xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
