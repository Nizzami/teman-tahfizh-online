@extends('layouts.admin')

@section('title', 'Jadwal')
@section('page_title', 'Jadwal')

@section('content')
<div class="space-y-6">

    {{-- Header & Tombol Aksi --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-navy-900">Jadwal Kegiatan Tahfizh</h2>
            <p class="text-sm text-slate-500 mt-0.5">
                Kelola jadwal halaqah rutin, sesi murajaah bersama, dan agenda evaluasi hafalan online.
            </p>
        </div>

        <button type="button"
                onclick="toggleModal('modal-tambah-jadwal', true)"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-emerald-600 hover:bg-emerald-500 text-white transition shadow-xs shrink-0">
            <span>+ Tambah Jadwal</span>
        </button>
    </div>

    {{-- Kartu Statistik Ringkas --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Sesi Pekan Ini</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">32</p>
            <p class="text-xs text-slate-500 mt-1">Senin s.d. Ahad (WIB)</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Jadwal Hari Ini</p>
            <p class="text-2xl font-bold text-emerald-600 mt-2">6</p>
            <p class="text-xs text-emerald-600 font-medium mt-1">4 halaqah • 2 murajaah</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Agenda Ujian / Tasmi'</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">2</p>
            <p class="text-xs text-slate-500 mt-1">Akhir pekan ini</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Status Sesi</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">Aktif</p>
            <p class="text-xs text-slate-500 mt-1">Zona waktu Asia/Jakarta</p>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 flex flex-col sm:flex-row gap-3">
        <input type="text"
               placeholder="Cari kegiatan, kelas, atau guru pengampu..."
               class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">

        <select class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 bg-white focus:outline-none focus:border-emerald-500">
            <option value="">Semua Hari</option>
            <option value="Senin">Senin</option>
            <option value="Selasa">Selasa</option>
            <option value="Rabu">Rabu</option>
            <option value="Kamis">Kamis</option>
            <option value="Jumat">Jumat</option>
            <option value="Sabtu">Sabtu</option>
        </select>

        <select class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 bg-white focus:outline-none focus:border-emerald-500">
            <option value="">Semua Jenis</option>
            <option value="Halaqah Setoran">Halaqah Setoran</option>
            <option value="Murajaah Bersama">Murajaah Bersama</option>
            <option value="Evaluasi">Evaluasi</option>
        </select>
    </div>

    {{-- Tabel Jadwal Kegiatan --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs font-semibold border-b border-slate-200/80">
                        <th class="py-3.5 px-5">Hari &amp; Waktu</th>
                        <th class="py-3.5 px-5">Kegiatan &amp; Kelas</th>
                        <th class="py-3.5 px-5">Jenis</th>
                        <th class="py-3.5 px-5">Pengampu</th>
                        <th class="py-3.5 px-5">Ruang / Kanal</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach ($jadwals as $jadwal)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 px-5">
                                <p class="font-semibold text-navy-900">{{ $jadwal['hari'] }}</p>
                                <p class="text-xs text-slate-500">{{ $jadwal['jam'] }} WIB</p>
                            </td>
                            <td class="py-3.5 px-5">
                                <p class="font-semibold text-navy-900">{{ $jadwal['kegiatan'] }}</p>
                                <p class="text-xs text-slate-400">Kelas: {{ $jadwal['kelas'] }}</p>
                            </td>
                            <td class="py-3.5 px-5">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $jadwal['jenis'] === 'Halaqah Setoran' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $jadwal['jenis'] }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-slate-700">{{ $jadwal['pengampu'] }}</td>
                            <td class="py-3.5 px-5 text-xs text-slate-600">{{ $jadwal['kanal'] }}</td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <button type="button" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">
                                    Edit
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- Modal Tambah Jadwal (UI Preview) --}}
<div id="modal-tambah-jadwal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4">
    <div class="bg-white border border-slate-200 rounded-2xl max-w-lg w-full overflow-hidden shadow-lg">
        <div class="px-6 py-4 bg-navy-900 text-white flex items-center justify-between">
            <h3 class="text-sm font-bold">Tambah Jadwal Kegiatan</h3>
            <button type="button" onclick="toggleModal('modal-tambah-jadwal', false)" class="text-slate-400 hover:text-white text-sm">✕</button>
        </div>

        <form class="p-6 space-y-4" onsubmit="event.preventDefault(); toggleModal('modal-tambah-jadwal', false);">
            <div>
                <label class="block text-xs font-semibold text-navy-900 mb-1">Nama Kegiatan</label>
                <input type="text" required placeholder="Contoh: Halaqah Setoran Pagi"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Hari</label>
                    <select class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:border-emerald-500">
                        <option>Senin</option>
                        <option>Selasa</option>
                        <option>Rabu</option>
                        <option>Kamis</option>
                        <option>Jumat</option>
                        <option>Sabtu</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Rentang Jam (WIB)</label>
                    <input type="text" required placeholder="Contoh: 16.00 - 17.30"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Kelas Terkait</label>
                    <input type="text" placeholder="Contoh: Juz 30 - A"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Pengampu</label>
                    <input type="text" placeholder="Nama ustadz/ustadzah"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="toggleModal('modal-tambah-jadwal', false)"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold">
                    Simpan Jadwal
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