@extends('layouts.santri')

@section('title', 'Profil Santri')
@section('page_title', 'Profil Saya')

@section('content')
<div class="space-y-6">

    <div class="relative overflow-hidden rounded-3xl bg-navy-900 p-6 sm:p-8 text-white">
        <div class="absolute -right-12 -top-16 h-64 w-64 rounded-full bg-emerald-500/10"></div>
        <div class="relative z-10">
            <p class="text-xs font-semibold tracking-wider text-emerald-300">AKUN SANTRI</p>
            <h2 class="mt-3 text-2xl font-bold sm:text-3xl">Profil Saya</h2>
            <p class="mt-2 max-w-xl text-sm text-slate-300">
                Informasi pribadi dan identitas akun Teman Tahfizh Online.
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

        <div class="rounded-2xl border border-slate-200 bg-white p-6 text-center">
            <div class="mx-auto flex h-28 w-28 items-center justify-center overflow-hidden rounded-full border-4 border-emerald-100 bg-slate-100 text-3xl font-bold text-navy-900">
                @if($profil->foto)
                    <img src="{{ asset('storage/'.$profil->foto) }}" alt="Foto profil" class="h-full w-full object-cover">
                @else
                    {{ strtoupper(substr($profil->user->name ?? 'S', 0, 1)) }}
                @endif
            </div>

            <h3 class="mt-4 text-lg font-bold text-navy-900">
                {{ $profil->user->name ?? 'Santri' }}
            </h3>
            <p class="mt-1 text-sm text-slate-500">{{ $profil->user->email ?? '-' }}</p>

            <span class="mt-4 inline-flex rounded-full px-3 py-1 text-xs font-semibold
                {{ $profil->status === 'Aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                {{ $profil->status ?? 'Belum ada status' }}
            </span>

            <div class="mt-6 border-t border-slate-100 pt-5 text-left">
                <h4 class="text-sm font-bold text-slate-800">Ganti Foto Profil</h4>
                <p class="mt-1 text-xs leading-relaxed text-slate-500">
                    Format JPG, PNG, atau WebP. Maksimal ukuran 2 MB.
                </p>

                <form action="{{ route('santri.profil.foto') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-3">
                    @csrf
                    <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" required
                        class="block w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-2 file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100">
                    <button type="submit" class="w-full rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                        Simpan Foto
                    </button>
                </form>
            </div>
        </div>

        <div class="space-y-6 lg:col-span-2">

            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <h3 class="text-base font-bold text-navy-900">Informasi Pribadi</h3>
                <p class="mt-1 text-xs text-slate-500">Informasi ini dikelola oleh Admin.</p>

                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-slate-500">Nama Lengkap</p>
                        <p class="mt-1 font-semibold text-slate-800">{{ $profil->user->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Nomor Induk Santri</p>
                        <p class="mt-1 font-semibold text-slate-800">{{ $profil->nis ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Email</p>
                        <p class="mt-1 break-all font-semibold text-slate-800">{{ $profil->user->email ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Jenis Kelamin</p>
                        <p class="mt-1 font-semibold text-slate-800">
                            {{ $profil->gender === 'L' ? 'Laki-laki' : ($profil->gender === 'P' ? 'Perempuan' : '-') }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Nomor HP</p>
                        <p class="mt-1 font-semibold text-slate-800">{{ $profil->no_hp ?: '-' }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <h3 class="text-base font-bold text-navy-900">Informasi Pendidikan</h3>
                <p class="mt-1 text-xs text-slate-500">Informasi kelas dan pembimbing halaqah.</p>

                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-slate-500">Kelas Tahfizh</p>
                        <p class="mt-1 font-semibold text-slate-800">{{ $profil->kelasTahfizh->nama ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Program</p>
                        <p class="mt-1 font-semibold text-slate-800">{{ $profil->kelasTahfizh->program ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Guru Pembimbing</p>
                        <p class="mt-1 font-semibold text-slate-800">{{ $profil->guruProfile->user->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Status Santri</p>
                        <p class="mt-1 font-semibold text-slate-800">{{ $profil->status ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <h3 class="text-base font-bold text-navy-900">Capaian Hafalan</h3>
                <div class="mt-4 flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-500">Hafalan saat ini</p>
                        <p class="mt-1 text-2xl font-bold text-navy-900">{{ $profil->capaian_label ?? '0 Juz' }}</p>
                    </div>
                    <p class="text-2xl font-bold text-emerald-600">{{ min(100, max(0, (int) $profil->capaian_persen)) }}%</p>
                </div>
                <div class="mt-4 h-2 overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full bg-emerald-500" style="width: {{ min(100, max(0, (int) $profil->capaian_persen)) }}%"></div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
