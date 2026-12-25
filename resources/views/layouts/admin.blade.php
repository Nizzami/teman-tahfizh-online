<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Teman Tahfizh Online</title>

    {{-- Google Fonts: Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Tailwind CSS CDN (bisa diganti @vite jika sudah build) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            900: '#0B1C2D',
                            800: '#10263C',
                            700: '#17334F',
                        },
                        emerald: {
                            500: '#10B981',
                            600: '#059669',
                        }
                    }
                }
            }
        }
    </script>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased selection:bg-emerald-500/20 selection:text-emerald-700">

@php
    $menus = [
        ['route' => 'admin.dashboard',   'label' => 'Dashboard',       'pattern' => 'admin.dashboard'],
        ['route' => 'admin.guru',        'label' => 'Data Guru',       'pattern' => 'admin.guru*'],
        ['route' => 'admin.santri',      'label' => 'Data Santri',     'pattern' => 'admin.santri*'],
        ['route' => 'admin.kelas',       'label' => 'Kelas Tahfizh',   'pattern' => 'admin.kelas*'],
        ['route' => 'admin.alquran',     'label' => "Data Al-Qur'an",  'pattern' => 'admin.alquran*'],
        ['route' => 'admin.target',      'label' => 'Target Hafalan',  'pattern' => 'admin.target*'],
        ['route' => 'admin.setoran',     'label' => 'Setoran Hafalan', 'pattern' => 'admin.setoran*'],
        ['route' => 'admin.murajaah',    'label' => 'Murajaah',        'pattern' => 'admin.murajaah*'],
        ['route' => 'admin.jadwal',      'label' => 'Jadwal',          'pattern' => 'admin.jadwal*'],
        ['route' => 'admin.laporan',     'label' => 'Laporan',         'pattern' => 'admin.laporan*'],
        ['route' => 'admin.pengaturan',  'label' => 'Pengaturan',      'pattern' => 'admin.pengaturan*'],
    ];
@endphp

<div id="admin-shell" class="min-h-screen flex">

    {{-- Backdrop Mobile / Tablet --}}
    <div id="sidebar-backdrop"
         onclick="toggleSidebar(false)"
         class="fixed inset-0 z-30 bg-slate-950/60 backdrop-blur-xs hidden lg:hidden transition-opacity"></div>

    {{-- Sidebar Navy --}}
    <aside id="sidebar"
           class="fixed inset-y-0 left-0 z-40 w-64 bg-navy-900 text-slate-300 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out border-r border-navy-700/60">

        {{-- Brand Header --}}
        <div class="h-16 px-5 flex items-center justify-between border-b border-navy-700/70 shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-center text-emerald-400 font-bold text-sm">
                    TQ
                </div>
                <div class="leading-tight">
                    <span class="block text-sm font-bold text-white tracking-tight">Teman Tahfizh</span>
                    <span class="block text-[11px] font-medium text-emerald-400">Admin Panel</span>
                </div>
            </a>

            <button type="button"
                    onclick="toggleSidebar(false)"
                    class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-navy-800"
                    aria-label="Tutup menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Navigasi 11 Menu --}}
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
            <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400/80">
                Menu Utama
            </p>

            @foreach ($menus as $menu)
                @php
                    $isActive = request()->routeIs($menu['pattern']);
                @endphp
                <a href="{{ route($menu['route']) }}"
                   class="group flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all
                   {{ $isActive
                        ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 shadow-xs'
                        : 'text-slate-300 hover:bg-navy-800 hover:text-white border border-transparent' }}">
                    <span class="flex items-center gap-3 truncate">
                        <span class="w-2 h-2 rounded-full shrink-0 {{ $isActive ? 'bg-emerald-400' : 'bg-slate-600 group-hover:bg-slate-400' }}"></span>
                        <span class="truncate">{{ $menu['label'] }}</span>
                    </span>

                    @if ($isActive)
                        <span class="w-1.5 h-4 rounded-full bg-emerald-400"></span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- Footer Sidebar Minimalis --}}
        <div class="p-4 border-t border-navy-700/70 shrink-0">
            <div class="rounded-xl bg-navy-800/90 px-3.5 py-2.5 border border-navy-700/60">
                <p class="text-xs font-semibold text-white">Tahfizh Online System</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Periode Aktif • Semester Genap</p>
            </div>
        </div>
    </aside>

    {{-- Area Konten Utama --}}
    <div class="flex-1 lg:pl-64 flex flex-col min-w-0">

        {{-- Topbar --}}
        <header class="sticky top-0 z-20 h-16 bg-white/95 backdrop-blur-xs border-b border-slate-200/80 px-4 sm:px-6 flex items-center justify-between">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button"
                        onclick="toggleSidebar(true)"
                        class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100"
                        aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <div class="truncate">
                    <h1 class="text-base sm:text-lg font-bold text-navy-900 truncate">
                        @yield('page_title', 'Dashboard Admin')
                    </h1>
                </div>
            </div>

            {{-- Profil Admin Ringkas --}}
            {{-- Badge AD & Dropdown Keluar --}}
            <div class="relative inline-flex items-center shrink-0" id="ad-badge-dropdown-wrapper">
                <button type="button"
                        onclick="toggleAdDropdown(event)"
                        title="Menu Akun"
                        class="w-9 h-9 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold flex items-center justify-center shrink-0 transition cursor-pointer">
                    AD
                </button>

                <div id="ad-badge-dropdown"
                     class="hidden absolute right-0 top-full mt-2 w-44 rounded-2xl border border-slate-200 bg-white shadow-lg p-1.5 z-50">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-red-600 hover:bg-red-50 transition cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6">
            @if (session('success'))
                <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-semibold text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
<script>
    function toggleSidebar(show) {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        if (!sidebar) return;

        const shouldOpen = typeof show === 'boolean'
            ? show
            : sidebar.classList.contains('-translate-x-full');

        if (shouldOpen) {
            sidebar.classList.remove('-translate-x-full');
            sidebar.classList.add('translate-x-0');
            if (backdrop) backdrop.classList.remove('hidden');
        } else {
            sidebar.classList.add('-translate-x-full');
            sidebar.classList.remove('translate-x-0');
            if (backdrop) backdrop.classList.add('hidden');
        }
    }

    function toggleAdDropdown(event) {
        if (event) event.stopPropagation();
        const menu = document.getElementById('ad-badge-dropdown');
        if (!menu) return;
        menu.classList.toggle('hidden');
    }

    document.addEventListener('click', function (event) {
        const wrapper = document.getElementById('ad-badge-dropdown-wrapper');
        const menu = document.getElementById('ad-badge-dropdown');
        if (!wrapper || !menu) return;
        if (!wrapper.contains(event.target)) {
            menu.classList.add('hidden');
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            const menu = document.getElementById('ad-badge-dropdown');
            if (menu) menu.classList.add('hidden');
            toggleSidebar(false);
        }
    });
</script>
</body>
</html>
