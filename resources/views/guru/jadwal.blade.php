@extends('layouts.guru')

@section('title', 'Jadwal - Teman Tahfizh Online')
@section('page_title', 'Jadwal Pembinaan')

@section('content')
<div class="space-y-6">

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Jadwal Setoran, Murajaah &amp; Evaluasi</h2>
            <p class="text-sm text-slate-500 mt-0.5">Agenda pembinaan hafalan santri binaan beserta ringkasan kelas dan jumlah santri aktif.</p>
        </div>
        <div class="flex items-center gap-2 text-xs font-medium text-slate-600 bg-slate-50 border border-slate-200 px-3.5 py-2 rounded-xl">
            <span>Total Santri Binaan:</span>
            <strong class="text-slate-900">{{ $santriList->count() }}</strong>
        </div>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h3 class="text-sm font-bold text-slate-900">Tambah Jadwal Pembinaan</h3>
        </div>

        <form action="{{ route('guru.jadwal.store') }}" method="POST" class="p-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-2">Kegiatan</label>
                <input type="text" name="kegiatan" value="{{ old('kegiatan') }}" required maxlength="150"
                    placeholder="Nama kegiatan"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-2">Jenis Kegiatan</label>
                <select name="jenis" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    @foreach(['Halaqah Setoran','Murajaah Bersama','Evaluasi'] as $jenis)
                        <option value="{{ $jenis }}" @selected(old('jenis') === $jenis)>{{ $jenis }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-2">Hari</label>
                <select name="hari" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $hari)
                        <option value="{{ $hari }}" @selected(old('hari') === $hari)>{{ $hari }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-2">Waktu</label>
                <input type="text" name="jam" value="{{ old('jam') }}" required maxlength="80"
                    placeholder="08:00 - 09:00"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-2">Halaqah / Kelas</label>
                <select name="kelas_tahfizh_id" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    <option value="">Semua Santri Binaan</option>
                    @foreach($kelasList as $kelas)
                        <option value="{{ $kelas->id }}" @selected(old('kelas_tahfizh_id') == $kelas->id)>
                            {{ $kelas->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-2">Tempat / Kanal</label>
                <input type="text" name="kanal" value="{{ old('kanal') }}" maxlength="120"
                    placeholder="Online / Rumah Tahfizh"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
            </div>

            <div class="md:col-span-2 lg:col-span-3">
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                    + Tambah Jadwal
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900">Agenda Jadwal Guru</h3>
            <span class="text-xs text-slate-400">Tampilan Halaqah &amp; Pekanan</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-200/70">
                        <th class="py-3 px-4">Hari</th>
                        <th class="py-3 px-4">Waktu</th>
                        <th class="py-3 px-4">Kegiatan</th>
                        <th class="py-3 px-4">Halaqah / Kelas</th>
                        <th class="py-3 px-4">Tempat</th>
                        <th class="py-3 px-4">Tipe</th>
                        <th class="py-3 px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($jadwals as $jadwal)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3.5 px-4 font-semibold text-slate-800 whitespace-nowrap">{{ $jadwal->hari }}</td>
                            <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">{{ $jadwal->jam }}</td>
                            <td class="py-3.5 px-4 font-medium text-slate-900">{{ $jadwal->kegiatan }}</td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $jadwal->kelasTahfizh?->nama ?? 'Semua Santri Binaan' }}</td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $jadwal->kanal ?? '-' }}</td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                    {{ $jadwal->jenis }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if((int) $jadwal->guru_profile_id === (int) request()->attributes->get('guru_profile')->id)
                                    <button type="button"
                                        onclick="document.getElementById('edit-jadwal-{{ $jadwal->id }}').classList.toggle('hidden')"
                                        class="text-xs font-semibold text-blue-600 mr-2">Edit</button>

                                    <form action="{{ route('guru.jadwal.destroy', $jadwal) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-red-600">Hapus</button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">Lihat saja</span>
                                @endif
                            </td>
                        </tr>

                        @if((int) $jadwal->guru_profile_id === (int) request()->attributes->get('guru_profile')->id)
                            <tr id="edit-jadwal-{{ $jadwal->id }}" class="hidden bg-slate-50">
                                <td colspan="7" class="p-4">
                                    <form action="{{ route('guru.jadwal.update', $jadwal) }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                        @csrf
                                        @method('PUT')

                                        <input type="text" name="kegiatan" value="{{ $jadwal->kegiatan }}" required maxlength="150"
                                            class="rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Kegiatan">

                                        <select name="jenis" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                            @foreach(['Halaqah Setoran','Murajaah Bersama','Evaluasi'] as $jenis)
                                                <option value="{{ $jenis }}" @selected($jadwal->jenis === $jenis)>{{ $jenis }}</option>
                                            @endforeach
                                        </select>

                                        <select name="hari" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                            @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $hari)
                                                <option value="{{ $hari }}" @selected($jadwal->hari === $hari)>{{ $hari }}</option>
                                            @endforeach
                                        </select>

                                        <input type="text" name="jam" value="{{ $jadwal->jam }}" required maxlength="80"
                                            class="rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Waktu">

                                        <select name="kelas_tahfizh_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                            <option value="">Semua Santri Binaan</option>
                                            @foreach($kelasList as $kelas)
                                                <option value="{{ $kelas->id }}" @selected($jadwal->kelas_tahfizh_id == $kelas->id)>{{ $kelas->nama }}</option>
                                            @endforeach
                                        </select>

                                        <input type="text" name="kanal" value="{{ $jadwal->kanal }}" maxlength="120"
                                            class="rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Tempat / Kanal">

                                        <div class="md:col-span-3 flex gap-2">
                                            <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold">Simpan Perubahan</button>
                                            <button type="button"
                                                onclick="document.getElementById('edit-jadwal-{{ $jadwal->id }}').classList.add('hidden')"
                                                class="px-4 py-2 rounded-lg bg-slate-200 text-slate-700 text-xs font-semibold">Batal</button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 px-4 text-center text-sm text-slate-500">Belum ada jadwal terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
