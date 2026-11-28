@props(['title' => 'Dashboard'])

@php
    $taAktif = \App\Models\TahunAjaran::aktif()->first();
    $taLabel = $taAktif ? 'TA ' . $taAktif->tahun : 'TA Belum Diatur';
    $user = Auth::user();
    $userLabel = $user ? "{$user->name} · {$user->role}" : 'Tamu';
@endphp

<header class="h-[60px] bg-canvas border-b border-ash px-4 sm:px-6 lg:px-7 flex items-center justify-between gap-3 shrink-0 sticky top-0 z-20">
    {{-- Page Title + Mobile Menu Trigger --}}
    <div class="flex items-center gap-3 min-w-0">
        <button
            type="button"
            @click="sidebarOpen = true"
            :aria-expanded="sidebarOpen"
            aria-controls="app-sidebar"
            aria-label="Buka menu navigasi"
            class="lg:hidden inline-flex items-center justify-center w-11 h-11 -ml-1 rounded-lg text-ink-600 hover:bg-paper hover:text-ink-900 transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-electric"
        >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </button>

        <h1 class="text-base font-semibold text-ink-900 truncate">
            {{ $title }}
        </h1>
    </div>

    {{-- Right Side Chips & Actions --}}
    <div class="flex items-center gap-2 sm:gap-3">
        {{-- Academic Year Chip --}}
        <div class="hidden sm:block px-3 py-1 bg-paper border border-ash rounded-full text-xs font-medium text-ink-600 whitespace-nowrap">
            {{ $taLabel }}
        </div>

        {{-- User Chip --}}
        <div class="hidden md:block max-w-[200px] truncate px-3 py-1 bg-paper border border-ash rounded-full text-xs font-medium text-ink-600 whitespace-nowrap">
            {{ $userLabel }}
        </div>

        {{-- Logout Form --}}
        <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf
            <button
                type="submit"
                class="inline-flex items-center justify-center min-h-[44px] px-4 bg-canvas border border-ash hover:bg-paper hover:text-red-600 rounded-lg text-sm font-medium text-ink-900 transition-colors duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-electric"
                title="Keluar dari sistem"
            >
                Keluar
            </button>
        </form>
    </div>
</header>
