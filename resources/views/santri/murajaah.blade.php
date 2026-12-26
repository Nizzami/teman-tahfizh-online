@extends('layouts.santri')

@section('title', 'Progres Murajaah')
@section('page_title', 'Progres Murajaah')

@section('content')
@php
    $totalRiwayat = $murajaahs->total();
    $tingkatCounts = $murajaahs->getCollection()
        ->groupBy(fn ($item) => strtolower($item->tingkat ?? 'belum dinilai'))
        ->map->count();
@endphp

<div class="space-y-6">

    <div class="relative overflow-hidden rounded-3xl bg-navy-900 p-6 sm:p-8 text-white">
        <div class="absolute -right-12 -top-16 w-64 h-64 rounded-full bg-emerald-500/10"></div>

        <div class="relative z-10">
            <div class="flex items-center gap-2 text-emerald-300 text-xs font-semibold">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                PERJALANAN MURAJAAH
            </div>

            <h2 class="text-2xl sm:text-3xl font-bold mt-3">
                Hafalan Terjaga, Hati Terpelihara.
            </h2>
            <p class="text-sm text-slate-300 mt-2 max-w-xl">
                Murajaah membantu menjaga hafalan agar semakin kuat. Lihat catatan evaluasi dan perkembanganmu di sini.
            </p>

            <div class="grid grid-cols-2 gap-4 mt-7">
                <div class="rounded-2xl bg-white/10 border border-white/10 p-4">
                    <p class="text-xs text-slate-300">Total Murajaah</p>
                    <p class="text-2xl font-bold mt-2">{{ $totalRiwayat }}</p>
                    <p class="text-xs text-slate-400 mt-1">Sesi tercatat</p>
                </div>
                <div class="rounded-2xl bg-white/10 border border-white/10 p-4">
                    <p class="text-xs text-slate-300">Status Hafalan</p>
                    <p class="text-xl font-bold mt-2">
                        {{ $profil->capaian_label ?? '0 Juz' }}
                    </p>
                    <p class="text-xs text-slate-400 mt-1">Capaian saat ini</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-slate-500">Lancar / Mutqin</p>
                <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">?</span>
            </div>
            <p class="text-2xl font-bold text-navy-900 mt-3">
                {{ ($tingkatCounts['lancar'] ?? 0) + ($tingkatCounts['mutqin'] ?? 0) }}
            </p>
            <p class="text-xs text-slate-400 mt-1">Pada halaman ini</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-slate-500">Cukup</p>
                <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">?</span>
            </div>
            <p class="text-2xl font-bold text-navy-900 mt-3">
                {{ $tingkatCounts['cukup'] ?? 0 }}
            </p>
            <p class="text-xs text-slate-400 mt-1">Pada halaman ini</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-slate-500">Perlu Ditingkatkan</p>
                <span class="w-9 h-9 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">!</span>
            </div>
            <p class="text-2xl font-bold text-navy-900 mt-3">
                {{ ($tingkatCounts['kurang'] ?? 0) + ($tingkatCounts['perlu perbaikan'] ?? 0) }}
            </p>
            <p class="text-xs text-slate-400 mt-1">Pada halaman ini</p>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
        <div class="px-5 sm:px-6 py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h3 class="font-bold text-navy-900">Riwayat Murajaah</h3>
                <p class="text-xs text-slate-500 mt-1">Evaluasi murajaah yang dicatat oleh guru</p>
            </div>
            <span class="text-xs font-semibold text-slate-500 bg-slate-100 rounded-full px-3 py-1.5 w-fit">
                {{ $totalRiwayat }} catatan
            </span>
        </div>

        <div class="p-5 sm:p-6">
            @forelse ($murajaahs as $item)
                @php
                    $tingkat = strtolower(trim($item->tingkat ?? ''));
                    if (in_array($tingkat, ['lancar', 'mutqin'])) {
                        $badge = 'bg-emerald-50 text-emerald-700 border-emerald-100';
                        $dot = 'bg-emerald-500';
                    } elseif (in_array($tingkat, ['cukup', 'sedang'])) {
                        $badge = 'bg-amber-50 text-amber-700 border-amber-100';
                        $dot = 'bg-amber-500';
                    } elseif ($tingkat !== '') {
                        $badge = 'bg-red-50 text-red-700 border-red-100';
                        $dot = 'bg-red-500';
                    } else {
                        $badge = 'bg-slate-50 text-slate-600 border-slate-200';
                        $dot = 'bg-slate-400';
                    }
                @endphp

                <div class="relative pl-7 pb-6 last:pb-0">
                    <div class="absolute left-0 top-1.5 w-3 h-3 rounded-full {{ $dot }} ring-4 ring-slate-100"></div>
                    @if (!$loop->last)
                        <div class="absolute left-[5px] top-5 bottom-0 w-px bg-slate-200"></div>
                    @endif

                    <div class="rounded-2xl border border-slate-200 p-4 sm:p-5 hover:border-emerald-200 hover:shadow-sm transition">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                                    {{ ($item->waktu_murajaah ?? $item->created_at)?->format('d F Y') ?? '-' }}
                                </p>
                                <h4 class="text-base font-bold text-navy-900 mt-1">
                                    {{ $item->materi ?? 'Materi murajaah' }}
                                </h4>
                                @if ($item->cakupan)
                                    <p class="text-sm text-slate-500 mt-1">{{ $item->cakupan }}</p>
                                @endif
                            </div>

                            <span class="inline-flex items-center gap-2 w-fit px-3 py-1.5 rounded-full border text-xs font-semibold {{ $badge }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $dot }}"></span>
                                {{ $item->tingkat ?: 'Belum dinilai' }}
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-4">
                            <div class="rounded-xl bg-slate-50 p-3">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Metode</p>
                                <p class="text-sm font-semibold text-slate-700 mt-1">{{ $item->metode ?? '-' }}</p>
                            </div>
                            <div class="rounded-xl bg-slate-50 p-3">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Waktu</p>
                                <p class="text-sm font-semibold text-slate-700 mt-1">
                                    {{ ($item->waktu_murajaah ?? $item->created_at)?->format('H:i') ?? '-' }}
                                </p>
                            </div>
                        </div>

                        @if ($item->catatan)
                            <div class="mt-4 rounded-xl border border-emerald-100 bg-emerald-50/50 p-3.5">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Catatan Guru</p>
                                <p class="text-sm text-slate-600 mt-1">{{ $item->catatan }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-12 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto text-2xl">?</div>
                    <h4 class="font-bold text-navy-900 mt-4">Belum Ada Riwayat Murajaah</h4>
                    <p class="text-sm text-slate-500 mt-1 max-w-sm mx-auto">
                        Catatan murajaah akan muncul di sini setelah guru melakukan evaluasi.
                    </p>
                </div>
            @endforelse
        </div>

        @if ($murajaahs->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $murajaahs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
