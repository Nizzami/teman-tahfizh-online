@extends('layouts.santri')

@section('title', 'Dashboard Santri')
@section('page_title', 'Dashboard Santri')

@section('content')
<div class="space-y-6">

    <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6">
        <span class="text-xs font-semibold text-emerald-600">
            {{ now()->translatedFormat('l, d F Y') }}
        </span>

        <h2 class="text-xl font-bold text-navy-900 mt-2">
            Assalamu'alaikum, {{ $profil->user->name ?? 'Santri' }}
        </h2>

        <p class="text-sm text-slate-500 mt-1">
            Selamat datang di portal Teman Tahfizh Online. Terus jaga semangat menghafal dan murajaah Al-Qur'an.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Capaian Hafalan</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">{{ $profil->capaian_label ?? '0 Juz' }}</p>
            <p class="text-xs text-emerald-600 mt-1">Perkembangan hafalan</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Progres Target</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">{{ $profil->capaian_persen ?? 0 }}%</p>
            <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden mt-3">
                <div class="h-full bg-emerald-500 rounded-full" style="width: {{ min(100, max(0, $profil->capaian_persen ?? 0)) }}%"></div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Setoran</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">{{ $totalSetoran }}</p>
            <p class="text-xs text-slate-500 mt-1">Riwayat setoran hafalan</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Murajaah</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">{{ $totalMurajaah }}</p>
            <p class="text-xs text-slate-500 mt-1">Riwayat murajaah</p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-navy-900">Setoran Terbaru</h3>
                    <p class="text-xs text-slate-500 mt-1">Riwayat hafalan yang telah disimak guru</p>
                </div>
                <a href="{{ route('santri.hafalan') }}" class="text-xs font-semibold text-emerald-600">Lihat semua</a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($setoranTerbaru as $item)
                    <div class="px-5 py-3">
                        <p class="text-sm font-semibold text-slate-800">
                            {{ $item->surah ?? $item->nama_surah ?? 'Setoran Hafalan' }}
                        </p>
                        <p class="text-xs text-slate-500 mt-1">
                            {{ $item->created_at?->format('d M Y') }}
                        </p>
                    </div>
                @empty
                    <p class="p-5 text-sm text-slate-500">Belum ada riwayat setoran.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-navy-900">Murajaah Terbaru</h3>
                    <p class="text-xs text-slate-500 mt-1">Riwayat pengulangan hafalan</p>
                </div>
                <a href="{{ route('santri.murajaah') }}" class="text-xs font-semibold text-emerald-600">Lihat semua</a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($murajaahTerbaru as $item)
                    <div class="px-5 py-3">
                        <p class="text-sm font-semibold text-slate-800">
                            {{ $item->surah ?? $item->nama_surah ?? 'Murajaah' }}
                        </p>
                        <p class="text-xs text-slate-500 mt-1">
                            {{ $item->created_at?->format('d M Y') }}
                        </p>
                    </div>
                @empty
                    <p class="p-5 text-sm text-slate-500">Belum ada riwayat murajaah.</p>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection
