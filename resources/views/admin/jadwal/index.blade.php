@extends('layouts.admin')

@section('title', 'Jadwal')
@section('page_title', 'Jadwal')

@section('content')
<div class="space-y-6">

    
    @if (session('success'))
        <div class="px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold space-y-1">
            @foreach ($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif
{{-- Header & Tombol Aksi --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-navy-900">Jadwal Kegiatan Tahfizh</h2>
            <p class="text-sm text-slate-500 mt-0.5">
                Kelola jadwal halaqah rutin, sesi murajaah bersama, dan agenda evaluasi hafalan online.
            </p>
        </div>

        <button type="button"
                onclick="openModalTambahJadwal()"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-emerald-600 hover:bg-emerald-500 text-white transition shadow-xs shrink-0">
            <span>+ Tambah Jadwal</span>
        </button>
    </div>

    {{-- Kartu Statistik Ringkas --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Sesi Pekan Ini</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">{{ $statsJadwal['sesi_pekan_ini'] ?? 0 }}</p>
            <p class="text-xs text-slate-500 mt-1">Senin s.d. Ahad (WIB)</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Jadwal Hari Ini</p>
            <p class="text-2xl font-bold text-emerald-600 mt-2">{{ $statsJadwal['jadwal_hari_ini'] ?? 0 }}</p>
            <p class="text-xs text-emerald-600 font-medium mt-1">4 halaqah • 2 murajaah</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Agenda Ujian / Tasmi'</p>
            <p class="text-2xl font-bold text-navy-900 mt-2">{{ $statsJadwal['agenda_ujian'] ?? 0 }}</p>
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
                                <button type="button" onclick="openModalEditJadwal(this)" data-id="{{ $jadwal['id'] }}" data-kegiatan="{{ $jadwal['kegiatan'] }}" data-hari="{{ $jadwal['hari'] }}" data-jam="{{ $jadwal['jam'] }}" data-kelas="{{ $jadwal['kelas'] }}" data-jenis="{{ $jadwal['jenis'] }}" data-pengampu="{{ $jadwal['pengampu'] }}" data-kanal="{{ $jadwal['kanal'] }}" class="text-emerald-700 hover:underline font-semibold">Edit</button>
                                    <button type="button" onclick="openModalHapusJadwal(this)" data-id="{{ $jadwal['id'] }}" data-kegiatan="{{ $jadwal['kegiatan'] }}" data-hari="{{ $jadwal['hari'] }}" data-jam="{{ $jadwal['jam'] }}" class="text-rose-600 hover:underline font-semibold ml-2">Hapus</button>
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

        <form id="form-jadwal" method="POST" action="{{ route('admin.jadwal.store') }}" class="p-6 space-y-4">
            @csrf
            <input type="hidden" id="jadwal-method-spoof" name="_method" value="" disabled>

            <div>
                <label class="block text-xs font-semibold text-navy-900 mb-1">Nama Kegiatan</label>
                <input type="text" id="jadwal-kegiatan" name="kegiatan" required placeholder="Contoh: Halaqah Setoran Pagi"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Hari</label>
                    <select id="jadwal-hari" name="hari" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:border-emerald-500">
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                        <option value="Sabtu">Sabtu</option>
                        <option value="Ahad">Ahad</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Waktu / Jam</label>
                    <input type="text" id="jadwal-jam" name="jam" required placeholder="Contoh: 16.00 - 17.30"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Jenis Kegiatan</label>
                    <select id="jadwal-jenis" name="jenis" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:border-emerald-500">
                        <option value="Halaqah Setoran" selected>Halaqah Setoran</option>
                        <option value="Murajaah Bersama">Murajaah Bersama</option>
                        <option value="Evaluasi">Evaluasi</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Kelas Terkait</label>
                    <select id="jadwal-kelas" name="kelas" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:border-emerald-500">
                        <option value="Semua Kelas">Semua Kelas</option>
                        @foreach (($kelasOptions ?? []) as $kelasNama)
                            @if (strcasecmp(trim((string) $kelasNama), 'Semua Kelas') !== 0)
                                <option value="{{ $kelasNama }}">{{ $kelasNama }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Pengampu</label>
                    <select id="jadwal-pengampu" name="pengampu" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:border-emerald-500">
                        <option value="">-- Pilih Guru Pengampu --</option>
                        @foreach (($guruList ?? $guruOptions ?? []) as $guruNama)
                            <option value="{{ $guruNama }}">{{ $guruNama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1">Ruang / Kanal</label>
                    <input type="text" id="jadwal-kanal" name="kanal" placeholder="Contoh: Zoom Room 01"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500">
                </div>
            </div>

            <div class="pt-2 flex items-center justify-end gap-2">
                <button type="button" onclick="toggleModal('modal-tambah-jadwal', false)"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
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

<datalist id="opsi-kelas-jadwal">
    <option value="Semua Kelas">
    @foreach ($kelasOptions ?? [] as $kNama)
        <option value="{{ $kNama }}">
    @endforeach
</datalist>

<datalist id="opsi-guru-jadwal">
    @foreach ($guruOptions ?? [] as $gNama)
        <option value="{{ $gNama }}">
    @endforeach
</datalist>

<script>
function openModalTambahJadwal() {
    const form = document.getElementById('form-jadwal');
    const spoof = document.getElementById('jadwal-method-spoof');
    const title = document.querySelector('#modal-tambah-jadwal h3');
    const jenisEl = document.getElementById('jadwal-jenis');
    if (jenisEl && !jenisEl.value) jenisEl.value = 'Halaqah Setoran';
    if (form) {
        form.reset();
        form.action = "{{ route('admin.jadwal.store') }}";
    }
    if (spoof) {
        spoof.value = '';
        spoof.disabled = true;
    }
    if (title) {
        title.textContent = 'Tambah Jadwal Kegiatan';
    }
    if (typeof toggleModal === 'function') {
        toggleModal('modal-tambah-jadwal', true);
    }
}

function openModalEditJadwal(btn) {
    const form = document.getElementById('form-jadwal');
    const spoof = document.getElementById('jadwal-method-spoof');
    const title = document.querySelector('#modal-tambah-jadwal h3');
    const jenisEl = document.getElementById('jadwal-jenis');
    if (jenisEl && !jenisEl.value) jenisEl.value = 'Halaqah Setoran';
    const id = btn.dataset.id;

    if (form && id) {
        form.action = "{{ url('/admin/jadwal') }}/" + id;
    }
    if (spoof) {
        spoof.value = 'PUT';
        spoof.disabled = false;
    }
    if (title) {
        title.textContent = 'Edit Jadwal Kegiatan';
    }

    const kInput = document.getElementById('jadwal-kegiatan');
    const hInput = document.getElementById('jadwal-hari');
    const jInput = document.getElementById('jadwal-jam');
    const cInput = document.getElementById('jadwal-kelas');
    const pInput = document.getElementById('jadwal-pengampu');

    if (kInput) kInput.value = btn.dataset.kegiatan || '';
    if (hInput) hInput.value = btn.dataset.hari || 'Senin';
    if (jInput) jInput.value = btn.dataset.jam || '';
    if (cInput) {
        const valKelas = btn.dataset.kelas || 'Semua Kelas';
        if (valKelas && !Array.from(cInput.options).some(o => o.value === valKelas)) {
            const opt = document.createElement('option');
            opt.value = valKelas;
            opt.textContent = valKelas;
            cInput.appendChild(opt);
        }
        cInput.value = valKelas;
    }
    if (pInput) {
        const valGuru = btn.dataset.pengampu === '-' ? '' : (btn.dataset.pengampu || '');
        if (valGuru && !Array.from(pInput.options).some(o => o.value === valGuru)) {
            const opt = document.createElement('option');
            opt.value = valGuru;
            opt.textContent = valGuru;
            pInput.appendChild(opt);
        }
        pInput.value = valGuru;
    }

    const jenisSelect = document.getElementById('jadwal-jenis') || (form ? form.querySelector('select[name="jenis"]') : null);
    if (jenisSelect && btn.dataset.jenis) {
        jenisSelect.value = btn.dataset.jenis;
    }

    const kanalInput = form ? form.querySelector('input[name="kanal"]') : null;
    if (kanalInput) {
        kanalInput.value = btn.dataset.kanal === '-' ? '' : (btn.dataset.kanal || '');
    }

    if (typeof toggleModal === 'function') {
        toggleModal('modal-tambah-jadwal', true);
    }
}
</script>

{{-- Modal Konfirmasi Hapus Jadwal --}}
<div id="modal-hapus-jadwal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4">
    <div class="bg-white border border-slate-200 rounded-2xl max-w-md w-full overflow-hidden shadow-xl">
        <div class="px-6 py-4 bg-rose-600 text-white flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-white/15 text-xs font-bold">!</span>
                <h3 class="text-sm font-bold">Konfirmasi Hapus Jadwal</h3>
            </div>
            <button type="button" onclick="closeModalHapusJadwal()" class="text-rose-100 hover:text-white text-sm">✕</button>
        </div>

        <form id="form-hapus-jadwal" method="POST" action="" class="p-6 space-y-4">
            @csrf
            @method('DELETE')

            <p class="text-sm text-slate-600 leading-relaxed">
                Apakah Anda yakin ingin menghapus jadwal berikut? Tindakan ini tidak dapat dibatalkan.
            </p>

            <div class="p-3.5 rounded-xl bg-rose-50/70 border border-rose-100 space-y-1">
                <p id="hapus-jadwal-kegiatan" class="text-sm font-bold text-navy-900">-</p>
                <p id="hapus-jadwal-meta" class="text-xs text-slate-600">-</p>
            </div>

            <div class="pt-2 flex items-center justify-end gap-2">
                <button type="button" onclick="closeModalHapusJadwal()"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-sm">
                    Ya, Hapus Jadwal
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openModalHapusJadwal(btn) {
    const modal = document.getElementById('modal-hapus-jadwal');
    const form = document.getElementById('form-hapus-jadwal');
    const kegiatanEl = document.getElementById('hapus-jadwal-kegiatan');
    const metaEl = document.getElementById('hapus-jadwal-meta');

    if (form && btn.dataset.id) {
        form.action = "{{ url('/admin/jadwal') }}/" + btn.dataset.id;
    }
    if (kegiatanEl) {
        kegiatanEl.textContent = btn.dataset.kegiatan || 'Jadwal Kegiatan';
    }
    if (metaEl) {
        const hari = btn.dataset.hari || '-';
        const jam = btn.dataset.jam || '-';
        metaEl.textContent = hari + ' • ' + jam;
    }
    if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
}

function closeModalHapusJadwal() {
    const modal = document.getElementById('modal-hapus-jadwal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
}

document.addEventListener('click', function (e) {
    const modal = document.getElementById('modal-hapus-jadwal');
    if (modal && !modal.classList.contains('hidden') && e.target === modal) {
        closeModalHapusJadwal();
    }
});
</script>