@extends('layouts.guru')

@section('title', 'Murajaah')
@section('page_title', 'Murajaah')

@section('content')
<div class="space-y-6">
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-base font-bold text-navy-900">Pemantauan Murajaah Hafalan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Rekap pengulangan hafalan juz/surah yang telah disetorkan santri binaan.</p>
        </div>
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
            Target Pekan Ini: 3x Murajaah / Santri
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold text-slate-400 uppercase">Muhammad Ali</p>
            <p class="text-sm font-bold text-navy-900 mt-1">Murajaah Juz 30 (An-Naba – Ad-Duha)</p>
            <p class="text-xs text-emerald-600 font-semibold mt-2">3x Pekan Ini • Lancar</p>
        </div>
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold text-slate-400 uppercase">Salman Al-Farisi</p>
            <p class="text-sm font-bold text-navy-900 mt-1">Murajaah Juz 30 (At-Takwir – An-Nas)</p>
            <p class="text-xs text-emerald-600 font-semibold mt-2">2x Pekan Ini • Lancar</p>
        </div>
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold text-slate-400 uppercase">Bilal Rabah</p>
            <p class="text-sm font-bold text-navy-900 mt-1">Murajaah Juz 29 (Al-Mulk 1–30)</p>
            <p class="text-xs text-amber-600 font-semibold mt-2">1x Pekan Ini • Perlu Tambahan</p>
        </div>
    </div>
</div>
@endsection