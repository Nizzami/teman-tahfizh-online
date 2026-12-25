@extends('layouts.admin')

@section('title', 'Data Santri')
@section('page_title', 'Data Santri')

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

    {{-- Header & Tombol Aksi --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-navy-900">Manajemen Data Santri</h2>
            <p class="text-sm text-slate-500 mt-0.5">
                Pantau data santri, kelas tahfizh, guru pembimbing kelas, capaian hafalan, dan status.
            </p>
        </div>

        <button type="button"
                onclick="toggleModal('modal-tambah-santri', true)"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-emerald-600 hover:bg-emerald-500 text-white transition shadow-xs shrink-0">
            <span>+ Tambah Santri</span>
        </button>
    </div>

    {{-- Kartu Statistik Ringkas --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Santri</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">{{ $totalSantri ?? count($santris) }}</p>
            <p class="text-xs text-slate-500 mt-1">Terdaftar di sistem</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Santri Aktif</p>
            <p class="text-2xl font-bold text-emerald-600 mt-2">{{ $aktifSantri ?? 0 }}</p>
            <p class="text-xs text-emerald-600 font-medium mt-1">Mengikuti halaqah rutin</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Santri Baru</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">{{ $baruSantri ?? 0 }}</p>
            <p class="text-xs text-slate-500 mt-1">Bulan berjalan</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Rata-rata Capaian</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">{{ $rataRataCapaian ?? 0 }}%</p>
            <p class="text-xs text-slate-500 mt-1">Target program berjalan</p>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <form method="GET" action="{{ route('admin.santri') }}" class="bg-white border border-slate-200/80 rounded-2xl p-4 flex flex-col sm:flex-row gap-3">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Cari nama santri, NIS, kelas tahfizh, atau guru pembimbing..."
               class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">

        <select name="kelas_id"
                class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 bg-white focus:outline-none focus:border-emerald-500">
            <option value="">Semua Kelas Tahfizh</option>
            @foreach ($kelasOptions ?? [] as $kls)
                <option value="{{ $kls->id }}" {{ (string) request('kelas_id') === (string) $kls->id ? 'selected' : '' }}>
                    {{ $kls->nama }}
                </option>
            @endforeach
        </select>

        <select name="status"
                class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 bg-white focus:outline-none focus:border-emerald-500">
            <option value="">Semua Status</option>
            <option value="Aktif" {{ request('status') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="Cuti" {{ request('status') === 'Cuti' ? 'selected' : '' }}>Cuti</option>
            <option value="Lulus" {{ request('status') === 'Lulus' ? 'selected' : '' }}>Lulus</option>
        </select>

        <button type="submit"
                class="px-4 py-2 rounded-xl bg-navy-900 hover:bg-navy-800 text-white text-sm font-semibold transition">
            Filter
        </button>
    </form>

    {{-- Tabel Data Santri --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs font-semibold border-b border-slate-200/80">
                        <th class="py-3.5 px-5">Santri</th>
                        <th class="py-3.5 px-5">Kelas Tahfizh</th>
                        <th class="py-3.5 px-5">Guru Pembimbing</th>
                        <th class="py-3.5 px-5">Capaian</th>
                        <th class="py-3.5 px-5">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($santris as $santri)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 px-5">
                                <p class="font-semibold text-navy-900">{{ $santri['nama'] }}</p>
                                <p class="text-xs text-slate-400">NIS: {{ $santri['nis'] }}</p>
                            </td>
                            <td class="py-3.5 px-5 font-medium text-slate-700">
                                {{ $santri['kelas_tahfizh'] }}
                            </td>
                            <td class="py-3.5 px-5 text-slate-700">
                                {{ $santri['guru_pembimbing'] }}
                            </td>
                            <td class="py-3.5 px-5">
                                <div class="flex items-center justify-between text-xs mb-1">
                                    <span class="font-semibold text-navy-900">{{ $santri['capaian_label'] }}</span>
                                    <span class="text-slate-500">{{ $santri['persen'] }}%</span>
                                </div>
                                <div class="w-36 h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-emerald-500" style="width: {{ $santri['persen'] }}%"></div>
                                </div>
                            </td>
                            <td class="py-3.5 px-5">
                                @if ($santri['status'] === 'Aktif')
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                        Aktif
                                    </span>
                                @elseif ($santri['status'] === 'Lulus')
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-sky-50 text-sky-700">
                                        Lulus
                                    </span>
                                @else
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                        {{ $santri['status'] }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <button type="button"
                                        onclick='openEditSantriModal(@json($santri))'
                                        class="text-xs font-semibold text-emerald-600 hover:text-emerald-700 mr-3">
                                    Edit
                                </button>
                                <button type="button"
                                        onclick='openDeleteSantriModal(@json($santri))'
                                        class="text-xs font-semibold text-red-600 hover:text-red-700">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 px-5 text-center text-xs text-slate-400">
                                Belum ada data santri yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- Modal Tambah Santri --}}
<div id="modal-tambah-santri" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4">
    <div class="bg-white border border-slate-200 rounded-2xl max-w-lg w-full overflow-hidden shadow-lg">
        <div class="px-6 py-4 bg-navy-900 text-white flex items-center justify-between">
            <h3 class="text-sm font-bold">Tambah Santri Baru</h3>
            <button type="button" onclick="toggleModal('modal-tambah-santri', false)" class="text-slate-400 hover:text-white text-sm">✕</button>
        </div>

        <form action="{{ route('admin.santri.store') }}" method="POST" class="p-6 space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">NIS (Otomatis)</label>
                    <input type="text" name="nis" readonly required value="{{ old('nis', $nextNis ?? '') }}"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 font-semibold text-sm focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required placeholder="Nama santri..." value="{{ old('name') }}"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-navy-900 mb-1">Email</label>
                <input type="email" name="email" required placeholder="santri@temantahfizh.id" value="{{ old('email') }}"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Gender</label>
                    <select name="gender" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:border-emerald-500">
                        <option value="L" {{ old('gender') === 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                        <option value="P" {{ old('gender') === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">No. WhatsApp</label>
                    <input type="text" name="no_hp" placeholder="08xxxxxxxxxx" value="{{ old('no_hp') }}"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="toggleModal('modal-tambah-santri', false)"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>
{{-- Modal Edit Santri --}}
<div id="modal-edit-santri" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4">
    <div class="bg-white border border-slate-200 rounded-2xl max-w-lg w-full overflow-hidden shadow-lg">
        <div class="px-6 py-4 bg-navy-900 text-white flex items-center justify-between">
            <h3 class="text-sm font-bold">Edit Data Santri</h3>
            <button type="button" onclick="toggleModal('modal-edit-santri', false)" class="text-slate-400 hover:text-white text-sm">✕</button>
        </div>

        <form id="form-edit-santri" action="" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">NIS</label>
                    <input id="edit-santri-nis" type="text" name="nis" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Nama Lengkap</label>
                    <input id="edit-santri-name" type="text" name="name" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Email</label>
                    <input id="edit-santri-email" type="email" name="email" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Gender</label>
                    <select id="edit-santri-gender" name="gender" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:border-emerald-500">
                        <option value="L">Laki-laki (L)</option>
                        <option value="P">Perempuan (P)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">No. WhatsApp</label>
                    <input id="edit-santri-hp" type="text" name="no_hp" placeholder="08xxxxxxxxxx"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Status</label>
                    <select id="edit-santri-status" name="status" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:border-emerald-500">
                        <option value="Aktif">Aktif</option>
                        <option value="Cuti">Cuti</option>
                        <option value="Lulus">Lulus</option>
                    </select>
                </div>
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="toggleModal('modal-edit-santri', false)"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Konfirmasi Hapus Santri --}}
<div id="modal-hapus-santri" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4">
    <div class="bg-white border border-slate-200 rounded-2xl max-w-md w-full overflow-hidden shadow-lg">
        <div class="px-6 py-4 bg-navy-900 text-white flex items-center justify-between">
            <h3 class="text-sm font-bold">Konfirmasi Hapus Santri</h3>
            <button type="button" onclick="toggleModal('modal-hapus-santri', false)" class="text-slate-400 hover:text-white text-sm">✕</button>
        </div>
        <form id="form-hapus-santri" action="" method="POST" class="p-6 space-y-4">
            @csrf
            @method('DELETE')
            <p class="text-sm text-slate-600">
                Yakin ingin menghapus data santri <span id="hapus-santri-nama" class="font-bold text-navy-900"></span>? Tindakan ini tidak dapat dibatalkan.
            </p>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="toggleModal('modal-hapus-santri', false)"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-500 text-white text-xs font-semibold">
                    Ya, Hapus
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

    function openEditSantriModal(santri) {
        const form = document.getElementById('form-edit-santri');
        if (!form) return;

        form.action = `/admin/santri/${santri.id}`;
        document.getElementById('edit-santri-nis').value = santri.nis || '';
        document.getElementById('edit-santri-name').value = santri.nama || '';
        document.getElementById('edit-santri-email').value = santri.email || '';
        document.getElementById('edit-santri-gender').value = santri.gender || 'L';
        document.getElementById('edit-santri-hp').value = santri.no_hp || '';
        document.getElementById('edit-santri-status').value = santri.status || 'Aktif';

        toggleModal('modal-edit-santri', true);
    }

    function openDeleteSantriModal(santri) {
        const form = document.getElementById('form-hapus-santri');
        if (!form) return;

        form.action = `/admin/santri/${santri.id}`;
        document.getElementById('hapus-santri-nama').textContent = santri.nama || 'ini';
        toggleModal('modal-hapus-santri', true);
    }
</script>
@endpush
