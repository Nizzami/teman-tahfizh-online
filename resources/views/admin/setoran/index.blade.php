@extends('layouts.admin')

@section('title', 'Setoran Hafalan')
@section('page_title', 'Setoran Hafalan')

@section('content')
<div class="space-y-6">

    @if (session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-semibold text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs font-semibold text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Header & Tombol Catat Setoran --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-navy-900">Monitoring Seluruh Setoran Hafalan</h2>
            <p class="text-sm text-slate-500 mt-0.5">
                Pantau setoran baru santri, rentang ayat yang disetorkan, penyimak, dan kualitas bacaan.
            </p>
        </div>

        <button type="button"
                onclick="toggleModal('modal-catat-setoran', true)"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-emerald-600 hover:bg-emerald-500 text-white transition shadow-xs shrink-0">
            <span>+ Catat Setoran</span>
        </button>
    </div>

    {{-- Kartu Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">SETORAN HARI INI</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">{{ $setoranHariIni ?? 0 }}</p>
            <p class="text-xs text-slate-500 mt-1">Tercatat di seluruh halaqah</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">MUTQIN / LANCAR</p>
            <p class="text-2xl font-bold text-emerald-600 mt-2">{{ $mutqinLancarCount ?? 0 }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ $persenLolos ?? 0 }}% lolos setoran harian</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">PERLU DIULANG</p>
            <p class="text-2xl font-bold text-amber-600 mt-2">{{ $perluDiulangCount ?? 0 }}</p>
            <p class="text-xs text-slate-500 mt-1">Catatan tajwid / kelancaran</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">TOTAL AYAT PEKAN INI</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">{{ number_format((int) ($totalAyatPekanIni ?? 0), 0, ',', '.') }}</p>
            <p class="text-xs text-slate-500 mt-1">Akumulasi setoran baru</p>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.setoran') }}" class="bg-white border border-slate-200/80 rounded-2xl p-4 flex flex-col sm:flex-row gap-3">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Cari nama santri, NIS, surah, atau guru penyimak..."
               class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">

        <select name="predikat"
                class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 bg-white focus:outline-none focus:border-emerald-500">
            <option value="">Semua Predikat</option>
            @foreach (['Mutqin', 'Lancar', 'Ulang'] as $pred)
                <option value="{{ $pred }}" {{ request('predikat') === $pred ? 'selected' : '' }}>{{ $pred }}</option>
            @endforeach
        </select>

        <input type="date"
               name="tanggal"
               value="{{ request('tanggal') }}"
               class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 focus:outline-none focus:border-emerald-500">

        <button type="submit"
                class="px-4 py-2 rounded-xl bg-navy-900 hover:bg-navy-800 text-white text-sm font-semibold transition">
            Filter
        </button>
    </form>

    {{-- Tabel Setoran Hafalan dengan Data Santri --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs font-semibold border-b border-slate-200/80">
                        <th class="py-3.5 px-5">Data Santri &amp; Waktu</th>
                        <th class="py-3.5 px-5">Surah &amp; Ayat</th>
                        <th class="py-3.5 px-5">Guru Penyimak</th>
                        <th class="py-3.5 px-5">Predikat</th>
                        <th class="py-3.5 px-5">Catatan</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($setoranList ?? [] as $row)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 px-5">
                                <p class="font-semibold text-navy-900">{{ $row['santri_nama'] }}</p>
                                <p class="text-xs text-slate-500">NIS: {{ $row['santri_nis'] }} • {{ $row['kelas_nama'] }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $row['tanggal'] }}</p>
                            </td>
                            <td class="py-3.5 px-5">
                                <p class="font-semibold text-navy-900">{{ $row['surah'] }}</p>
                                <p class="text-xs text-slate-500">{{ $row['ayat_label'] }} ({{ $row['jumlah_ayat'] }} ayat)</p>
                            </td>
                            <td class="py-3.5 px-5 text-slate-700">{{ $row['guru_nama'] }}</td>
                            <td class="py-3.5 px-5">
                                @if ($row['predikat'] === 'Mutqin')
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                        Mutqin
                                    </span>
                                @elseif ($row['predikat'] === 'Lancar')
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-sky-50 text-sky-700">
                                        Lancar
                                    </span>
                                @else
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">
                                        {{ $row['predikat'] }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-xs text-slate-600 max-w-xs">{{ $row['catatan'] }}</td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <form action="{{ route('admin.setoran.destroy', $row['id']) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data setoran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-700">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 px-5 text-center text-xs text-slate-400">
                                Belum ada data setoran hafalan santri. Klik <strong>+ Catat Setoran</strong> untuk menambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- Modal Catat Setoran --}}
<div id="modal-catat-setoran" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4">
    <div class="bg-white border border-slate-200 rounded-2xl max-w-lg w-full overflow-hidden shadow-lg">
        <div class="px-6 py-4 bg-navy-900 text-white flex items-center justify-between">
            <h3 class="text-sm font-bold">Catat Setoran Hafalan Santri</h3>
            <button type="button" onclick="toggleModal('modal-catat-setoran', false)" class="text-slate-400 hover:text-white text-sm">✕</button>
        </div>

        <form action="{{ route('admin.setoran.store') }}" method="POST" class="p-6 space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-navy-900 mb-1">Data Santri</label>
                <select name="santri_profile_id" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:border-emerald-500">
                    <option value="">-- Pilih Santri --</option>
                    @foreach ($santriOptions ?? [] as $snt)
                        <option value="{{ $snt->id }}">
                            {{ $snt->nis }} — {{ $snt->user?->name ?? 'Santri' }} ({{ $snt->kelasTahfizh?->nama ?? 'Belum ada kelas' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Surah</label>
                    <input type="text" name="surah" required placeholder="Contoh: An-Naba" value="{{ old('surah') }}"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Predikat</label>
                    <select name="predikat" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:border-emerald-500">
                        <option value="Mutqin">Mutqin</option>
                        <option value="Lancar" selected>Lancar</option>
                        <option value="Ulang">Ulang</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Ayat Awal</label>
                    <input type="number" name="ayat_awal" required min="1" value="{{ old('ayat_awal', 1) }}"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Ayat Akhir</label>
                    <input type="number" name="ayat_akhir" min="1" value="{{ old('ayat_akhir', 10) }}"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Guru Penyimak (Opsional)</label>
                    <select name="guru_profile_id" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:border-emerald-500">
                        <option value="">-- Otomatis dari Kelas Santri --</option>
                        @foreach ($guruOptions ?? [] as $gr)
                            <option value="{{ $gr->id }}">{{ $gr->user?->name ?? 'Guru' }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Tanggal Setoran</label>
                    <input type="datetime-local" name="tanggal_setoran" value="{{ now()->format('Y-m-d\TH:i') }}"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-navy-900 mb-1">Catatan</label>
                <input type="text" name="catatan" placeholder="Catatan tajwid atau kelancaran..." value="{{ old('catatan') }}"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="toggleModal('modal-catat-setoran', false)"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold">
                    Simpan Setoran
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