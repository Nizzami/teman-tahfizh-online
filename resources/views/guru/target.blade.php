@extends('layouts.guru')

@section('title', 'Target Hafalan')
@section('page_title', 'Target Hafalan')

@section('content')
<div class="space-y-6">

    @if (session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-navy-900">Target Hafalan Baru & Murajaah Bulanan</h2>
            <p class="text-sm text-slate-500 mt-0.5">Tetapkan target hafalan baru (per juz) serta target murajaah (juz apa saja & diulang berapa kali) per bulan.</p>
        </div>
        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70 shrink-0">
            Periode: {{ $bulanAktif ?? now()->translatedFormat('F Y') }}
        </span>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6">
        <h3 class="text-base font-bold text-navy-900">Atur Target Bulanan Santri</h3>
        <p class="text-xs text-slate-500 mt-0.5">Contoh: Target hafalan baru 2 Juz, Murajaah 5 Juz (Juz 30, 29, 28, 27, 26) diulang 3x.</p>

        <form method="POST" action="{{ route('guru.target.store') }}" class="mt-4 space-y-4">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Santri</label>
                    <select id="selectSantriTarget" name="santri_profile_id" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-900 focus:border-emerald-500 focus:outline-none">
                        @forelse ($santriOptions ?? [] as $opt)
                            <option value="{{ $opt['id'] }}" {{ (string) old('santri_profile_id', $santriOptions[0]['id'] ?? '') === (string) $opt['id'] ? 'selected' : '' }}>
                                {{ $opt['label'] }}
                            </option>
                        @empty
                            <option value="">Belum ada santri binaan</option>
                        @endforelse
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Target Hafalan Baru / Bulan</label>
                    <input type="text" id="inputTargetHafalanJuz" name="target_hafalan_juz"
                           value="{{ old('target_hafalan_juz', '2 Juz') }}"
                           placeholder="Contoh: 2 Juz"
                           class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-900 focus:border-emerald-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Target Murajaah / Bulan</label>
                    <input type="text" id="inputTargetMurajaahJuz" name="target_murajaah_juz"
                           value="{{ old('target_murajaah_juz', '5 Juz') }}"
                           placeholder="Contoh: 5 Juz"
                           class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-900 focus:border-emerald-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Juz Apa Saja yang Dimurajaahkan</label>
                    <input type="text" id="inputDaftarJuzMurajaah" name="daftar_juz_murajaah"
                           value="{{ old('daftar_juz_murajaah', 'Juz 30, Juz 29, Juz 28, Juz 27, Juz 26') }}"
                           placeholder="Contoh: Juz 30, Juz 29, Juz 28, Juz 27, Juz 26"
                           class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-900 focus:border-emerald-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Diulang Berapa Kali (per Juz)</label>
                    <input type="number" min="1" max="100" id="inputFrekuensiUlang" name="frekuensi_ulang_murajaah"
                           value="{{ old('frekuensi_ulang_murajaah', 3) }}"
                           placeholder="Contoh: 3"
                           class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-900 focus:border-emerald-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Rincian / Fokus Hafalan Baru</label>
                    <input type="text" id="inputFokusHafalanBaru" name="fokus_hafalan_baru"
                           value="{{ old('fokus_hafalan_baru') }}"
                           placeholder="Contoh: Juz 28 dan Juz 29"
                           class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-900 focus:border-emerald-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Catatan Pembinaan</label>
                    <input type="text" id="inputCatatanTarget" name="catatan"
                           value="{{ old('catatan') }}"
                           placeholder="Contoh: Fokus mutqin juz lama sebelum naik juz baru"
                           class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-900 focus:border-emerald-500 focus:outline-none">
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                <span class="text-xs text-slate-400">Target tersimpan per santri untuk periode bulan berjalan.</span>
                <button type="submit"
                        class="inline-flex items-center justify-center rounded-xl bg-emerald-600 hover:bg-emerald-500 px-5 py-2.5 text-sm font-semibold text-white transition">
                    Simpan Target Bulanan
                </button>
            </div>
        </form>
    </div>

    <div class="space-y-4">
        @forelse ($targetItems ?? [] as $item)
            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
                    <div class="space-y-1">
                        <p class="text-sm font-bold text-navy-900">
                            {{ $item['nama'] }} <span class="text-xs font-medium text-slate-500">({{ $item['kelas'] }})</span>
                        </p>
                        <p class="text-xs font-semibold text-emerald-700">
                            Target Hafalan Baru: {{ $item['target_hafalan_juz'] }} ({{ $item['fokus_hafalan_baru'] }})
                        </p>
                        <p class="text-xs font-semibold text-navy-900">
                            Target Murajaah: {{ $item['target_murajaah_juz'] }} — {{ $item['daftar_juz_murajaah'] }} (diulang {{ $item['frekuensi_ulang_murajaah'] }}x)
                        </p>
                        <p class="text-xs text-slate-500">
                            Catatan: {{ $item['catatan'] }}
                        </p>
                    </div>
                    @if (!empty($item['diperbarui_pada']))
                        <span class="text-[11px] text-slate-400 shrink-0">Update: {{ $item['diperbarui_pada'] }}</span>
                    @endif
                </div>

                <div>
                    <div class="flex items-center justify-between text-xs mb-1.5">
                        <span class="font-semibold text-slate-700">
                            Hafalan Baru Bulan Ini ({{ $item['target_hafalan_juz'] }})
                        </span>
                        <span class="font-semibold text-emerald-600">
                            {{ $item['jumlah_setoran_bulan'] }}x setoran • {{ $item['realisasi_ayat'] }} ayat tercatat
                        </span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full bg-emerald-500 transition-all" style="width: {{ $item['persen_hafalan'] }}%"></div>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between text-xs mb-1.5">
                        <span class="font-semibold text-slate-700">
                            Murajaah {{ $item['target_murajaah_juz'] }} (diulang {{ $item['frekuensi_ulang_murajaah'] }}x)
                        </span>
                        <span class="font-semibold {{ $item['persen_murajaah'] >= 50 ? 'text-emerald-600' : 'text-amber-600' }}">
                            {{ $item['jumlah_murajaah_bulan'] }} sesi murajaah bulan ini ({{ $item['persen_murajaah'] }}% dari target {{ $item['total_target_ulangan_sesi'] }} sesi)
                        </span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full {{ $item['persen_murajaah'] >= 50 ? 'bg-emerald-500' : 'bg-amber-400' }} transition-all"
                             style="width: {{ $item['persen_murajaah'] }}%"></div>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 text-center text-xs text-slate-500">
                Belum ada data santri binaan yang terdaftar.
            </div>
        @endforelse
    </div>

</div>

<script>
(function () {
    const existingTargets = @json($savedTargets ?? []);
    const selectSantri = document.getElementById('selectSantriTarget');
    const inputHafalanJuz = document.getElementById('inputTargetHafalanJuz');
    const inputFokusHafalan = document.getElementById('inputFokusHafalanBaru');
    const inputMurajaahJuz = document.getElementById('inputTargetMurajaahJuz');
    const inputDaftarJuz = document.getElementById('inputDaftarJuzMurajaah');
    const inputFrekuensi = document.getElementById('inputFrekuensiUlang');
    const inputCatatan = document.getElementById('inputCatatanTarget');

    function fillTargetForSantri() {
        if (!selectSantri) return;
        const id = String(selectSantri.value || '');
        const item = existingTargets[id];
        if (!item) return;

        if (inputHafalanJuz && item.target_hafalan_juz) inputHafalanJuz.value = item.target_hafalan_juz;
        if (inputFokusHafalan && item.fokus_hafalan_baru) inputFokusHafalan.value = item.fokus_hafalan_baru;
        if (inputMurajaahJuz && item.target_murajaah_juz) inputMurajaahJuz.value = item.target_murajaah_juz;
        if (inputDaftarJuz && item.daftar_juz_murajaah) inputDaftarJuz.value = item.daftar_juz_murajaah;
        if (inputFrekuensi && item.frekuensi_ulang_murajaah) inputFrekuensi.value = item.frekuensi_ulang_murajaah;
        if (inputCatatan && typeof item.catatan === 'string') inputCatatan.value = item.catatan;
    }

    if (selectSantri) {
        selectSantri.addEventListener('change', fillTargetForSantri);
        fillTargetForSantri();
    }
})();
</script>
@endsection