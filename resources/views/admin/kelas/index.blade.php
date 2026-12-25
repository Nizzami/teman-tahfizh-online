@extends('layouts.admin')

@section('title', 'Kelas Tahfizh')
@section('page_title', 'Kelas Tahfizh')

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

    {{-- Header & Tombol Buat Kelas --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-navy-900">Pengelolaan Kelas / Halaqah Tahfizh</h2>
            <p class="text-sm text-slate-500 mt-0.5">
                Atur kelompok belajar, guru pengampu, kuota santri, dan status kelas aktif.
            </p>
        </div>

        <button type="button"
                onclick="toggleModal('modal-buat-kelas', true)"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-emerald-600 hover:bg-emerald-500 text-white transition shadow-xs shrink-0">
            <span>+ Buat Kelas Baru</span>
        </button>
    </div>

    {{-- Kartu Statistik Dinamis --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">TOTAL KELAS AKTIF</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">{{ $totalKelasAktif ?? 0 }}</p>
            <p class="text-xs text-emerald-600 font-medium mt-1">Kelompok halaqah aktif</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">KUOTA TERISI</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">{{ $kuotaTerisiPersen ?? 0 }}%</p>
            <p class="text-xs text-slate-500 mt-1">{{ $totalTerisi ?? 0 }} dari {{ $totalSlot ?? 0 }} slot santri</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">KETUNTASAN SETORAN</p>
            <p class="text-2xl font-bold text-emerald-600 mt-2">{{ $kehadiranPersen ?? 100 }}%</p>
            <p class="text-xs text-slate-500 mt-1">Predikat Mutqin &amp; Lancar</p>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <form method="GET" action="{{ route('admin.kelas') }}" class="bg-white border border-slate-200/80 rounded-2xl p-4 flex flex-col sm:flex-row gap-3">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Cari nama kelas, program, atau guru pembimbing..."
               class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">

        <select name="program"
                class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 bg-white focus:outline-none focus:border-emerald-500">
            <option value="">Semua Level</option>
            @foreach ($programOptions ?? ['Pemula', 'Reguler', 'Intensif'] as $prog)
                <option value="{{ $prog }}" {{ request('program') === $prog ? 'selected' : '' }}>{{ $prog }}</option>
            @endforeach
        </select>

        <select name="status"
                class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm text-navy-900 bg-white focus:outline-none focus:border-emerald-500">
            <option value="">Semua Status</option>
            @foreach (['Aktif', 'Penuh', 'Nonaktif'] as $st)
                <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
        </select>

        <button type="submit"
                class="px-4 py-2 rounded-xl bg-navy-900 hover:bg-navy-800 text-white text-sm font-semibold transition">
            Filter
        </button>
    </form>

    {{-- Tabel Kelas Tahfizh --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs font-semibold border-b border-slate-200/80">
                        <th class="py-3.5 px-5">Nama Kelas</th>
                        <th class="py-3.5 px-5">Guru Pengampu</th>
                        <th class="py-3.5 px-5">Kapasitas</th>
                        <th class="py-3.5 px-5">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($kelasList as $kls)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 px-5">
                                <p class="font-semibold text-navy-900">{{ $kls['nama'] }}</p>
                                <p class="text-xs text-slate-400">Program: {{ $kls['program'] }}</p>
                            </td>
                            <td class="py-3.5 px-5 text-slate-700">{{ $kls['guru'] }}</td>
                            <td class="py-3.5 px-5">
                                <div class="flex items-center justify-between text-xs mb-1">
                                    <span class="font-semibold text-navy-900">{{ $kls['terisi'] }}/{{ $kls['kuota'] }} santri</span>
                                    <span class="text-slate-500">{{ $kls['persen'] }}%</span>
                                </div>
                                <div class="w-32 h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-emerald-500" style="width: {{ $kls['persen'] }}%"></div>
                                </div>
                            </td>
                            <td class="py-3.5 px-5">
                                @if ($kls['status'] === 'Aktif')
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                        Aktif
                                    </span>
                                @elseif ($kls['status'] === 'Penuh')
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">
                                        Penuh
                                    </span>
                                @else
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                        {{ $kls['status'] }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <button type="button"
                                        onclick='openSantriKelasModal(@json($kls))'
                                        class="text-xs font-semibold text-navy-900 hover:text-emerald-600 mr-3">
                                    Santri
                                </button>
                                <button type="button"
                                        onclick='openEditKelasModal(@json($kls))'
                                        class="text-xs font-semibold text-emerald-600 hover:text-emerald-700 mr-3">
                                    Edit
                                </button>
                                <button type="button"
                                        onclick='openDeleteKelasModal(@json($kls))'
                                        class="text-xs font-semibold text-red-600 hover:text-red-700">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 px-5 text-center text-xs text-slate-400">
                                Belum ada data kelas tahfizh. Klik <strong>+ Buat Kelas Baru</strong> untuk menambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- Modal Buat Kelas Baru (Tanpa Jadwal Pertemuan, Guru Pengampu dari Data Guru) --}}
<div id="modal-buat-kelas" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4">
    <div class="bg-white border border-slate-200 rounded-2xl max-w-lg w-full overflow-hidden shadow-lg">
        <div class="px-6 py-4 bg-navy-900 text-white flex items-center justify-between">
            <h3 class="text-sm font-bold">Buat Kelas Tahfizh Baru</h3>
            <button type="button" onclick="toggleModal('modal-buat-kelas', false)" class="text-slate-400 hover:text-white text-sm">✕</button>
        </div>

        <form action="{{ route('admin.kelas.store') }}" method="POST" class="p-6 space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Nama Kelas</label>
                    <input type="text" name="nama" required placeholder="Contoh: Private Tahfizh" value="{{ old('nama') }}"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Program Hafalan</label>
                    <select name="program" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:border-emerald-500">
                        @foreach ($programOptions ?? ['Pemula', 'Reguler', 'Intensif'] as $prog)
                            <option value="{{ $prog }}">{{ $prog }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Guru Pengampu</label>
                    <select name="guru_profile_id" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:border-emerald-500">
                        <option value="">-- Pilih Guru dari Data Guru --</option>
                        @foreach ($guruOptions ?? [] as $gr)
                            <option value="{{ $gr->id }}">
                                {{ $gr->user?->name ?? 'Guru' }}{{ $gr->gelar ? ' (' . $gr->gelar . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Kuota Maksimal</label>
                    <input type="number" name="kuota" required min="1" max="200" value="{{ old('kuota', 20) }}"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="toggleModal('modal-buat-kelas', false)"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold">
                    Simpan Kelas
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Kelas --}}
<div id="modal-edit-kelas" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4">
    <div class="bg-white border border-slate-200 rounded-2xl max-w-lg w-full overflow-hidden shadow-lg">
        <div class="px-6 py-4 bg-navy-900 text-white flex items-center justify-between">
            <h3 class="text-sm font-bold">Edit Kelas Tahfizh</h3>
            <button type="button" onclick="toggleModal('modal-edit-kelas', false)" class="text-slate-400 hover:text-white text-sm">✕</button>
        </div>

        <form id="form-edit-kelas" action="" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Nama Kelas</label>
                    <input id="edit-kelas-nama" type="text" name="nama" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Program Hafalan</label>
                    <select id="edit-kelas-program" name="program" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:border-emerald-500">
                        @foreach ($programOptions ?? ['Pemula', 'Reguler', 'Intensif'] as $prog)
                            <option value="{{ $prog }}">{{ $prog }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Guru Pengampu</label>
                    <select id="edit-kelas-guru" name="guru_profile_id" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:border-emerald-500">
                        <option value="">-- Pilih Guru dari Data Guru --</option>
                        @foreach ($guruOptions ?? [] as $gr)
                            <option value="{{ $gr->id }}">
                                {{ $gr->user?->name ?? 'Guru' }}{{ $gr->gelar ? ' (' . $gr->gelar . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Kuota Maksimal</label>
                    <input id="edit-kelas-kuota" type="number" name="kuota" required min="1" max="200"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-navy-900 mb-1">Status</label>
                <select id="edit-kelas-status" name="status" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:border-emerald-500">
                    <option value="Aktif">Aktif</option>
                    <option value="Penuh">Penuh</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="toggleModal('modal-edit-kelas', false)"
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

{{-- Modal Atur Santri Kelas --}}
<div id="modal-santri-kelas" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4">
    <div class="bg-white border border-slate-200 rounded-2xl max-w-lg w-full overflow-hidden shadow-lg">
        <div class="px-6 py-4 bg-navy-900 text-white flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold">Anggota Santri Kelas</h3>
                <p id="santri-kelas-subtitle" class="text-xs text-slate-300 mt-0.5"></p>
            </div>
            <button type="button" onclick="toggleModal('modal-santri-kelas', false)" class="text-slate-400 hover:text-white text-sm">✕</button>
        </div>

        <form id="form-santri-kelas" action="" method="POST" class="p-6 space-y-4">
            @csrf
            <div class="max-h-60 overflow-y-auto divide-y divide-slate-100 border border-slate-200 rounded-xl p-2">
                @forelse ($santriOptions ?? [] as $snt)
                    <label class="flex items-center justify-between py-2 px-2.5 text-sm cursor-pointer hover:bg-slate-50 rounded-lg">
                        <span class="flex items-center gap-2.5">
                            <input type="checkbox"
                                   name="santri_ids[]"
                                   value="{{ $snt->id }}"
                                   class="santri-kelas-checkbox rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                            <span class="font-medium text-navy-900">{{ $snt->user?->name ?? $snt->nis }}</span>
                            <span class="text-xs text-slate-400">({{ $snt->nis }})</span>
                        </span>
                        <span class="text-xs text-slate-500">{{ $snt->kelasTahfizh?->nama ?? 'Belum ada kelas' }}</span>
                    </label>
                @empty
                    <p class="py-4 text-center text-xs text-slate-400">Belum ada data santri.</p>
                @endforelse
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="toggleModal('modal-santri-kelas', false)"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold">
                    Simpan Anggota
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Konfirmasi Hapus Kelas --}}
<div id="modal-hapus-kelas" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4">
    <div class="bg-white border border-slate-200 rounded-2xl max-w-md w-full overflow-hidden shadow-lg">
        <div class="px-6 py-4 bg-navy-900 text-white flex items-center justify-between">
            <h3 class="text-sm font-bold">Konfirmasi Hapus Kelas</h3>
            <button type="button" onclick="toggleModal('modal-hapus-kelas', false)" class="text-slate-400 hover:text-white text-sm">✕</button>
        </div>
        <form id="form-hapus-kelas" action="" method="POST" class="p-6 space-y-4">
            @csrf
            @method('DELETE')
            <p class="text-sm text-slate-600">
                Yakin ingin menghapus kelas <span id="hapus-kelas-nama" class="font-bold text-navy-900"></span>?
            </p>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="toggleModal('modal-hapus-kelas', false)"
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

    const deleteKelasUrlTemplate = "{{ route('admin.kelas.destroy', ['kelas' => '__ID__']) }}";
    const updateKelasUrlTemplate = "{{ route('admin.kelas.update', ['kelas' => '__ID__']) }}";
    const santriKelasUrlTemplate = "{{ route('admin.kelas.santri', ['kelas' => '__ID__']) }}";

    function openEditKelasModal(kls) {
        const form = document.getElementById('form-edit-kelas');
        if (!form) return;

        form.action = updateKelasUrlTemplate.replace('__ID__', kls.id);
        document.getElementById('edit-kelas-nama').value = kls.nama || '';
        document.getElementById('edit-kelas-program').value = kls.program || 'Pemula';
        document.getElementById('edit-kelas-guru').value = kls.guru_id || '';
        document.getElementById('edit-kelas-kuota').value = kls.kuota || 20;
        document.getElementById('edit-kelas-status').value = kls.status || 'Aktif';

        toggleModal('modal-edit-kelas', true);
    }

    function openSantriKelasModal(kls) {
        const form = document.getElementById('form-santri-kelas');
        if (!form) return;

        form.action = santriKelasUrlTemplate.replace('__ID__', kls.id);
        document.getElementById('santri-kelas-subtitle').textContent =
            `${kls.nama} • Kuota: ${kls.kuota} santri • Pengampu: ${kls.guru}`;

        const selected = new Set((kls.santri_ids || []).map(Number));
        document.querySelectorAll('.santri-kelas-checkbox').forEach((cb) => {
            cb.checked = selected.has(Number(cb.value));
        });

        toggleModal('modal-santri-kelas', true);
    }

    function openDeleteKelasModal(kls) {
        const form = document.getElementById('form-hapus-kelas');
        if (!form) return;

        form.action = deleteKelasUrlTemplate.replace('__ID__', kls.id);
        document.getElementById('hapus-kelas-nama').textContent = kls.nama || 'ini';
        toggleModal('modal-hapus-kelas', true);
    }
</script>
@endpush