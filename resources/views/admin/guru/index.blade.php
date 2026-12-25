@extends('layouts.admin')

@section('title', 'Data Guru')
@section('page_title', 'Data Guru')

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
            <h2 class="text-lg font-bold text-navy-900">Manajemen Akun Guru / Musyrif</h2>
            <p class="text-sm text-slate-500 mt-0.5">
                Kelola data pengajar tahfizh, kontak, dan status aktif akun.
            </p>
        </div>

        <button type="button"
                onclick="toggleModal('modal-tambah-guru', true)"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-emerald-600 hover:bg-emerald-500 text-white transition shadow-xs shrink-0">
            <span>+ Tambah Guru</span>
        </button>
    </div>

    {{-- Kartu Statistik Ringkas --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Guru</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">{{ $statsGuru['total'] ?? count($gurus) }}</p>
            <p class="text-xs text-slate-500 mt-1">Pengajar &amp; penyimak tahfizh</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Status Aktif</p>
            <p class="text-2xl font-bold text-emerald-600 mt-2">{{ $statsGuru['aktif'] ?? 0 }}</p>
            <p class="text-xs text-emerald-600 font-medium mt-1">Mengampu sesi aktif pekan ini</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Cuti / Nonaktif</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">{{ $statsGuru['nonaktif'] ?? 0 }}</p>
            <p class="text-xs text-slate-500 mt-1">Menunggu penugasan ulang</p>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <form method="GET" action="{{ route('admin.guru') }}" class="bg-white border border-slate-200/80 rounded-2xl p-4 flex flex-col sm:flex-row gap-3">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Cari nama guru atau email..."
               class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">

        <select name="status"
                class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 bg-white focus:outline-none focus:border-emerald-500">
            <option value="">Semua Status</option>
            <option value="Aktif" {{ request('status') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="Cuti" {{ request('status') === 'Cuti' ? 'selected' : '' }}>Cuti</option>
            <option value="Nonaktif" {{ request('status') === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
        </select>

        <button type="submit"
                class="px-4 py-2 rounded-xl bg-navy-900 hover:bg-navy-800 text-white text-sm font-semibold transition">
            Filter
        </button>
    </form>

    {{-- Tabel Data Guru --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs font-semibold border-b border-slate-200/80">
                        <th class="py-3.5 px-5">Nama Guru</th>
                        <th class="py-3.5 px-5">Kontak</th>
                        <th class="py-3.5 px-5 text-center">L/P</th>
                        <th class="py-3.5 px-5">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($gurus as $guru)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 px-5">
                                <p class="font-semibold text-navy-900">{{ $guru['nama'] }}</p>
                                <p class="text-xs text-slate-400">{{ $guru['gelar'] }}</p>
                            </td>
                            <td class="py-3.5 px-5">
                                <p class="text-slate-700">{{ $guru['email'] }}</p>
                                <p class="text-xs text-slate-400">{{ $guru['hp'] }}</p>
                            </td>
                            <td class="py-3.5 px-5 text-center font-semibold text-navy-900">
                                {{ $guru['jenis_kelamin'] ?? 'L' }}
                            </td>
                            <td class="py-3.5 px-5">
                                @if ($guru['status'] === 'Aktif')
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                        {{ $guru['status'] }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <button type="button"
                                        onclick='openEditGuruModal(@json($guru))'
                                        class="text-xs font-semibold text-emerald-600 hover:text-emerald-700 mr-3">
                                    Edit
                                </button>
                                <button type="button"
                                        onclick='openDeleteGuruModal(@json($guru))'
                                        class="text-xs font-semibold text-red-600 hover:text-red-700">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 px-5 text-center text-xs text-slate-400">
                                Belum ada data guru yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- Modal Tambah Akun Guru --}}
<div id="modal-tambah-guru" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4">
    <div class="bg-white border border-slate-200 rounded-2xl max-w-lg w-full overflow-hidden shadow-lg">
        <div class="px-6 py-4 bg-navy-900 text-white flex items-center justify-between">
            <h3 class="text-sm font-bold">Tambah Akun Guru / Musyrif</h3>
            <button type="button" onclick="toggleModal('modal-tambah-guru', false)" class="text-slate-400 hover:text-white text-sm">✕</button>
        </div>

        <form action="{{ route('admin.guru.store') }}" method="POST" class="p-6 space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-navy-900 mb-1">Nama Lengkap</label>
                <input type="text" name="name" required placeholder="Ustadz / Ustadzah..."
                       value="{{ old('name') }}"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Email</label>
                    <input type="email" name="email" required placeholder="guru@temantahfizh.id"
                           value="{{ old('email') }}"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">No. WhatsApp</label>
                    <input type="text" name="no_hp" placeholder="08xxxxxxxxxx"
                           value="{{ old('no_hp') }}"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Jenis Kelamin</label>
                    <select name="jenis_kelamin" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:border-emerald-500">
                        <option value="L">Laki-laki (L)</option>
                        <option value="P">Perempuan (P)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Gelar</label>
                    <input type="text" name="gelar" placeholder="Al-Hafizh"
                           value="{{ old('gelar') }}"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Status Awal</label>
                    <select name="status" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:border-emerald-500">
                        <option value="Aktif" selected>Aktif</option>
                        <option value="Cuti">Cuti</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="toggleModal('modal-tambah-guru', false)"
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

{{-- Modal Edit Akun Guru --}}
<div id="modal-edit-guru-list" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4">
    <div class="bg-white border border-slate-200 rounded-2xl max-w-lg w-full overflow-hidden shadow-lg">
        <div class="px-6 py-4 bg-navy-900 text-white flex items-center justify-between">
            <h3 class="text-sm font-bold">Edit Akun Guru / Musyrif</h3>
            <button type="button" onclick="toggleModal('modal-edit-guru-list', false)" class="text-slate-400 hover:text-white text-sm">✕</button>
        </div>

        <form id="form-edit-guru-list" action="" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-navy-900 mb-1">Nama Lengkap</label>
                <input id="edit-guru-name" type="text" name="name" required
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Email</label>
                    <input id="edit-guru-email" type="email" name="email" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">No. WhatsApp</label>
                    <input id="edit-guru-hp" type="text" name="no_hp"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Jenis Kelamin</label>
                    <select id="edit-guru-jk" name="jenis_kelamin" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:border-emerald-500">
                        <option value="L">Laki-laki (L)</option>
                        <option value="P">Perempuan (P)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Gelar</label>
                    <input id="edit-guru-gelar" type="text" name="gelar"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Status</label>
                    <select id="edit-guru-status" name="status" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:border-emerald-500">
                        <option value="Aktif">Aktif</option>
                        <option value="Cuti">Cuti</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="toggleModal('modal-edit-guru-list', false)"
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
{{-- Modal Konfirmasi Hapus Guru --}}
<div id="modal-hapus-guru" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4">
    <div class="bg-white border border-slate-200 rounded-2xl max-w-md w-full overflow-hidden shadow-lg">
        <div class="px-6 py-4 bg-navy-900 text-white flex items-center justify-between">
            <h3 class="text-sm font-bold">Konfirmasi Hapus Guru</h3>
            <button type="button" onclick="toggleModal('modal-hapus-guru', false)" class="text-slate-400 hover:text-white text-sm">✕</button>
        </div>
        <form id="form-hapus-guru" action="" method="POST" class="p-6 space-y-4">
            @csrf
            @method('DELETE')
            <p class="text-sm text-slate-600">
                Yakin ingin menghapus data guru <span id="hapus-guru-nama" class="font-bold text-navy-900"></span>? Tindakan ini tidak dapat dibatalkan.
            </p>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="toggleModal('modal-hapus-guru', false)"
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

    function openEditGuruModal(guru) {
        const form = document.getElementById('form-edit-guru-list');
        if (!form) return;

        form.action = `/admin/guru/${guru.id}`;
        document.getElementById('edit-guru-name').value = guru.nama || '';
        document.getElementById('edit-guru-email').value = guru.email || '';
        document.getElementById('edit-guru-hp').value = guru.hp && guru.hp !== '-' ? guru.hp : '';
        document.getElementById('edit-guru-jk').value = guru.jenis_kelamin || 'L';
        document.getElementById('edit-guru-gelar').value = guru.gelar && guru.gelar !== '-' ? guru.gelar : '';
        document.getElementById('edit-guru-status').value = guru.status || 'Aktif';

        toggleModal('modal-edit-guru-list', true);
    }

    function openDeleteGuruModal(guru) {
        const form = document.getElementById('form-hapus-guru');
        if (!form) return;

        form.action = `/admin/guru/${guru.id}`;
        document.getElementById('hapus-guru-nama').textContent = guru.nama || 'ini';
        toggleModal('modal-hapus-guru', true);
    }
</script>
@endpush
