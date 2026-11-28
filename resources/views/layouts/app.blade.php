<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' - ' : '' }}{{ config('app.name', 'Administrasi Sekolah') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-canvas text-ink-900 min-h-screen">
    <div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" class="flex min-h-screen">
        {{-- Mobile backdrop: only exists below the lg breakpoint --}}
        <div
            x-show="sidebarOpen"
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-black/60 lg:hidden"
            style="display: none;"
            aria-hidden="true"
        ></div>

        {{-- Reusable Sidebar --}}
        <x-sidebar />

        {{-- Main Wrapper --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Reusable Topbar --}}
            <x-topbar :title="$title ?? 'Dashboard'" />

            {{-- Main Content Area --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-7 bg-canvas overflow-y-auto">
                {{-- Flash Message Notification --}}
                @if (session('success'))
                    <div class="mb-5 p-4 rounded-xl border border-green-200 bg-mint text-green-800 text-sm">
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 p-4 rounded-xl border border-red-200 bg-red-50 text-red-700 text-sm">
                        <div>{{ session('error') }}</div>
                    </div>
                @endif

                {{-- Page Content --}}
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
