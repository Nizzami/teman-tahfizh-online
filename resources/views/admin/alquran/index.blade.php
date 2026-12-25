@extends('layouts.admin')

@section('title', "Data Al-Qur'an")
@section('page_title', "Data Al-Qur'an")

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-navy-900">Referensi Surah & Struktur Al-Qur'an</h2>
            <p class="text-sm text-slate-500 mt-0.5">
                Acuan nomor surah, jumlah ayat, dan juz untuk validasi target hafalan, setoran, dan murajaah.
            </p>
        </div>

        <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70 shrink-0">
            Standar Mushaf 30 Juz
        </span>
    </div>

    {{-- Kartu Statistik Ringkas --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Surah</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">114</p>
            <p class="text-xs text-slate-500 mt-1">Al-Fatihah s.d. An-Nas</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Juz</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">30</p>
            <p class="text-xs text-emerald-600 font-medium mt-1">Juz 30 prioritas pemula</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Ayat</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">6.236</p>
            <p class="text-xs text-slate-500 mt-1">Acuan rentang ayat setoran</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Surah Ditampilkan</p>
            <p class="text-2xl font-bold text-emerald-600 mt-2">{{ count($surahs) }}</p>
            <p class="text-xs text-slate-500 mt-1">Sample data referensi awal</p>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 flex flex-col sm:flex-row gap-3">
        <input type="text"
               placeholder="Cari nomor atau nama surah (contoh: Al-Mulk, An-Naba)..."
               class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">

        <select class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 bg-white focus:outline-none focus:border-emerald-500">
            <option value="">Semua Juz</option>
            <option value="30">Juz 30</option>
            <option value="29">Juz 29</option>
            <option value="1">Juz 1</option>
        </select>

        <select class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 bg-white focus:outline-none focus:border-emerald-500">
            <option value="">Semua Klasifikasi</option>
            <option value="Makkiyah">Makkiyah</option>
            <option value="Madaniyah">Madaniyah</option>
        </select>
    </div>

    {{-- Tabel Data Surah Al-Qur'an --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs font-semibold border-b border-slate-200/80">
                        <th class="py-3.5 px-5">No.</th>
                        <th class="py-3.5 px-5">Nama Surah</th>
                        <th class="py-3.5 px-5">Arab</th>
                        <th class="py-3.5 px-5">Juz</th>
                        <th class="py-3.5 px-5">Jumlah Ayat</th>
                        <th class="py-3.5 px-5">Turun</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach ($surahs as $surah)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 px-5 font-semibold text-navy-900">{{ $surah['nomor'] }}</td>
                            <td class="py-3.5 px-5">
                                <p class="font-semibold text-navy-900">{{ $surah['nama_latin'] }}</p>
                                <p class="text-xs text-slate-400">{{ $surah['arti'] }}</p>
                            </td>
                            <td class="py-3.5 px-5 font-semibold text-navy-900 text-base">{{ $surah['nama_arab'] }}</td>
                            <td class="py-3.5 px-5 text-slate-700">{{ $surah['juz'] }}</td>
                            <td class="py-3.5 px-5 font-medium text-navy-900">{{ $surah['jumlah_ayat'] }} Ayat</td>
                            <td class="py-3.5 px-5">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $surah['tempat_turun'] === 'Makkiyah' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $surah['tempat_turun'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection