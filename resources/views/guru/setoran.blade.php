@extends('layouts.guru')

@section('title', 'Setoran Hafalan')
@section('page_title', 'Setoran Hafalan')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    {{-- Form Catat Setoran --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 h-fit">
        <h2 class="text-sm font-bold text-navy-900">Catat Setoran Hafalan</h2>
        <p class="text-xs text-slate-500 mt-0.5">Tambahkan catatan ziyadah santri pada daftar sesi ini.</p>

        <form id="form-setoran-guru" onsubmit="tambahBarisSetoran(event)" class="mt-4 space-y-3.5">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Santri</label>
                <select id="input-santri-setoran" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-navy-900 bg-white focus:outline-none focus:border-emerald-500">
                    <option value="Muhammad Ali (Juz 30 - A)">Muhammad Ali (Juz 30 - A)</option>
                    <option value="Salman Al-Farisi (Juz 30 - A)">Salman Al-Farisi (Juz 30 - A)</option>
                    <option value="Bilal Rabah (Juz 29 - B)">Bilal Rabah (Juz 29 - B)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Surah</label>
                <input type="text" id="input-surah-setoran" required placeholder="Contoh: An-Naba" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-navy-900 focus:outline-none focus:border-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Rentang Ayat</label>
                <input type="text" id="input-ayat-setoran" required placeholder="Contoh: 1–30" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-navy-900 focus:outline-none focus:border-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Predikat</label>
                <select id="input-predikat-setoran" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-navy-900 bg-white focus:outline-none focus:border-emerald-500">
                    <option value="Mutqin">Mutqin</option>
                    <option value="Lancar">Lancar</option>
                    <option value="Perlu Ulang">Perlu Ulang</option>
                </select>
            </div>

            <button type="submit" class="w-full rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold py-2.5 px-4 transition cursor-pointer">
                Simpan Setoran
            </button>
        </form>
    </div>

    {{-- Tabel Riwayat Setoran --}}
    <div class="xl:col-span-2 bg-white border border-slate-200/80 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200/80 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-navy-900">Riwayat Setoran Santri</h3>
                <p class="text-xs text-slate-500">Catatan setoran hafalan terbaru</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs font-semibold border-b border-slate-200/80">
                        <th class="py-3 px-5">Santri</th>
                        <th class="py-3 px-5">Surah & Ayat</th>
                        <th class="py-3 px-5">Predikat</th>
                        <th class="py-3 px-5">Waktu</th>
                    </tr>
                </thead>
                <tbody id="riwayat-setoran-tbody" class="divide-y divide-slate-100 text-sm">
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 px-5 font-semibold text-navy-900">Muhammad Ali (Juz 30 - A)</td>
                        <td class="py-3.5 px-5 text-slate-600">An-Naba : 1–25</td>
                        <td class="py-3.5 px-5">
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">Mutqin</span>
                        </td>
                        <td class="py-3.5 px-5 text-xs text-slate-500">Hari ini</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function escapeGuruHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function tambahBarisSetoran(event) {
        event.preventDefault();
        const santri = document.getElementById('input-santri-setoran')?.value || '';
        const surah = document.getElementById('input-surah-setoran')?.value.trim() || '';
        const ayat = document.getElementById('input-ayat-setoran')?.value.trim() || '';
        const predikat = document.getElementById('input-predikat-setoran')?.value || 'Lancar';
        const tbody = document.getElementById('riwayat-setoran-tbody');
        if (!tbody || !surah || !ayat) return;

        const isUlang = predikat.toLowerCase().includes('ulang');
        const badgeClass = isUlang ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700';
        const nowTime = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });

        const tr = document.createElement('tr');
        tr.className = 'hover:bg-slate-50/70';
        tr.innerHTML = `
            <td class="py-3.5 px-5 font-semibold text-navy-900">${escapeGuruHtml(santri)}</td>
            <td class="py-3.5 px-5 text-slate-600">${escapeGuruHtml(surah)} : ${escapeGuruHtml(ayat)}</td>
            <td class="py-3.5 px-5"><span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold ${badgeClass}">${escapeGuruHtml(predikat)}</span></td>
            <td class="py-3.5 px-5 text-xs text-slate-500">${escapeGuruHtml(nowTime)}</td>
        `;
        tbody.prepend(tr);
        document.getElementById('input-surah-setoran').value = '';
        document.getElementById('input-ayat-setoran').value = '';
    }
</script>
@endpush