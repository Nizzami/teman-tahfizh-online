<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Guru ? Teman Tahfizh Online')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            800: '#102338',
                            900: '#0B1C2D',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
@php
    $guruMenus = $guruMenus ?? [
        ['label' => 'Dashboard', 'route' => 'guru.dashboard', 'pattern' => 'guru.dashboard'],
        ['label' => 'Santri Binaan', 'route' => 'guru.santri', 'pattern' => 'guru.santri'],
        ['label' => 'Setoran Hafalan', 'route' => 'guru.setoran', 'pattern' => 'guru.setoran*'],
        ['label' => 'Murajaah', 'route' => 'guru.murajaah', 'pattern' => 'guru.murajaah*'],
        ['label' => 'Target Hafalan', 'route' => 'guru.target', 'pattern' => 'guru.target*'],
        ['label' => 'Jadwal', 'route' => 'guru.jadwal', 'url' => '/guru/jadwal', 'pattern' => 'guru.jadwal'],
    ];
    $currentUser = auth()->user();
    $userName = $currentUser->name ?? 'Guru Pembimbing';
    $cleanName = preg_replace('/^(Ustadz|Ustadzah|Guru|Pak|Bu)\s+/i', '', trim($userName));
    $parts = preg_split('/\s+/', trim($cleanName ?: $userName));
    $initials = strtoupper(
        substr($parts[0] ?? 'G', 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : substr($parts[0] ?? 'R', 1, 1))
    );
@endphp

<div class="min-h-screen flex bg-slate-50">
    <div id="guru-sidebar-backdrop"
         onclick="toggleGuruSidebar(false)"
         class="fixed inset-0 bg-slate-950/50 z-30 hidden lg:hidden"></div>

    <aside id="guru-sidebar"
           class="fixed lg:static inset-y-0 left-0 z-40 w-64 shrink-0 bg-navy-900 text-slate-200 flex flex-col border-r border-slate-800 -translate-x-full lg:translate-x-0 transition-transform duration-200">
        <div class="h-16 px-5 flex items-center justify-between gap-3 border-b border-slate-800/80">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center text-emerald-400 font-bold shrink-0">
                    T
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-bold text-white truncate">Teman Tahfizh</p>
                    <p class="text-[11px] text-slate-400 truncate">Portal Guru Pembimbing</p>
                </div>
            </div>

            <button type="button"
                    onclick="toggleGuruSidebar(false)"
                    class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-navy-800"
                    aria-label="Tutup menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
            <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400/80">
                Menu Pembinaan
            </p>

            @foreach ($guruMenus as $menu)
                @php
                    $hasRoute = !empty($menu['route']);
                    $isActive = $hasRoute
                        ? request()->routeIs($menu['pattern'] ?? $menu['route'])
                        : request()->is(ltrim($menu['pattern'] ?? ($menu['url'] ?? ''), '/'));
                    $menuHref = ($hasRoute && \Illuminate\Support\Facades\Route::has($menu['route']))
                        ? route($menu['route'])
                        : url($menu['url'] ?? '#');
                @endphp
                <a href="{{ $menuHref }}"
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

        <div class="p-4 border-t border-slate-800/80 text-xs text-slate-400">
            <p class="font-semibold text-slate-200 truncate">{{ $userName }}</p>
            <p class="text-[11px] text-slate-500 truncate mt-0.5">{{ $currentUser->email ?? 'Halaqah Tahfizh' }}</p>
        </div>
    </aside>

    <div class="flex-1 min-w-0 flex flex-col">
        <header class="sticky top-0 z-20 h-16 bg-white/95 backdrop-blur-xs border-b border-slate-200/80 px-4 sm:px-6 flex items-center justify-between">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button"
                        onclick="toggleGuruSidebar(true)"
                        class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100"
                        aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="text-base font-bold text-slate-900 truncate">@yield('page_title', 'Dashboard Guru')</h1>
            </div>

            <div class="flex items-center gap-3">
                <span class="hidden sm:inline text-xs text-slate-500">Teman Tahfizh Online</span>

                <div class="relative inline-flex items-center shrink-0" id="guru-badge-dropdown-wrapper">
                    <button type="button"
                            onclick="toggleGuruDropdown(event)"
                            title="Menu Akun"
                            class="w-9 h-9 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold flex items-center justify-center shrink-0 transition cursor-pointer">
                        {{ $initials }}
                    </button>

                    <div id="guru-badge-dropdown"
                         class="hidden absolute right-0 top-full mt-2 w-48 rounded-2xl border border-slate-200 bg-white shadow-lg p-1.5 z-50">
                        <div class="px-3 py-2 border-b border-slate-100 mb-1">
                            <p class="text-xs font-semibold text-slate-900 truncate">{{ $userName }}</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ $currentUser->email ?? '' }}</p>
                        </div>
                        @if (\Illuminate\Support\Facades\Route::has('logout'))
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-red-600 hover:bg-red-50 transition cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/>
                                    </svg>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6">
            @yield('content')
        </main>
    </div>
</div>

<script>
    function toggleGuruSidebar(open) {
        const sidebar = document.getElementById('guru-sidebar');
        const backdrop = document.getElementById('guru-sidebar-backdrop');
        if (!sidebar || !backdrop) return;
        const shouldOpen = typeof open === 'boolean' ? open : sidebar.classList.contains('-translate-x-full');
        if (shouldOpen) {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
        } else {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
        }
    }

    function toggleGuruDropdown(event) {
        if (event) event.stopPropagation();
        const menu = document.getElementById('guru-badge-dropdown');
        if (!menu) return;
        menu.classList.toggle('hidden');
    }

    document.addEventListener('click', function (event) {
        const wrapper = document.getElementById('guru-badge-dropdown-wrapper');
        const menu = document.getElementById('guru-badge-dropdown');
        if (!wrapper || !menu) return;
        if (!wrapper.contains(event.target)) {
            menu.classList.add('hidden');
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            const menu = document.getElementById('guru-badge-dropdown');
            if (menu) menu.classList.add('hidden');
            toggleGuruSidebar(false);
        }
    });
</script>
</body>
</html>
