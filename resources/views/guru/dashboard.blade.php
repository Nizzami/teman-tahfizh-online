@extends('layouts.guru')

@section('title', 'Dashboard Guru')
@section('page_title', 'Dashboard Guru')

@section('content')
<div class="space-y-6">

    {{-- Banner Sambutan Halaqah --}}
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

    {{-- 4 Kartu Metrik Guru --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Santri Binaan</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">16</p>
            <p class="text-xs text-emerald-600 font-medium mt-1.5">100% hadir halaqah hari ini</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Setoran Hari Ini</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">12</p>
            <p class="text-xs text-emerald-600 font-medium mt-1.5">9 mutqin/lancar • 3 ulang</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Murajaah Pekan Ini</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">38</p>
            <p class="text-xs text-slate-500 mt-1.5">Rata-rata 2,3x per santri</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Capaian Target</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">84%</p>
            <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden mt-2.5">
                <div class="h-full bg-emerald-500 rounded-full" style="width: 84%"></div>
            </div>
        </div>
    </div>

    {{-- Grid Progres Santri & Jadwal Halaqah --}}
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
                <div class="p-4 sm:px-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-navy-900">Muhammad Ali</p>
                        <p class="text-xs text-slate-500">Halaqah Juz 30 • Terakhir: An-Naba 1–25</p>
                    </div>
                    <div class="sm:w-44">
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-semibold text-slate-700">Target Juz 30</span>
                            <span class="font-bold text-emerald-600">90%</span>
                        </div>
                        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-emerald-500 rounded-full" style="width: 90%"></div>
                        </div>
                    </div>
                </div>

                <div class="p-4 sm:px-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-navy-900">Salman Al-Farisi</p>
                        <p class="text-xs text-slate-500">Halaqah Juz 30 • Terakhir: Al-Mursalat 1–20</p>
                    </div>
                    <div class="sm:w-44">
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-semibold text-slate-700">Target Juz 30</span>
                            <span class="font-bold text-emerald-600">78%</span>
                        </div>
                        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-emerald-500 rounded-full" style="width: 78%"></div>
                        </div>
                    </div>
                </div>

                <div class="p-4 sm:px-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-navy-900">Bilal Rabah</p>
                        <p class="text-xs text-slate-500">Halaqah Juz 29 • Terakhir: Al-Qalam 1–30</p>
                    </div>
                    <div class="sm:w-44">
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-semibold text-slate-700">Target Juz 29</span>
                            <span class="font-bold text-amber-600">65%</span>
                        </div>
                        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-amber-500 rounded-full" style="width: 65%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 flex flex-col justify-between space-y-4">
            <div>
                <h3 class="text-sm font-bold text-navy-900">Agenda Halaqah Hari Ini</h3>
                <p class="text-xs text-slate-500 mt-0.5">Jadwal penyimakan & evaluasi</p>

                <div class="mt-4 space-y-3">
                    <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-3">
                        <p class="text-xs font-bold text-navy-900">07.30 – 09.00 WIB</p>
                        <p class="text-xs text-slate-600 mt-0.5">Sesi Ziyadah & Tasmi' Hafalan Baru</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-3">
                        <p class="text-xs font-bold text-navy-900">16.00 – 17.30 WIB</p>
                        <p class="text-xs text-slate-600 mt-0.5">Sesi Murajaah Juz Pekanan & Tahsin</p>
                    </div>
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