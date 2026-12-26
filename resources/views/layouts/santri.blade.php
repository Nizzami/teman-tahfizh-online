<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Santri - Teman Tahfizh Online')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    
<script>
function toggleSantriDropdown(event) {
    event.stopPropagation();
    document.getElementById('santri-account-dropdown')?.classList.toggle('hidden');
}

document.addEventListener('click', function(event) {
    const wrapper = document.getElementById('santri-account-wrapper');
    const dropdown = document.getElementById('santri-account-dropdown');

    if (wrapper && dropdown && !wrapper.contains(event.target)) {
        dropdown.classList.add('hidden');
    }
});
</script>
<script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'] },
                    colors: { navy: { 800: '#102338', 900: '#0B1C2D' } }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
@php
    $menus = [
        ['label' => 'Dashboard', 'route' => 'santri.dashboard'],
        ['label' => 'Progres Hafalan', 'route' => 'santri.hafalan'],
        ['label' => 'Progres Murajaah', 'route' => 'santri.murajaah'],
        ['label' => 'Jadwal', 'route' => 'santri.jadwal'],
        ['label' => 'Profil', 'route' => 'santri.profil'],
    ];
    $user = auth()->user();
    $name = $user->name ?? session('santri_name', 'Santri');
    $parts = preg_split('/\s+/', trim($name));
    $initials = strtoupper(substr($parts[0] ?? 'S', 0, 1) . substr($parts[1] ?? '', 0, 1));
@endphp

<div class="min-h-screen flex">
    <div id="sidebar-backdrop" onclick="toggleSidebar(false)" class="fixed inset-0 bg-slate-950/50 z-30 hidden lg:hidden"></div>

    <aside id="santri-sidebar" class="fixed lg:static inset-y-0 left-0 z-40 w-64 shrink-0 bg-navy-900 text-slate-200 flex flex-col border-r border-slate-800 -translate-x-full lg:translate-x-0 transition-transform duration-200">
        <div class="h-16 px-5 flex items-center gap-3 border-b border-slate-800/80">
            <div class="w-9 h-9 rounded-xl bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center text-emerald-400 font-bold">T</div>
            <div>
                <p class="text-sm font-bold text-white">Teman Tahfizh</p>
                <p class="text-[11px] text-slate-400">Portal Santri</p>
            </div>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1">
            <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Menu Santri</p>
            @foreach ($menus as $menu)
                @php $active = request()->routeIs($menu['route']); @endphp
                <a href="{{ route($menu['route']) }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium {{ $active ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'text-slate-300 hover:bg-navy-800 border border-transparent' }}">
                    <span>{{ $menu['label'] }}</span>
                    @if ($active)<span class="w-1.5 h-4 rounded-full bg-emerald-400"></span>@endif
                </a>
            @endforeach
        </nav>

        <div class="p-4 border-t border-slate-800/80">
            <p class="text-xs font-semibold text-slate-200 truncate">{{ $name }}</p>
            <p class="text-[11px] text-slate-500 truncate mt-1">{{ $user->email ?? '' }}</p>
        </div>
    </aside>

    <div class="flex-1 min-w-0 flex flex-col">
        <header class="sticky top-0 z-20 h-16 bg-white/95 border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleSidebar(true)" class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-600" aria-label="Buka menu">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="text-base font-bold text-slate-900">@yield('page_title', 'Dashboard Santri')</h1>
            </div>

            <div class="flex items-center gap-3">
                <span class="hidden sm:inline text-xs text-slate-500">Teman Tahfizh Online</span>

                <div class="relative inline-flex items-center shrink-0" id="santri-account-wrapper">
                    <button type="button"
                            onclick="toggleSantriDropdown(event)"
                            title="Menu Akun"
                            class="w-9 h-9 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold flex items-center justify-center shrink-0 transition cursor-pointer">
                        {{ $initials }}
                    </button>

                    <div id="santri-account-dropdown"
                         class="hidden absolute right-0 top-full mt-2 w-48 rounded-2xl border border-slate-200 bg-white shadow-lg p-1.5 z-50">
                        <div class="px-3 py-2 border-b border-slate-100 mb-1">
                            <p class="text-xs font-semibold text-slate-900 truncate">{{ $name }}</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ $user->email ?? '' }}</p>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-red-600 hover:bg-red-50 transition cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0-3-3m3 3H9"/>
                                </svg>
                                <span>Keluar</span>
                            </button>
                        </form>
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
function toggleSantriDropdown(event) {
    event.stopPropagation();
    document.getElementById('santri-account-dropdown')?.classList.toggle('hidden');
}

document.addEventListener('click', function(event) {
    const wrapper = document.getElementById('santri-account-wrapper');
    const dropdown = document.getElementById('santri-account-dropdown');

    if (wrapper && dropdown && !wrapper.contains(event.target)) {
        dropdown.classList.add('hidden');
    }
});
</script>
<script>
function toggleSidebar(open) {
    const sidebar = document.getElementById('santri-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    if (!sidebar || !backdrop) return;
    if (open) {
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
    } else {
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
    }
}
</script>
</body>
</html>
