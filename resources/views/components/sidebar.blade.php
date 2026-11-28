@php
    // Shared class strings keep the nav markup readable and the active/pending
    // treatment consistent across every group.
    $linkBase = 'flex items-center px-3 py-2.5 min-h-[44px] rounded-lg text-sm transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-electric focus-visible:ring-offset-1';
    $linkIdle = 'text-ink-900 hover:bg-ash';
    $linkActive = 'bg-sidebar-active-bg text-sidebar-active-text font-medium';
    $pending = 'flex items-center px-3 py-2.5 min-h-[44px] rounded-lg text-sm text-ink-400 cursor-not-allowed select-none';
    $groupLabel = 'text-xs font-medium text-ink-500';
    $groupToggle = 'w-full flex items-center justify-between gap-2 px-3 py-1.5 min-h-[44px] rounded-lg text-left transition-colors duration-200 hover:bg-ash focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-electric focus-visible:ring-offset-1';
@endphp

<aside
    id="app-sidebar"
    class="fixed inset-y-0 left-0 z-40 w-[240px] shrink-0 bg-paper border-r border-ash flex flex-col justify-between -translate-x-full lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 transition-transform duration-300 ease-out"
    :class="{ '!translate-x-0': sidebarOpen }"
>
    <div class="p-5 overflow-y-auto" data-lenis-prevent>
        {{-- Logo Placeholder & School Name --}}
        <div class="flex items-center space-x-3 pb-5 mb-5 border-b border-ash">
            <div class="w-9 h-9 rounded-lg bg-canvas border border-ash flex items-center justify-center shrink-0">
                <span class="text-[10px] font-semibold text-ink-500">[LOGO]</span>
            </div>
            <div class="overflow-hidden">
                <h2 class="text-sm font-semibold text-ink-900 truncate leading-tight">
                    {{ config('app.name', 'Administrasi Sekolah') }}
                </h2>
                <p class="text-xs text-ink-500">TK & SD</p>
            </div>
        </div>

        {{-- Nav Items --}}
        <nav class="space-y-4">
            {{-- Dashboard --}}
            <div>
                <a
                    href="{{ route('dashboard') }}"
                    @class([$linkBase, request()->routeIs('dashboard') ? $linkActive : $linkIdle])
                    @if (request()->routeIs('dashboard')) aria-current="page" @endif
                >
                    Dashboard
                </a>
            </div>

            {{-- Data master (static group: only four short items) --}}
            <div>
                <p class="px-3 mb-1.5 {{ $groupLabel }}">
                    Data Master
                </p>
                <div class="space-y-0.5">
                    <a
                        href="{{ route('tahun-ajaran.index') }}"
                        @class([$linkBase, request()->routeIs('tahun-ajaran.*') ? $linkActive : $linkIdle])
                        @if (request()->routeIs('tahun-ajaran.*')) aria-current="page" @endif
                    >
                        Tahun Ajaran
                    </a>
                    <a
                        href="{{ route('kelas.index') }}"
                        @class([$linkBase, request()->routeIs('kelas.*') ? $linkActive : $linkIdle])
                        @if (request()->routeIs('kelas.*')) aria-current="page" @endif
                    >
                        Kelas
                    </a>
                    <a
                        href="{{ route('siswa.index') }}"
                        @class([$linkBase, request()->routeIs('siswa.*') ? $linkActive : $linkIdle])
                        @if (request()->routeIs('siswa.*')) aria-current="page" @endif
                    >
                        Siswa
                    </a>
                    <a
                        href="{{ route('wali.index') }}"
                        @class([$linkBase, request()->routeIs('wali.*') ? $linkActive : $linkIdle])
                        @if (request()->routeIs('wali.*')) aria-current="page" @endif
                    >
                        Wali
                    </a>
                </div>
            </div>

            {{-- Menu TK (accordion) --}}
            <div x-data="{ open: false }">
                <button
                    type="button"
                    @click="open = !open"
                    :aria-expanded="open"
                    aria-controls="menu-tk"
                    class="{{ $groupToggle }}"
                >
                    <span class="{{ $groupLabel }}">Menu TK</span>
                    <svg
                        class="h-3.5 w-3.5 shrink-0 text-ink-500 transition-transform duration-300"
                        :class="open ? 'rotate-180' : ''"
                        fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <div
                    id="menu-tk"
                    x-cloak
                    class="grid pl-4 transition-all duration-300 ease-in-out"
                    :class="open ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'"
                >
                    <div class="overflow-hidden">
                        <div class="mt-1 space-y-0.5">
                            <a
                                href="{{ route('pendaftaran.create', ['jenjang' => 'TK']) }}"
                                @class([$linkBase, (request()->routeIs('pendaftaran.*') && request('jenjang') === 'TK') ? $linkActive : $linkIdle])
                                @if (request()->routeIs('pendaftaran.*') && request('jenjang') === 'TK') aria-current="page" @endif
                            >
                                Pendaftaran
                            </a>
                            <a
                                href="{{ route('naik-kelas.index', ['jenjang' => 'TK']) }}"
                                @class([$linkBase, (request()->routeIs('naik-kelas.*') && request('jenjang') === 'TK') ? $linkActive : $linkIdle])
                                @if (request()->routeIs('naik-kelas.*') && request('jenjang') === 'TK') aria-current="page" @endif
                            >
                                Naik Kelas
                            </a>
                            <span class="{{ $pending }}" title="Belum aktif">Sarana</span>
                            <span class="{{ $pending }}" title="Belum aktif">SPP &amp; Transportasi</span>
                            <span class="{{ $pending }}" title="Belum aktif">Pembayaran Wisuda</span>
                            <span class="{{ $pending }}" title="Belum aktif">Laporan</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Menu SD (accordion) --}}
            <div x-data="{ open: false }">
                <button
                    type="button"
                    @click="open = !open"
                    :aria-expanded="open"
                    aria-controls="menu-sd"
                    class="{{ $groupToggle }}"
                >
                    <span class="{{ $groupLabel }}">Menu SD</span>
                    <svg
                        class="h-3.5 w-3.5 shrink-0 text-ink-500 transition-transform duration-300"
                        :class="open ? 'rotate-180' : ''"
                        fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <div
                    id="menu-sd"
                    x-cloak
                    class="grid pl-4 transition-all duration-300 ease-in-out"
                    :class="open ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'"
                >
                    <div class="overflow-hidden">
                        <div class="mt-1 space-y-0.5">
                            <a
                                href="{{ route('pendaftaran.create', ['jenjang' => 'SD']) }}"
                                @class([$linkBase, (request()->routeIs('pendaftaran.*') && request('jenjang') === 'SD') ? $linkActive : $linkIdle])
                                @if (request()->routeIs('pendaftaran.*') && request('jenjang') === 'SD') aria-current="page" @endif
                            >
                                Pendaftaran
                            </a>
                            <a
                                href="{{ route('naik-kelas.index', ['jenjang' => 'SD']) }}"
                                @class([$linkBase, (request()->routeIs('naik-kelas.*') && request('jenjang') === 'SD') ? $linkActive : $linkIdle])
                                @if (request()->routeIs('naik-kelas.*') && request('jenjang') === 'SD') aria-current="page" @endif
                            >
                                Naik Kelas
                            </a>
                            <span class="{{ $pending }}" title="Belum aktif">Sarana</span>
                            <span class="{{ $pending }}" title="Belum aktif">SPP &amp; Transportasi</span>
                            <span class="{{ $pending }}" title="Belum aktif">Pembayaran Khatam</span>
                            <span class="{{ $pending }}" title="Belum aktif">Laporan</span>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </div>

    {{-- Footnote --}}
    <div class="p-5 border-t border-ash">
        <p class="text-xs leading-relaxed text-ink-500">
            Menu abu-abu menandai modul yang belum aktif.
        </p>
    </div>
</aside>
