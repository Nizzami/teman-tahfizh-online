@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard')

@section('content')
<div class="space-y-6">

    {{-- Ringkasan Sambutan --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                Ringkasan Aktivitas Tahfizh
            </span>
            <h2 class="text-xl font-bold text-navy-900 mt-2">Assalamu'alaikum, Admin</h2>
            <p class="text-sm text-slate-500 mt-0.5">
                Pantau progres setoran hafalan, murajaah, dan kelas tahfizh secara real-time.
            </p>
        </div>

        <a href="{{ route('admin.setoran') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-emerald-600 hover:bg-emerald-500 text-white transition shadow-xs shrink-0">
            Lihat Setoran Terbaru
        </a>
    </div>

    {{-- 4 Kartu Metrik Utama --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Santri Aktif</p>
            <p id="metric-total-santri" class="text-2xl font-bold text-navy-900 mt-2">248</p>
            <p class="text-xs text-emerald-600 font-medium mt-1.5">+12 santri bulan ini</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Guru / Musyrif</p>
            <p id="metric-total-santri" class="text-2xl font-bold text-navy-900 mt-2"><span id="metric-total-guru">18</span></p>
            <p class="text-xs text-slate-500 mt-1.5"><span id="metric-total-guru-sub">14 kelas tahfizh berjalan</span></p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Setoran Hari Ini</p>
            <p id="metric-total-santri" class="text-2xl font-bold text-navy-900 mt-2">64</p>
            <p class="text-xs text-emerald-600 font-medium mt-1.5">58 tuntas • 6 ulang</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Murajaah Pekan Ini</p>
            <p id="metric-total-santri" class="text-2xl font-bold text-navy-900 mt-2">89%</p>
            <p class="text-xs text-slate-500 mt-1.5">Dari target mingguan santri</p>
        </div>
    </div>

    {{-- Tabel Ringkas Aktivitas Terbaru --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200/80 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-navy-900">Setoran & Murajaah Terakhir</h3>
                <p class="text-xs text-slate-500">Contoh tampilan data ringkas sebelum dihubungkan ke database</p>
            </div>
            <a href="{{ route('admin.laporan') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">
                Semua Laporan →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs font-semibold border-b border-slate-200/80">
                        <th class="py-3 px-5">Santri</th>
                        <th class="py-3 px-5">Kelas</th>
                        <th class="py-3 px-5">Surah / Ayat</th>
                        <th class="py-3 px-5">Jenis</th>
                        <th class="py-3 px-5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 px-5 font-medium text-navy-900">Muhammad Ali</td>
                        <td class="py-3.5 px-5 text-slate-600">Juz 30 - A</td>
                        <td class="py-3.5 px-5 text-slate-600">An-Naba : 1–20</td>
                        <td class="py-3.5 px-5 text-slate-600">Setoran Baru</td>
                        <td class="py-3.5 px-5">
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                Mutqin
                            </span>
                        </td>
                    </tr>
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 px-5 font-medium text-navy-900">Aisyah Zahra</td>
                        <td class="py-3.5 px-5 text-slate-600">Juz 29 - B</td>
                        <td class="py-3.5 px-5 text-slate-600">Al-Mulk : 1–30</td>
                        <td class="py-3.5 px-5 text-slate-600">Murajaah</td>
                        <td class="py-3.5 px-5">
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                Lancar
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
@push('scripts')
<script>
    const REALTIME_SANTRI_URL = "{{ route('admin.dashboard.santri-aktif') }}";

    async function refreshSantriAktifRealtime() {
        try {
            const res = await fetch(REALTIME_SANTRI_URL, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                cache: 'no-store'
            });
            if (!res.ok) return;
            const data = await res.json();

            const countEl = document.getElementById('metric-total-santri');
            if (countEl && data.total_santri_aktif !== undefined) {
                countEl.textContent = Number(data.total_santri_aktif).toLocaleString('id-ID');
            }

            const subEl = document.getElementById('metric-total-santri-sub');
            if (subEl && data.sub_text) {
                subEl.textContent = data.sub_text;
            }

            const updEl = document.getElementById('realtime-last-update');
            if (updEl && data.updated_at) {
                updEl.textContent = 'Update: ' + data.updated_at;
            }
        } catch (e) {
            // Abaikan error jaringan sementara
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        refreshSantriAktifRealtime();
        setInterval(() => {
            if (!document.hidden) {
                refreshSantriAktifRealtime();
            }
        }, 15000);
    });
</script>
<script>
    const REALTIME_GURU_URL = "{{ route('admin.dashboard.guru-musyrif') }}";

    async function refreshGuruMusyrifRealtime() {
        try {
            const res = await fetch(REALTIME_GURU_URL, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                cache: 'no-store'
            });
            if (!res.ok) return;
            const data = await res.json();

            const guruEl = document.getElementById('metric-total-guru');
            if (guruEl && data.total_guru !== undefined) {
                guruEl.textContent = Number(data.total_guru).toLocaleString('id-ID');
            }

            const subEl = document.getElementById('metric-total-guru-sub');
            if (subEl && data.sub_text) {
                subEl.textContent = data.sub_text;
            }

            const updEl = document.getElementById('realtime-last-update');
            if (updEl && data.updated_at) {
                updEl.textContent = 'Update: ' + data.updated_at;
            }
        } catch (e) {
            // Abaikan error jaringan sementara
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        refreshGuruMusyrifRealtime();
        setInterval(() => {
            if (!document.hidden) {
                refreshGuruMusyrifRealtime();
            }
        }, 15000);
    });
</script>
@endpush