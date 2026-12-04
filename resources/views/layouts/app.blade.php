<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SIMRS Arunika Medika, Rumah Sakit Arunika Medika">
    <meta name="color-scheme" content="light dark">
    <title>@yield('title', 'Dashboard') | SIMRS Arunika Medika</title>
    <script>
        if (localStorage.getItem('simrs-theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased transition-colors duration-300 dark:bg-slate-950 dark:text-slate-100">
@php
    $masterPermissions = [
        'poli.view', 'pasien.view', 'dokter.view', 'perawat.view',
        'spesialisasi.view', 'kamar.view', 'tempat_tidur.view', 'obat.view',
    ];
    $pengelolaanPermissions = ['users.view', 'roles.view'];

    $activeGroup = null;
    if (request()->routeIs([
        'poli.*', 'pasien.*', 'dokter.*', 'perawat.*',
        'spesialisasi.*', 'kamar.*', 'tempat_tidur.*', 'obat.*',
    ])) {
        $activeGroup = 'master';
    } elseif (request()->routeIs(['users.*', 'roles.*'])) {
        $activeGroup = 'pengelolaan';
    }
@endphp
<div x-data="{ sidebarOpen: false, openGroup: @js($activeGroup) }" class="min-h-screen">
    <div x-show="sidebarOpen" x-transition.opacity
         class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden" @click="sidebarOpen = false"></div>

    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col bg-[#17365C] text-white shadow-lg shadow-black/10 transition-transform duration-200 lg:translate-x-0">
        <div class="flex h-16 items-center gap-3 border-b border-white/10 px-5">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/15">
                <i data-lucide="hospital" class="h-5 w-5"></i>
            </span>
            <div class="min-w-0">
                <p class="text-base font-semibold leading-tight tracking-wide">{{ config('hospital.short_name') }}</p>
                <p class="truncate text-[10px] tracking-wide text-white/70">SIMRS · {{ config('hospital.name') }}</p>
            </div>
        </div>

        <nav class="flex-1 space-y-2 overflow-y-auto px-3 py-5">
            @can('dashboard.view')
                <div>
                    <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-widest text-blue-300">Utama</p>
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('dashboard') ? 'bg-white/15 font-semibold' : 'text-blue-100 hover:bg-white/10' }}">
                        <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
                        <span>Dashboard</span>
                    </a>
                </div>
            @endcan

            @if(auth()->user()->canAny($masterPermissions))
                <div>
                    <button type="button"
                            @click="openGroup = openGroup === 'master' ? null : 'master'"
                            :aria-expanded="openGroup === 'master' ? 'true' : 'false'"
                            aria-controls="sidebar-master"
                            class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition"
                            :class="openGroup === 'master' ? 'bg-white/10 font-semibold text-white' : 'text-blue-100 hover:bg-white/10'">
                        <i data-lucide="clipboard-list" class="h-4 w-4"></i>
                        <span class="flex-1 text-left">Master Data</span>
                        <span x-show="openGroup !== 'master'" class="flex items-center">
                            <i data-lucide="chevron-down" class="h-4 w-4"></i>
                        </span>
                        <span x-show="openGroup === 'master'" class="flex items-center">
                            <i data-lucide="chevron-up" class="h-4 w-4"></i>
                        </span>
                    </button>

                    <div id="sidebar-master"
                         class="grid transition-all duration-300 ease-in-out"
                         :class="openGroup === 'master' ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'"
                         :aria-hidden="openGroup !== 'master'">
                        <div class="overflow-hidden">
                            <div class="space-y-1 pb-1 pl-2 pt-1">
                                @can('poli.view')
                                    <a href="{{ route('poli.index') }}"
                                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('poli.*') ? 'bg-white/15 font-semibold' : 'text-blue-100 hover:bg-white/10' }}">
                                        <i data-lucide="building-2" class="h-4 w-4"></i>
                                        <span>Data Poli</span>
                                    </a>
                                @endcan

                                @can('pasien.view')
                                    <a href="{{ route('pasien.index') }}"
                                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('pasien.*') ? 'bg-white/15 font-semibold' : 'text-blue-100 hover:bg-white/10' }}">
                                        <i data-lucide="users" class="h-4 w-4"></i>
                                        <span>Data Pasien</span>
                                    </a>
                                @endcan

                                @can('dokter.view')
                                    <a href="{{ route('dokter.index') }}"
                                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('dokter.*') ? 'bg-white/15 font-semibold' : 'text-blue-100 hover:bg-white/10' }}">
                                        <i data-lucide="stethoscope" class="h-4 w-4"></i>
                                        <span>Data Dokter</span>
                                    </a>
                                @endcan

                                @can('perawat.view')
                                    <a href="{{ route('perawat.index') }}"
                                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('perawat.*') ? 'bg-white/15 font-semibold' : 'text-blue-100 hover:bg-white/10' }}">
                                        <i data-lucide="heart-pulse" class="h-4 w-4"></i>
                                        <span>Data Perawat</span>
                                    </a>
                                @endcan

                                @can('spesialisasi.view')
                                    <a href="{{ route('spesialisasi.index') }}"
                                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('spesialisasi.*') ? 'bg-white/15 font-semibold' : 'text-blue-100 hover:bg-white/10' }}">
                                        <i data-lucide="graduation-cap" class="h-4 w-4"></i>
                                        <span>Spesialisasi</span>
                                    </a>
                                @endcan

                                @can('kamar.view')
                                    <a href="{{ route('kamar.index') }}"
                                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('kamar.*') ? 'bg-white/15 font-semibold' : 'text-blue-100 hover:bg-white/10' }}">
                                        <i data-lucide="door-open" class="h-4 w-4"></i>
                                        <span>Data Kamar</span>
                                    </a>
                                @endcan

                                @can('tempat_tidur.view')
                                    <a href="{{ route('tempat_tidur.index') }}"
                                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('tempat_tidur.*') ? 'bg-white/15 font-semibold' : 'text-blue-100 hover:bg-white/10' }}">
                                        <i data-lucide="bed-double" class="h-4 w-4"></i>
                                        <span>Tempat Tidur</span>
                                    </a>
                                @endcan

                                @can('obat.view')
                                    <a href="{{ route('obat.index') }}"
                                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('obat.*') ? 'bg-white/15 font-semibold' : 'text-blue-100 hover:bg-white/10' }}">
                                        <i data-lucide="pill" class="h-4 w-4"></i>
                                        <span>Data Obat</span>
                                    </a>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if(auth()->user()->canAny($pengelolaanPermissions))
                <div>
                    <button type="button"
                            @click="openGroup = openGroup === 'pengelolaan' ? null : 'pengelolaan'"
                            :aria-expanded="openGroup === 'pengelolaan' ? 'true' : 'false'"
                            aria-controls="sidebar-pengelolaan"
                            class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition"
                            :class="openGroup === 'pengelolaan' ? 'bg-white/10 font-semibold text-white' : 'text-blue-100 hover:bg-white/10'">
                        <i data-lucide="user-cog" class="h-4 w-4"></i>
                        <span class="flex-1 text-left">Pengelolaan</span>
                        <span x-show="openGroup !== 'pengelolaan'" class="flex items-center">
                            <i data-lucide="chevron-down" class="h-4 w-4"></i>
                        </span>
                        <span x-show="openGroup === 'pengelolaan'" class="flex items-center">
                            <i data-lucide="chevron-up" class="h-4 w-4"></i>
                        </span>
                    </button>

                    <div id="sidebar-pengelolaan"
                         class="grid transition-all duration-300 ease-in-out"
                         :class="openGroup === 'pengelolaan' ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'"
                         :aria-hidden="openGroup !== 'pengelolaan'">
                        <div class="overflow-hidden">
                            <div class="space-y-1 pb-1 pl-2 pt-1">
                                @can('users.view')
                                    <a href="{{ route('users.index') }}"
                                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('users.*') ? 'bg-white/15 font-semibold' : 'text-blue-100 hover:bg-white/10' }}">
                                        <i data-lucide="user-cog" class="h-4 w-4"></i>
                                        <span>Pengguna</span>
                                    </a>
                                @endcan

                                @can('roles.view')
                                    <a href="{{ route('roles.index') }}"
                                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition {{ request()->routeIs('roles.*') ? 'bg-white/15 font-semibold' : 'text-blue-100 hover:bg-white/10' }}">
                                        <i data-lucide="shield" class="h-4 w-4"></i>
                                        <span>Role &amp; Hak Akses</span>
                                    </a>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </nav>

        <div class="border-t border-white/10 px-5 py-4 text-[11px] text-blue-200">
            <p class="flex items-center gap-2">
                <i data-lucide="shield-check" class="h-3.5 w-3.5"></i>
                Akses dibatasi per role
            </p>
        </div>
    </aside>

    <div class="lg:pl-64">
        <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-200 bg-white/95 px-4 backdrop-blur transition-colors duration-300 dark:border-slate-800 dark:bg-slate-900/95 sm:px-6">
            <div class="flex items-center gap-3">
                <button type="button" @click="sidebarOpen = true"
                        class="rounded-lg p-2 text-slate-600 transition hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800 lg:hidden" aria-label="Buka menu">
                    <i data-lucide="menu" class="h-5 w-5"></i>
                </button>
                <div>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">@yield('title', 'Dashboard')</p>
                    <p class="hidden truncate text-xs text-slate-500 dark:text-slate-400 sm:block">
                        {{ config('hospital.short_name') }} · {{ config('hospital.app_name') }} · {{ now()->translatedFormat('l, d F Y') }}
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <div x-data="{ dark: document.documentElement.classList.contains('dark') }">
                    <button type="button"
                            @click="
                                dark = !dark;
                                document.documentElement.classList.toggle('dark', dark);
                                localStorage.setItem('simrs-theme', dark ? 'dark' : 'light');
                                window.dispatchEvent(new Event('theme-changed'));
                            "
                            class="flex h-9 w-9 items-center justify-center rounded-lg text-slate-600 transition hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800"
                            :aria-label="dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'">
                        <span x-show="!dark"><i data-lucide="moon" class="h-5 w-5"></i></span>
                        <span x-show="dark"><i data-lucide="sun" class="h-5 w-5"></i></span>
                    </button>
                </div>

                <div x-data="{ open: false }" class="relative">
                    <button type="button" @click="open = !open"
                            class="relative flex h-9 w-9 items-center justify-center rounded-lg text-slate-600 transition hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800"
                            aria-label="Notifikasi">
                        <i data-lucide="bell" class="h-5 w-5"></i>
                        @if($lowStockCount > 0)
                            <span class="absolute -right-0.5 -top-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-600 px-1 text-[10px] font-bold text-white">
                                {{ $lowStockCount }}
                            </span>
                        @endif
                    </button>
                    <div x-show="open" x-transition @click.outside="open = false"
                         class="absolute right-0 mt-2 w-64 rounded-xl border border-slate-200 bg-white p-4 shadow-lg dark:border-slate-700 dark:bg-slate-900">
                        <p class="text-sm font-semibold text-slate-800 dark:text-white">Notifikasi</p>
                        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                            @if($lowStockCount > 0)
                                {{ $lowStockCount }} jenis obat memiliki stok di bawah 10 unit.
                            @else
                                Belum ada notifikasi stok menipis.
                            @endif
                        </p>
                    </div>
                </div>

                <div x-data="{ open: false }" class="relative">
                    <button type="button" @click="open = !open"
                            class="flex items-center gap-2 rounded-lg px-2 py-1.5 transition hover:bg-slate-100 dark:hover:bg-slate-800">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700 dark:bg-blue-500/20 dark:text-blue-200">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="hidden text-left sm:block">
                            <span class="block text-xs font-semibold text-slate-800 dark:text-white">{{ auth()->user()->name }}</span>
                            <span class="block text-[11px] text-slate-500 dark:text-slate-400">{{ auth()->user()->getRoleNames()->first() ?? '-' }}</span>
                        </span>
                        <i data-lucide="chevron-down" class="h-4 w-4 text-slate-400"></i>
                    </button>
                    <div x-show="open" x-transition @click.outside="open = false"
                         class="absolute right-0 mt-2 w-56 rounded-xl border border-slate-200 bg-white p-2 shadow-lg dark:border-slate-700 dark:bg-slate-900">
                        <div class="border-b border-slate-100 px-3 py-2 dark:border-slate-800">
                            <p class="text-xs text-slate-500 dark:text-slate-400">Masuk sebagai</p>
                            <p class="truncate text-sm font-medium text-slate-800 dark:text-white">{{ auth()->user()->email }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="pt-1">
                            @csrf
                            <button type="submit"
                                    class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-sm text-red-600 transition hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-500/10">
                                <i data-lucide="log-out" class="h-4 w-4"></i>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="p-4 sm:p-6">
            @if(session('success'))
                <div class="mb-4 flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300">
                    <i data-lucide="check-circle-2" class="h-4 w-4"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 flex items-center gap-2 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300">
                    <i data-lucide="alert-circle" class="h-4 w-4"></i>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
