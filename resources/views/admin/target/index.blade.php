@extends('layouts.admin')

@section('title', 'Target Hafalan')
@section('page_title', 'Target Hafalan')

@section('content')
<div class="space-y-6">

    
    @if (session('success'))
        <div class="px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold space-y-1">
            @foreach ($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif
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
            <p class="text-2xl font-bold text-navy-900 mt-2">{{ $targets->count() }}</p>
            <p class="text-xs text-slate-500 mt-1">Periode Desember 2026</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tercapai / On Track</p>
            <p class="text-2xl font-bold text-emerald-600 mt-2">{{ $targets->whereIn('status', ['Tuntas', 'On Track'])->count() }}</p>
            <p class="text-xs text-emerald-600 font-medium mt-1">{{ $targets->count() > 0 ? number_format(($targets->whereIn('status', ['Tuntas', 'On Track'])->count() / $targets->count()) * 100, 1, ',', '.') : 0 }}% dari total santri</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Hampir Tuntas</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">{{ $targets->whereBetween('persen', [75, 99])->count() }}</p>
            <p class="text-xs text-slate-500 mt-1">Capaian 75%–99% target</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Di Bawah Target</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">{{ $targets->where('persen', '<', 75)->count() }}</p>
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
                        <th class="py-3.5 px-5">Hafalan Baru / Bulan</th>
                        <th class="py-3.5 px-5">Murajaah / Bulan</th>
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
                                <p class="font-semibold text-navy-900">{{ $target['target_hafalan_juz'] ?? $target['target_materi'] }}</p>
                                <p class="text-xs text-slate-500">Fokus: {{ $target['fokus_hafalan_baru'] ?? '-' }}</p>
                            </td>
                            <td class="py-3.5 px-5">
                                <p class="font-semibold text-navy-900">{{ $target['target_murajaah_juz'] ?? '5 Juz' }} ({{ $target['frekuensi_ulang_murajaah'] ?? 2 }}x)</p>
                                <p class="text-xs text-slate-500">{{ $target['daftar_juz_murajaah'] ?? '-' }}</p>
                            </td>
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
                                <button type="button"
                                        onclick="openUbahTarget(this)"
                                        data-santri-id="{{ $target['santri_id'] ?? '' }}"
                                        data-santri="{{ $target['santri'] }}"
                                        data-kelas="{{ $target['kelas'] }}"
                                        data-target-hafalan="{{ $target['target_hafalan_juz'] ?? '2 Juz' }}"
                                        data-fokus-hafalan="{{ $target['fokus_hafalan_baru'] ?? '' }}"
                                        data-target-murajaah="{{ $target['target_murajaah_juz'] ?? '5 Juz' }}"
                                        data-daftar-murajaah="{{ $target['daftar_juz_murajaah'] ?? '' }}"
                                        data-frekuensi-ulang="{{ $target['frekuensi_ulang_murajaah'] ?? 2 }}"
                                        data-catatan="{{ $target['catatan'] ?? '' }}"
                                        class="text-xs font-semibold text-emerald-600 hover:text-emerald-700 cursor-pointer">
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

        <form method="POST" action="{{ route('admin.target.store') }}" class="p-6 space-y-4">
            @csrf
            <input type="hidden" id="field-santri-id" name="santri_id">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Nama Santri</label>
                    <input type="text" id="field-santri-nama" name="santri_nama" required
                           placeholder="Nama Santri (Kelas)"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Target Hafalan Baru / Bulan</label>
                    <input type="text" id="field-target-hafalan" name="target_hafalan_juz" required
                           placeholder="Contoh: 2 Juz"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Target Murajaah / Bulan</label>
                    <input type="text" id="field-target-murajaah" name="target_murajaah_juz" required
                           placeholder="Contoh: 5 Juz"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Diulang Berapa Kali (per Juz)</label>
                    <input type="number" id="field-frekuensi-ulang" name="frekuensi_ulang_murajaah" min="1" value="2"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-navy-900 mb-1">Juz Apa Saja yang Dimurajaahkan</label>
                <input type="text" id="field-daftar-murajaah" name="daftar_juz_murajaah"
                       placeholder="Contoh: Juz 30, Juz 29"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Rincian / Fokus Hafalan Baru</label>
                    <input type="text" id="field-fokus-hafalan" name="fokus_hafalan_baru"
                           placeholder="Contoh: Juz 4 dan Juz 5"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Catatan Pembinaan</label>
                    <input type="text" id="field-catatan" name="catatan"
                           placeholder="Contoh: Mutqin Juz lama"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="toggleModal('modal-tambah-target', false)"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold cursor-pointer">
                    Simpan Target Bulanan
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

    function openUbahTarget(btn) {
        const idInput = document.getElementById('field-santri-id');
        if (idInput && btn.dataset.santriId) idInput.value = btn.dataset.santriId;
        const santri = btn.dataset.santri || '';
        const kelas = btn.dataset.kelas || '';

        toggleModal('modal-tambah-target', true);

        const modal = document.getElementById('modal-tambah-target');
        const heading = modal ? modal.querySelector('h3') : null;
        if (heading) heading.textContent = 'Ubah Target Bulanan — ' + santri;

        const setVal = (id, val) => {
            const el = document.getElementById(id);
            if (el) el.value = val ?? '';
        };

        setVal('field-santri-id', btn.dataset.santriId || '');
        setVal('field-santri-nama', santri + (kelas ? ' (' + kelas + ')' : ''));
        setVal('field-target-hafalan', btn.dataset.targetHafalan || '2 Juz');
        setVal('field-target-murajaah', btn.dataset.targetMurajaah || '5 Juz');
        setVal('field-daftar-murajaah', btn.dataset.daftarMurajaah || '');
        setVal('field-frekuensi-ulang', btn.dataset.frekuensiUlang || '2');
        setVal('field-fokus-hafalan', btn.dataset.fokusHafalan || '');
        setVal('field-catatan', btn.dataset.catatan || '');
    }
</script>
@endpush