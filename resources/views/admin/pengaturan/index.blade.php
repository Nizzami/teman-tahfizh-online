@extends('layouts.admin')

@section('title', 'Pengaturan')
@section('page_title', 'Pengaturan')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6">
        <h2 class="text-lg font-bold text-navy-900">Pengaturan Sistem Teman Tahfizh Online</h2>
        <p class="text-sm text-slate-500 mt-0.5">
            Atur identitas program, periode berjalan, standar predikat hafalan, dan preferensi sistem.
        </p>
    </div>

    <form class="space-y-6" onsubmit="event.preventDefault(); alert('Perubahan pengaturan disimpan (UI preview).');">

        {{-- Identitas & Periode Program --}}
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="text-sm font-bold text-navy-900">Identitas Program &amp; Periode</h3>
                <p class="text-xs text-slate-500 mt-0.5">Informasi dasar yang tampil pada laporan dan rekap halaqah.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1.5">Nama Aplikasi / Program</label>
                    <input type="text"
                           value="{{ $pengaturan['nama_program'] }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm text-navy-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1.5">Periode / Semester Aktif</label>
                    <input type="text"
                           value="{{ $pengaturan['periode_aktif'] }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm text-navy-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1.5">Zona Waktu</label>
                    <select class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm text-navy-900 bg-white focus:outline-none focus:border-emerald-500">
                        <option value="Asia/Jakarta" {{ $pengaturan['zona_waktu'] === 'Asia/Jakarta' ? 'selected' : '' }}>WIB (Asia/Jakarta)</option>
                        <option value="Asia/Makassar" {{ $pengaturan['zona_waktu'] === 'Asia/Makassar' ? 'selected' : '' }}>WITA (Asia/Makassar)</option>
                        <option value="Asia/Jayapura" {{ $pengaturan['zona_waktu'] === 'Asia/Jayapura' ? 'selected' : '' }}>WIT (Asia/Jayapura)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1.5">Email Kontak Admin</label>
                    <input type="email"
                           value="{{ $pengaturan['email_admin'] }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm text-navy-900 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                </div>
            </div>
        </div>

        {{-- Aturan Tahfizh & Murajaah --}}
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="text-sm font-bold text-navy-900">Standar Hafalan &amp; Notifikasi</h3>
                <p class="text-xs text-slate-500 mt-0.5">Parameter dasar pemantauan setoran dan murajaah santri.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1.5">Batas Hari Tertinggal Setoran</label>
                    <input type="number"
                           min="1"
                           value="{{ $pengaturan['batas_hari_tertinggal'] }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm text-navy-900 focus:outline-none focus:border-emerald-500">
                    <p class="text-[11px] text-slate-400 mt-1">Santri tanpa setoran melebihi batas hari akan ditandai perlu pendampingan.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-navy-900 mb-1.5">Target Minimal Murajaah / Pekan</label>
                    <input type="number"
                           min="1"
                           value="{{ $pengaturan['target_murajaah_pekan'] }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm text-navy-900 focus:outline-none focus:border-emerald-500">
                    <p class="text-[11px] text-slate-400 mt-1">Jumlah sesi murajaah minimum per santri setiap pekan.</p>
                </div>
            </div>

            <div class="pt-2 flex items-center justify-between gap-4 border-t border-slate-100">
                <div>
                    <p class="text-xs font-semibold text-navy-900">Pengingat Jadwal Halaqah Otomatis</p>
                    <p class="text-[11px] text-slate-500">Tampilkan pengingat sesi aktif di dashboard sebelum jam halaqah dimulai.</p>
                </div>
                <input type="checkbox"
                       {{ $pengaturan['pengingat_aktif'] ? 'checked' : '' }}
                       class="w-4 h-4 rounded accent-emerald-600">
            </div>
        </div>

        {{-- Tombol Simpan --}}
        <div class="flex justify-end">
            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold bg-emerald-600 hover:bg-emerald-500 text-white transition shadow-xs">
                Simpan Pengaturan
            </button>
        </div>

    </form>

</div>
@endsection