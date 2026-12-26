@extends('layouts.santri')

@section('title', 'Jadwal Halaqah')

@section('content')
<div class="space-y-6">

    <div class="relative overflow-hidden rounded-3xl bg-[#0B1C2D] p-8 text-white shadow-xl">
        <div class="relative z-10 max-w-2xl">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-300">Agenda Belajar</p>
            <h1 class="mt-3 text-3xl font-bold">Jadwal Halaqah</h1>
            <p class="mt-3 text-sm leading-7 text-slate-300">
                Ikuti setiap kegiatan dengan konsisten. Jaga semangat dalam menghafal dan memelihara Al-Qur'an.
            </p>
            <div class="mt-5 inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-sm text-slate-200">
                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                {{ $profil->kelasTahfizh?->nama ?? 'Kelas belum ditentukan' }}
            </div>
        </div>
        <div class="absolute -right-10 -top-16 h-64 w-64 rounded-full border-[35px] border-white/5"></div>
        <div class="absolute -bottom-24 right-20 h-56 w-56 rounded-full border-[25px] border-emerald-400/10"></div>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Jadwal</p>
            <p class="mt-2 text-3xl font-bold text-[#0B1C2D]">{{ $jadwals->count() }}</p>
            <p class="mt-1 text-xs text-slate-400">Agenda kegiatan tersedia</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Kelas Tahfizh</p>
            <p class="mt-2 text-lg font-bold text-[#0B1C2D]">{{ $profil->kelasTahfizh?->nama ?? '-' }}</p>
            <p class="mt-1 text-xs text-slate-400">Kelas yang diikuti</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Guru Pembimbing</p>
            <p class="mt-2 text-lg font-bold text-[#0B1C2D]">{{ $profil->guruProfile?->user?->name ?? $profil->kelasTahfizh?->guruProfile?->user?->name ?? '-' }}</p>
            <p class="mt-1 text-xs text-slate-400">Pembimbing halaqah</p>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-[#0B1C2D]">Agenda Mingguan</h2>
                <p class="mt-1 text-sm text-slate-500">Daftar kegiatan halaqah dan pembelajaranmu.</p>
            </div>
            <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                {{ now()->translatedFormat('l, d F Y') }}
            </span>
        </div>

        @php
            $hariMap = [
                'Ahad' => 'Minggu',
                'Minggu' => 'Minggu',
                'Sunday' => 'Minggu',
                'Senin' => 'Senin',
                'Monday' => 'Senin',
                'Selasa' => 'Selasa',
                'Tuesday' => 'Selasa',
                'Rabu' => 'Rabu',
                'Wednesday' => 'Rabu',
                'Kamis' => 'Kamis',
                'Thursday' => 'Kamis',
                'Jumat' => 'Jumat',
                'Friday' => 'Jumat',
                'Sabtu' => 'Sabtu',
                'Saturday' => 'Sabtu',
            ];
            $jadwalPerHari = $jadwals->groupBy(fn ($item) => $hariMap[trim($item->hari)] ?? $item->hari);
            $urutanHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        @endphp

        @if($jadwals->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 px-6 py-14 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-500"><svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/></svg></div>
                <h3 class="mt-4 font-bold text-[#0B1C2D]">Belum Ada Jadwal</h3>
                <p class="mx-auto mt-2 max-w-sm text-sm text-slate-500">
                    Jadwal halaqah belum tersedia. Silakan hubungi guru pembimbing untuk informasi lebih lanjut.
                </p>
            </div>
        @else
            <div class="space-y-6">
                @foreach($urutanHari as $hari)
                    @if($jadwalPerHari->has($hari))
                        <div>
                            <div class="mb-3 flex items-center gap-3">
                                <div class="h-8 w-1 rounded-full bg-emerald-500"></div>
                                <h3 class="font-bold text-[#0B1C2D]">{{ $hari }}</h3>
                                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                    {{ $jadwalPerHari[$hari]->count() }} kegiatan
                                </span>
                            </div>

                            <div class="space-y-3">
                                @foreach($jadwalPerHari[$hari]->sortBy('jam') as $jadwal)
                                    <div class="flex flex-col gap-4 rounded-2xl border border-slate-100 bg-slate-50/70 p-4 sm:flex-row sm:items-center">
                                        <div class="flex min-w-28 items-center gap-2 text-sm font-bold text-[#0B1C2D]">
                                            <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                            {{ $jadwal->jam }}
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <h4 class="font-bold text-slate-800">{{ $jadwal->kegiatan }}</h4>
                                            <div class="mt-2 flex flex-wrap gap-2 text-xs">
                                                <span class="rounded-full bg-blue-50 px-3 py-1 font-medium text-blue-700">
                                                    {{ $jadwal->jenis ?? 'Kegiatan' }}
                                                </span>
                                                <span class="rounded-full bg-slate-200 px-3 py-1 font-medium text-slate-600">
                                                    {{ $jadwal->kelasTahfizh?->nama ?? 'Semua Kelas' }}
                                                </span>
                                            </div>
                                        </div>

                                        <div class="text-sm text-slate-500 sm:max-w-40 sm:text-right">
                                            <p class="font-medium text-slate-700">{{ $jadwal->kanal ?: 'Belum ditentukan' }}</p>
                                            <p class="mt-1 text-xs">Media kegiatan</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
