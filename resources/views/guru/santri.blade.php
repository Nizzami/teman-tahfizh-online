@extends('layouts.guru')

@section('title', 'Santri Binaan')
@section('page_title', 'Santri Binaan')

@section('content')
<div class="space-y-6">

    {{-- 4 Kartu Ringkasan Santri Binaan --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Santri Binaan</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">{{ $totalBinaan }}</p>
            <p class="text-xs text-slate-500 mt-1.5">Santri terdaftar dalam binaan</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Mutqin / Lancar</p>
            <p class="text-2xl font-bold text-emerald-600 mt-2">{{ $totalMutqin }}</p>
            <p class="text-xs text-slate-500 mt-1.5">Hafalan terjaga dengan baik</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Perlu Ulang</p>
            <p class="text-2xl font-bold text-amber-600 mt-2">{{ $totalUlang }}</p>
            <p class="text-xs text-slate-500 mt-1.5">Perlu murajaah tambahan</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Rata-Rata Capaian</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">{{ $avgProgress }}%</p>
            <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden mt-2.5">
                <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $avgProgress }}%"></div>
            </div>
        </div>
    </div>

    {{-- Header Pencarian & Filter --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-navy-900">Daftar Santri Binaan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Pantau posisi hafalan terakhir, progres target, dan detail santri binaan.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <input type="text"
                   id="search-santri-binaan"
                   oninput="filterSantriBinaan()"
                   placeholder="Cari nama, kelas, atau surah..."
                   class="rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-navy-900 focus:outline-none focus:border-emerald-500">

            <select id="filter-status-santri"
                    onchange="filterSantriBinaan()"
                    class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 bg-white focus:outline-none focus:border-emerald-500">
                <option value="all">Semua Status</option>
                <option value="mutqin">Mutqin / Lancar</option>
                <option value="ulang">Perlu Ulang</option>
            </select>
        </div>
    </div>

    {{-- Tabel Santri Binaan --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs font-semibold border-b border-slate-200/80">
                        <th class="py-3 px-5">Nama Santri</th>
                        <th class="py-3 px-5">Kelas / Halaqah</th>
                        <th class="py-3 px-5">Hafalan Terakhir</th>
                        <th class="py-3 px-5">Capaian Target</th>
                        <th class="py-3 px-5">Status</th>
                        <th class="py-3 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="santri-binaan-tbody" class="divide-y divide-slate-100 text-sm">
                    @foreach ($santriList as $santri)
                        @php
                            $isUlang = $santri['status_key'] === 'ulang';
                            $badgeClass = $isUlang
                                ? 'bg-amber-50 text-amber-700'
                                : 'bg-emerald-50 text-emerald-700';
                            $barClass = $isUlang ? 'bg-amber-500' : 'bg-emerald-500';
                        @endphp
                        <tr class="santri-row hover:bg-slate-50/70" data-status="{{ $santri['status_key'] }}">
                            <td class="py-3.5 px-5 font-semibold text-navy-900">{{ $santri['nama'] }}</td>
                            <td class="py-3.5 px-5 text-slate-600">{{ $santri['kelas'] }}</td>
                            <td class="py-3.5 px-5 text-slate-600">{{ $santri['hafalan_terakhir'] }}</td>
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-2">
                                    <div class="w-24 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full {{ $barClass }} rounded-full" style="width: {{ $santri['progress'] }}%"></div>
                                    </div>
                                    <span class="text-xs font-semibold text-slate-700">{{ $santri['progress'] }}%</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-5">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                    {{ $santri['status_label'] }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                <button type="button"
                                        data-nama="{{ $santri['nama'] }}"
                                        data-kelas="{{ $santri['kelas'] }}"
                                        data-hafalan="{{ $santri['hafalan_terakhir'] }}"
                                        data-progress="{{ $santri['progress'] }}"
                                        data-status="{{ $santri['status_label'] }}"
                                        onclick="openDetailSantriModal(this)"
                                        class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold border border-slate-200 text-slate-700 hover:bg-slate-50 transition cursor-pointer">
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

{{-- Modal Detail Santri --}}
<div id="detail-santri-modal"
     onclick="if (event.target === this) closeDetailSantriModal()"
     class="hidden fixed inset-0 z-50 bg-slate-950/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-xl p-6 space-y-4">
        <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3">
            <div>
                <h3 id="modal-santri-nama" class="text-base font-bold text-navy-900">Detail Santri</h3>
                <p id="modal-santri-kelas" class="text-xs text-slate-500 mt-0.5">Halaqah</p>
            </div>
            <button type="button"
                    onclick="closeDetailSantriModal()"
                    class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer">
                ✕
            </button>
        </div>

        <div class="space-y-2.5 text-xs">
            <div class="flex items-center justify-between py-1.5 border-b border-slate-50">
                <span class="text-slate-500 font-medium">Hafalan Terakhir</span>
                <span id="modal-santri-hafalan" class="font-semibold text-navy-900">-</span>
            </div>
            <div class="flex items-center justify-between py-1.5 border-b border-slate-50">
                <span class="text-slate-500 font-medium">Capaian Target</span>
                <span id="modal-santri-progress" class="font-bold text-emerald-600">0%</span>
            </div>
            <div class="flex items-center justify-between py-1.5">
                <span class="text-slate-500 font-medium">Status Hafalan</span>
                <span id="modal-santri-status" class="font-semibold text-navy-900">-</span>
            </div>
        </div>

        <div class="pt-2 flex items-center justify-end gap-2">
            <a href="{{ route('guru.setoran') }}"
               class="px-4 py-2 rounded-xl text-xs font-semibold bg-emerald-600 hover:bg-emerald-500 text-white transition">
                Input Setoran
            </a>
            <button type="button"
                    onclick="closeDetailSantriModal()"
                    class="px-4 py-2 rounded-xl text-xs font-semibold border border-slate-200 text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function filterSantriBinaan() {
        const keyword = (document.getElementById('search-santri-binaan')?.value || '').toLowerCase().trim();
        const statusFilter = document.getElementById('filter-status-santri')?.value || 'all';
        const rows = document.querySelectorAll('#santri-binaan-tbody .santri-row');

        rows.forEach((row) => {
            const text = row.textContent.toLowerCase();
            const rowStatus = row.getAttribute('data-status') || '';
            const matchText = !keyword || text.includes(keyword);
            const matchStatus = statusFilter === 'all' || rowStatus === statusFilter;
            row.classList.toggle('hidden', !(matchText && matchStatus));
        });
    }

    function openDetailSantriModal(btn) {
        const modal = document.getElementById('detail-santri-modal');
        if (!modal || !btn) return;

        document.getElementById('modal-santri-nama').textContent = btn.getAttribute('data-nama') || 'Detail Santri';
        document.getElementById('modal-santri-kelas').textContent = btn.getAttribute('data-kelas') || '-';
        document.getElementById('modal-santri-hafalan').textContent = btn.getAttribute('data-hafalan') || '-';
        document.getElementById('modal-santri-progress').textContent = (btn.getAttribute('data-progress') || '0') + '%';
        document.getElementById('modal-santri-status').textContent = btn.getAttribute('data-status') || '-';

        modal.classList.remove('hidden');
    }

    function closeDetailSantriModal() {
        const modal = document.getElementById('detail-santri-modal');
        if (modal) modal.classList.add('hidden');
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeDetailSantriModal();
        }
    });
</script>
@endpush