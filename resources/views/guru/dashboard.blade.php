@extends('layouts.guru')

@section('title', 'Dashboard Guru')
@section('page_title', 'Dashboard Guru')

@section('content')
<div class="space-y-6">

<div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
    <div>
        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                Halaqah Aktif • Sesi Pagi & Sore
            </span>
            <span class="text-xs text-slate-400">{{ now()->translatedFormat('l, d F Y') }}</span>
        </div>
        <h2 class="text-xl font-bold text-navy-900 mt-2">
            Assalamu'alaikum, {{ auth()->user()->name ?? session('guru_name') ?? 'Ustadz / Musyrif' }}
        </h2>
        <p class="text-sm text-slate-500 mt-0.5">
            Pantau hafalan santri binaan, catat setoran ziyadah maupun murajaah, dan evaluasi capaian target juz.
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-2.5 shrink-0">
        <a href="{{ route('guru.murajaah') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-semibold border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 transition">
            Catat Murajaah
        </a>
        <a href="{{ route('guru.setoran') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-emerald-600 hover:bg-emerald-500 text-white transition shadow-xs">
            + Input Setoran Baru
        </a>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Santri Binaan</p>
        <p class="text-2xl font-bold text-navy-900 mt-2">{{ $jumlahSantriBinaan ?? 0 }}</p>
        <p class="text-xs text-emerald-600 font-medium mt-1.5">{{ $kehadiranPersen ?? 100 }}% tingkat kelancaran setoran</p>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Setoran Hari Ini</p>
        <p class="text-2xl font-bold text-navy-900 mt-2">{{ $setoranHariIni ?? 0 }}</p>
        <p class="text-xs text-emerald-600 font-medium mt-1.5">{{ $setoranLancarHariIni ?? 0 }} mutqin/lancar • {{ $setoranUlangHariIni ?? 0 }} ulang</p>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Murajaah Pekan Ini</p>
        <p class="text-2xl font-bold text-navy-900 mt-2">{{ $murajaahPekanIni ?? 0 }}</p>
        <p class="text-xs text-slate-500 mt-1.5">Rata-rata {{ $rataMurajaahPerSantri ?? '0,0' }}x per santri</p>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Capaian Target</p>
        <p class="text-2xl font-bold text-navy-900 mt-2">{{ $capaianTargetPersen ?? 0 }}%</p>
        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden mt-2.5">
            <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $capaianTargetPersen ?? 0 }}%"></div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <div class="xl:col-span-2 bg-white border border-slate-200/80 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200/80 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-navy-900">Progres Hafalan Santri Binaan</h3>
                <p class="text-xs text-slate-500">Ringkasan posisi juz dan kualitas bacaan terakhir</p>
            </div>
            <a href="{{ route('guru.santri') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">
                Lihat Semua →
            </a>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse ($progresSantri ?? [] as $item)
                @php
                    $persen = (int) ($item['persen'] ?? 0);
                    $barColor = $persen >= 75 ? 'bg-emerald-500' : 'bg-amber-500';
                    $textColor = $persen >= 75 ? 'text-emerald-600' : 'text-amber-600';
                @endphp
                <div class="p-4 sm:px-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-navy-900">{{ $item['nama'] }}</p>
                        <p class="text-xs text-slate-500">{{ $item['kelas'] }} • Terakhir: {{ $item['terakhir'] }}</p>
                    </div>
                    <div class="sm:w-44">
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-semibold text-slate-700">{{ $item['target_label'] }}</span>
                            <span class="font-bold {{ $textColor }}">{{ $persen }}%</span>
                        </div>
                        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full {{ $barColor }} rounded-full" style="width: {{ $persen }}%"></div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-xs text-slate-500">
                    Belum ada data progres santri binaan yang tercatat.
                </div>
            @endforelse
        </div>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 flex flex-col justify-between space-y-4">
        <div>
            <h3 class="text-sm font-bold text-navy-900">Agenda Halaqah Hari Ini</h3>
            <p class="text-xs text-slate-500 mt-0.5">Jadwal penyimakan & evaluasi</p>

            <div class="mt-4 space-y-3">
    @forelse ($agendaGuru as $item)
        <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-3">
            <p class="text-xs font-bold text-navy-900">
                {{ $item['jam'] }}
            </p>
            <p class="text-xs text-slate-600 mt-0.5">
                {{ $item['kegiatan'] }}
            </p>
            <p class="text-xs text-slate-400 mt-1">
                {{ $item['kelas'] }} &bull; {{ $item['jenis'] }}
            </p>
        </div>
    @empty
        <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-3">
            <p class="text-xs text-slate-500">
                Tidak ada agenda halaqah hari ini.
            </p>
        </div>
    @endforelse
</div>
        </div>

        <a href="{{ route('guru.target') }}"
           class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-semibold bg-navy-900 hover:bg-navy-800 text-white transition">
            Kelola Target Hafalan
        </a>
    </div>
</div>

</div>
@endsection