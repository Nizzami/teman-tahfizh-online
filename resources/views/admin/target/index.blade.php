@extends('layouts.admin')

@section('title', 'Target Hafalan')
@section('page_title', 'Target Hafalan')

@section('content')
<div class="space-y-6">

    {{-- Header & Tombol Aksi --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-navy-900">Monitoring Target Hafalan Santri</h2>
            <p class="text-sm text-slate-500 mt-0.5">
                Tetapkan target surah atau juz per periode dan pantau kesesuaian progres hafalan santri.
            </p>
        </div>

        <button type="button"
                onclick="toggleModal('modal-tambah-target', true)"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-emerald-600 hover:bg-emerald-500 text-white transition shadow-xs shrink-0">
            <span>+ Atur Target Baru</span>
        </button>
    </div>

    {{-- Kartu Statistik Ringkas --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Target Aktif</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">248</p>
            <p class="text-xs text-slate-500 mt-1">Periode Desember 2026</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tercapai / On Track</p>
            <p class="text-2xl font-bold text-emerald-600 mt-2">204</p>
            <p class="text-xs text-emerald-600 font-medium mt-1">82,2% dari total santri</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Hampir Tuntas</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">25</p>
            <p class="text-xs text-slate-500 mt-1">Capaian 75%–99% target</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Di Bawah Target</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">19</p>
            <p class="text-xs text-slate-500 mt-1">Perlu evaluasi &amp; pendampingan</p>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 flex flex-col sm:flex-row gap-3">
        <input type="text"
               placeholder="Cari nama santri, kelas, atau target surah/juz..."
               class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">

        <select class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 bg-white focus:outline-none focus:border-emerald-500">
            <option value="">Semua Periode</option>
            <option value="2026-12">Desember 2026</option>
            <option value="2026-11">November 2026</option>
        </select>

        <select class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 bg-white focus:outline-none focus:border-emerald-500">
            <option value="">Semua Status Target</option>
            <option value="on-track">On Track</option>
            <option value="tuntas">Tuntas</option>
            <option value="tertinggal">Perlu Evaluasi</option>
        </select>
    </div>

    {{-- Tabel Target Hafalan --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs font-semibold border-b border-slate-200/80">
                        <th class="py-3.5 px-5">Santri &amp; Kelas</th>
                        <th class="py-3.5 px-5">Target Periode</th>
                        <th class="py-3.5 px-5">Tenggat</th>
                        <th class="py-3.5 px-5">Ketercapaian</th>
                        <th class="py-3.5 px-5">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach ($targets as $target)
                        @php
                            $persen = min(100, max(0, (int) $target['persen']));
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 px-5">
                                <p class="font-semibold text-navy-900">{{ $target['santri'] }}</p>
                                <p class="text-xs text-slate-400">{{ $target['kelas'] }}</p>
                            </td>
                            <td class="py-3.5 px-5">
                                <p class="font-medium text-navy-900">{{ $target['target_materi'] }}</p>
                                <p class="text-xs text-slate-400">{{ $target['periode'] }}</p>
                            </td>
                            <td class="py-3.5 px-5 text-slate-600">{{ $target['tenggat'] }}</td>
                            <td class="py-3.5 px-5">
                                <div class="w-40">
                                    <div class="flex justify-between text-xs font-semibold text-navy-900 mb-1">
                                        <span>{{ $target['realisasi'] }}</span>
                                        <span class="text-emerald-600">{{ $persen }}%</span>
                                    </div>
                                    <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $persen }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-5">
                                @if ($target['status'] === 'Tuntas' || $target['status'] === 'On Track')
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                        {{ $target['status'] }}
                                    </span>
                                @else
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-navy-900/10 text-navy-900">
                                        {{ $target['status'] }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <button type="button" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">
                                    Ubah Target
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- Modal Atur Target Baru (UI Preview) --}}
<div id="modal-tambah-target" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4">
    <div class="bg-white border border-slate-200 rounded-2xl max-w-lg w-full overflow-hidden shadow-lg">
        <div class="px-6 py-4 bg-navy-900 text-white flex items-center justify-between">
            <h3 class="text-sm font-bold">Atur Target Hafalan Baru</h3>
            <button type="button" onclick="toggleModal('modal-tambah-target', false)" class="text-slate-400 hover:text-white text-sm">✕</button>
        </div>

        <form class="p-6 space-y-4" onsubmit="event.preventDefault(); toggleModal('modal-tambah-target', false);">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Santri / Kelas</label>
                    <input type="text" required placeholder="Contoh: Muhammad Ali (Juz 30 - A)"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Periode</label>
                    <input type="text" value="Desember 2026"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Target Surah / Juz</label>
                    <input type="text" required placeholder="Contoh: An-Naba s.d. At-Takwir"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Tenggat Waktu</label>
                    <input type="date"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="toggleModal('modal-tambah-target', false)"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold">
                    Simpan Target
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleModal(id, show) {
        const el = document.getElementById(id);
        if (!el) return;
        if (show) {
            el.classList.remove('hidden');
            el.classList.add('flex');
        } else {
            el.classList.add('hidden');
            el.classList.remove('flex');
        }
    }
</script>
@endpush