@extends('layouts.admin')

@section('title', 'Murajaah')
@section('page_title', 'Murajaah')

@section('content')
<div class="space-y-6">

    {{-- Header & Tombol Aksi --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-navy-900">Monitoring Murajaah Hafalan</h2>
            <p class="text-sm text-slate-500 mt-0.5">
                Pantau pengulangan hafalan lama santri, tingkat kelancaran, dan konsistensi penjagaan juz.
            </p>
        </div>

        <button type="button"
                onclick="toggleModal('modal-catat-murajaah', true)"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-emerald-600 hover:bg-emerald-500 text-white transition shadow-xs shrink-0">
            <span>+ Catat Murajaah</span>
        </button>
    </div>

    {{-- Kartu Statistik Ringkas --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Murajaah Hari Ini</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">{{ $statsMurajaah['hari_ini'] ?? 0 }}</p>
            <p class="text-xs text-emerald-600 font-medium mt-1">Sesi mandiri &amp; disimak</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Sangat Lancar</p>
            <p class="text-2xl font-bold text-emerald-600 mt-2">{{ $statsMurajaah['sangat_lancar'] ?? 0 }}</p>
            <p class="text-xs text-slate-500 mt-1">75% minim koreksi</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Perlu Diulang</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">{{ $statsMurajaah['perlu_diulang'] ?? 0 }}</p>
            <p class="text-xs text-slate-500 mt-1">Butuh pengulangan juz lama</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Konsistensi Pekan Ini</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">{{ $statsMurajaah['konsistensi_pekan'] ?? 0 }}%</p>
            <p class="text-xs text-slate-500 mt-1">Dari jadwal murajaah aktif</p>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 flex flex-col sm:flex-row gap-3">
        <input type="text"
               placeholder="Cari nama santri, juz/surah murajaah, atau penyimak..."
               class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">

        <select class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 bg-white focus:outline-none focus:border-emerald-500">
            <option value="">Semua Tingkat</option>
            <option value="Sangat Lancar">Sangat Lancar</option>
            <option value="Lancar">Lancar</option>
            <option value="Perlu Ulang">Perlu Ulang</option>
        </select>

        <select class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 bg-white focus:outline-none focus:border-emerald-500">
            <option value="">Semua Juz</option>
            <option value="30">Juz 30</option>
            <option value="29">Juz 29</option>
            <option value="1-3">Juz 1–3</option>
        </select>
    </div>

    {{-- Tabel Murajaah --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs font-semibold border-b border-slate-200/80">
                        <th class="py-3.5 px-5">Santri &amp; Waktu</th>
                        <th class="py-3.5 px-5">Materi Murajaah</th>
                        <th class="py-3.5 px-5">Metode / Penyimak</th>
                        <th class="py-3.5 px-5">Tingkat</th>
                        <th class="py-3.5 px-5">Catatan</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach ($murajaahs as $item)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 px-5">
                                <p class="font-semibold text-navy-900">{{ $item['santri'] }}</p>
                                <p class="text-xs text-slate-400">{{ $item['kelas'] }} • {{ $item['waktu'] }}</p>
                            </td>
                            <td class="py-3.5 px-5">
                                <p class="font-semibold text-navy-900">{{ $item['materi'] }}</p>
                                <p class="text-xs text-slate-500">{{ $item['cakupan'] }}</p>
                            </td>
                            <td class="py-3.5 px-5">
                                <p class="text-slate-700">{{ $item['metode'] }}</p>
                                <p class="text-xs text-slate-400">{{ $item['penyimak'] }}</p>
                            </td>
                            <td class="py-3.5 px-5">
                                @if ($item['tingkat'] === 'Sangat Lancar' || $item['tingkat'] === 'Lancar')
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                        {{ $item['tingkat'] }}
                                    </span>
                                @else
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-navy-900/10 text-navy-900">
                                        {{ $item['tingkat'] }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-xs text-slate-500 max-w-xs truncate">
                                {{ $item['catatan'] }}
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <button type="button" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">
                                    Detail
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- Modal Catat Murajaah (UI Preview) --}}
<div id="modal-catat-murajaah" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4">
    <div class="bg-white border border-slate-200 rounded-2xl max-w-lg w-full overflow-hidden shadow-lg">
        <div class="px-6 py-4 bg-navy-900 text-white flex items-center justify-between">
            <h3 class="text-sm font-bold">Catat Sesi Murajaah</h3>
            <button type="button" onclick="toggleModal('modal-catat-murajaah', false)" class="text-slate-400 hover:text-white text-sm">✕</button>
        </div>

        <form class="p-6 space-y-4" onsubmit="event.preventDefault(); toggleModal('modal-catat-murajaah', false);">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Santri</label>
                    <input type="text" required placeholder="Nama santri"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Materi Juz / Surah</label>
                    <input type="text" required placeholder="Contoh: Juz 30 (An-Naba - Ad-Duha)"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Metode</label>
                    <select class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:border-emerald-500">
                        <option>Disimak Guru</option>
                        <option>Tasmi' / Pasangan</option>
                        <option>Murajaah Mandiri</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Tingkat Kelancaran</label>
                    <select class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:border-emerald-500">
                        <option>Sangat Lancar</option>
                        <option>Lancar</option>
                        <option>Perlu Ulang</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-navy-900 mb-1">Catatan Evaluasi</label>
                <input type="text" placeholder="Opsional: bagian ayat yang tersendat..."
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="toggleModal('modal-catat-murajaah', false)"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold">
                    Simpan Murajaah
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