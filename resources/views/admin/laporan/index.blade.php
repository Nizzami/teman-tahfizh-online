@extends('layouts.admin')

@section('title', 'Laporan')
@section('page_title', 'Laporan')

@section('content')
<div class="space-y-6">

    {{-- Header & Tombol Aksi --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-navy-900">Rekap Perkembangan Tahfizh</h2>
            <p class="text-sm text-slate-500 mt-0.5">
                Ringkasan capaian setoran baru, konsistensi murajaah, kehadiran, dan kelulusan target per periode.
            </p>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            <button type="button"
                    onclick="window.print()"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold border border-slate-200 text-navy-900 hover:bg-slate-50 transition">
                <span>Cetak Rekap</span>
            </button>
            <button type="button"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-emerald-600 hover:bg-emerald-500 text-white transition shadow-xs">
                <span>Unduh CSV</span>
            </button>
        </div>
    </div>

    {{-- Kartu Statistik Ringkas --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Setoran Bulan Ini</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">1.480</p>
            <p class="text-xs text-emerald-600 font-medium mt-1">+11,4% dibanding bulan lalu</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Rata-rata Murajaah</p>
            <p class="text-2xl font-bold text-emerald-600 mt-2">88,5%</p>
            <p class="text-xs text-slate-500 mt-1">Dari target sesi pengulangan</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Kehadiran Halaqah</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">92,1%</p>
            <p class="text-xs text-slate-500 mt-1">Seluruh kelas aktif</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Santri Tuntas Target</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">204 / 248</p>
            <p class="text-xs text-emerald-600 font-medium mt-1">82,2% memenuhi target</p>
        </div>
    </div>

    {{-- Filter Rekap --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 flex flex-col sm:flex-row gap-3">
        <select class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 bg-white focus:outline-none focus:border-emerald-500">
            <option value="2026-12">Periode: Desember 2026</option>
            <option value="2026-11">Periode: November 2026</option>
            <option value="2026-10">Periode: Oktober 2026</option>
        </select>

        <select class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 bg-white focus:outline-none focus:border-emerald-500">
            <option value="">Semua Kelas Tahfizh</option>
            <option value="Juz 30 - A">Juz 30 - A</option>
            <option value="Juz 29 - B">Juz 29 - B</option>
            <option value="Juz 1–3 Reguler">Juz 1–3 Reguler</option>
        </select>

        <select class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 bg-white focus:outline-none focus:border-emerald-500">
            <option value="">Semua Kategori Capaian</option>
            <option value="sangat-baik">Sangat Baik (&ge; 85%)</option>
            <option value="cukup">Perlu Pendampingan (&lt; 70%)</option>
        </select>
    </div>

    {{-- Tabel Rekap Perkembangan per Kelas / Santri --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200/80">
            <h3 class="text-sm font-bold text-navy-900">Rekapitulasi Capaian Hafalan &amp; Murajaah</h3>
            <p class="text-xs text-slate-500 mt-0.5">Contoh data rekap per periode sebelum terhubung ke query database</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs font-semibold border-b border-slate-200/80">
                        <th class="py-3.5 px-5">Santri &amp; Kelas</th>
                        <th class="py-3.5 px-5">Setoran Baru</th>
                        <th class="py-3.5 px-5">Murajaah</th>
                        <th class="py-3.5 px-5">Kehadiran</th>
                        <th class="py-3.5 px-5">Capaian Target</th>
                        <th class="py-3.5 px-5">Status Rekap</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach ($laporans as $item)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 px-5">
                                <p class="font-semibold text-navy-900">{{ $item['santri'] }}</p>
                                <p class="text-xs text-slate-400">{{ $item['kelas'] }}</p>
                            </td>
                            <td class="py-3.5 px-5 text-slate-700 font-medium">{{ $item['setoran_baru'] }}</td>
                            <td class="py-3.5 px-5 text-slate-700">{{ $item['murajaah'] }}</td>
                            <td class="py-3.5 px-5 text-slate-700">{{ $item['kehadiran'] }}</td>
                            <td class="py-3.5 px-5">
                                <span class="font-semibold text-navy-900">{{ $item['persen_target'] }}%</span>
                            </td>
                            <td class="py-3.5 px-5">
                                @if ($item['persen_target'] >= 75)
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                        {{ $item['status'] }}
                                    </span>
                                @else
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-navy-900/10 text-navy-900">
                                        {{ $item['status'] }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection