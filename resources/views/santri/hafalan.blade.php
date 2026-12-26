@extends('layouts.santri')

@section('title', 'Progres Hafalan')
@section('page_title', 'Progres Hafalan')

@section('content')
@php
    $totalAyat = $setorans->getCollection()->sum('jumlah_ayat');
    $persen = min(100, max(0, (int) ($profil->capaian_persen ?? 0)));
@endphp

<div class="space-y-6">

    <div class="relative overflow-hidden rounded-3xl bg-navy-900 p-6 sm:p-8 text-white">
        <div class="absolute -right-12 -top-16 w-64 h-64 rounded-full bg-emerald-500/10"></div>
        <div class="absolute right-24 -bottom-24 w-56 h-56 rounded-full bg-emerald-400/10"></div>

        <div class="relative z-10">
            <div class="flex items-center gap-2 text-emerald-300 text-xs font-semibold">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                PERJALANAN HAFALAN
            </div>

            <h2 class="text-2xl sm:text-3xl font-bold mt-3">
                Terus Jaga Hafalanmu.
            </h2>
            <p class="text-sm text-slate-300 mt-2 max-w-xl">
                Setiap ayat yang dihafal adalah langkah berharga. Pantau perkembangan setoranmu di sini.
            </p>

            <div class="mt-7 grid grid-cols-2 sm:grid-cols-3 gap-4">
                <div class="rounded-2xl bg-white/10 border border-white/10 p-4">
                    <p class="text-xs text-slate-300">Capaian Hafalan</p>
                    <p class="text-2xl font-bold mt-2">{{ $profil->capaian_label ?? '0 Juz' }}</p>
                </div>
                <div class="rounded-2xl bg-white/10 border border-white/10 p-4">
                    <p class="text-xs text-slate-300">Total Setoran</p>
                    <p class="text-2xl font-bold mt-2">{{ $setorans->total() }}</p>
                </div>
                <div class="col-span-2 sm:col-span-1 rounded-2xl bg-white/10 border border-white/10 p-4">
                    <p class="text-xs text-slate-300">Progres Target</p>
                    <p class="text-2xl font-bold mt-2">{{ $persen }}%</p>
                </div>
            </div>

            <div class="mt-5">
                <div class="flex justify-between text-xs text-slate-300 mb-2">
                    <span>Perkembangan target hafalan</span>
                    <span>{{ $persen }}%</span>
                </div>
                <div class="h-2 rounded-full bg-white/15 overflow-hidden">
                    <div class="h-full rounded-full bg-emerald-400" style="width: {{ $persen }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white border border-slate-200 rounded-2xl p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                <span>?</span>
            </div>
            <div>
                <p class="text-xs text-slate-500">Total Ayat Disetorkan</p>
                <p class="text-xl font-bold text-navy-900">{{ number_format($totalAyat) }} <span class="text-xs font-medium text-slate-400">ayat</span></p>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                <span>?</span>
            </div>
            <div>
                <p class="text-xs text-slate-500">Riwayat Tersimpan</p>
                <p class="text-xl font-bold text-navy-900">{{ $setorans->total() }} <span class="text-xs font-medium text-slate-400">setoran</span></p>
            </div>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
        <div class="px-5 sm:px-6 py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h3 class="font-bold text-navy-900">Riwayat Setoran Hafalan</h3>
                <p class="text-xs text-slate-500 mt-1">Catatan setoran yang telah disimak oleh guru</p>
            </div>
            <span class="text-xs font-semibold text-slate-500 bg-slate-100 rounded-full px-3 py-1.5 w-fit">
                {{ $setorans->total() }} catatan
            </span>
        </div>

        <div class="p-5 sm:p-6">
            @forelse ($setorans as $item)
                @php
                    $predikat = strtolower($item->predikat ?? '');
                    if (str_contains($predikat, 'lancar') || str_contains($predikat, 'mutqin')) {
                        $badge = 'bg-emerald-50 text-emerald-700 border-emerald-100';
                        $dot = 'bg-emerald-500';
                    } elseif (str_contains($predikat, 'ulang')) {
                        $badge = 'bg-red-50 text-red-700 border-red-100';
                        $dot = 'bg-red-500';
                    } else {
                        $badge = 'bg-amber-50 text-amber-700 border-amber-100';
                        $dot = 'bg-amber-500';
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
                                    {{ ($item->waktu_setor ?? $item->created_at)?->format('d F Y') ?? '-' }}
                                </p>
                                <h4 class="text-base font-bold text-navy-900 mt-1">
                                    {{ $item->surah_nama ?? 'Surah belum dicatat' }}
                                </h4>
                                <p class="text-sm text-slate-500 mt-1">
                                    Ayat {{ $item->ayat_awal ?? '-' }}�{{ $item->ayat_akhir ?? '-' }}
                                    <span class="text-slate-300 mx-1">�</span>
                                    {{ $item->jumlah_ayat ?? '-' }} ayat
                                </p>
                            </div>

                            <span class="inline-flex items-center gap-2 w-fit px-3 py-1.5 rounded-full border text-xs font-semibold {{ $badge }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $dot }}"></span>
                                {{ $item->predikat ?? 'Belum dinilai' }}
                            </span>
                        </div>

                        @if ($item->catatan)
                            <div class="mt-4 bg-slate-50 rounded-xl p-3.5">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Catatan Guru</p>
                                <p class="text-sm text-slate-600 mt-1">{{ $item->catatan }}</p>
                            </div>
                        @endif

                        <div class="flex justify-end mt-3">
                            <span class="text-[11px] text-slate-400">
                                {{ ($item->waktu_setor ?? $item->created_at)?->format('H:i') ?? '' }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-12 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto text-2xl">
                        ?
                    </div>
                    <h4 class="font-bold text-navy-900 mt-4">Belum Ada Setoran</h4>
                    <p class="text-sm text-slate-500 mt-1 max-w-sm mx-auto">
                        Riwayat setoran hafalanmu akan muncul di sini setelah guru mencatat hasil penyimakan.
                    </p>
                </div>
            @endforelse
        </div>

        @if ($setorans->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $setorans->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
