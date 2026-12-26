@extends('layouts.guru')

@section('title', 'Setoran Hafalan')
@section('page_title', 'Setoran Hafalan')

@section('content')
<div class="space-y-6">

    @if (session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6">
        <h2 class="text-lg font-bold text-navy-900">Catat Setoran Hafalan</h2>
        <p class="text-sm text-slate-500 mt-0.5">Tambahkan catatan ziyadah santri pada daftar sesi ini.</p>

        <form method="POST" action="{{ route('guru.setoran.store') }}" class="mt-5 space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Santri</label>
                <select name="santri_profile_id" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-900 focus:border-emerald-500 focus:outline-none">
                    @forelse ($santriOptions ?? [] as $opt)
                        <option value="{{ $opt['id'] }}" {{ (string) old('santri_profile_id') === (string) $opt['id'] ? 'selected' : '' }}>
                            {{ $opt['label'] }}
                        </option>
                    @empty
                        <option value="">Belum ada data santri terdaftar</option>
                    @endforelse
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Surah</label>
                <input type="text" name="surah" value="{{ old('surah') }}" placeholder="Contoh: An-Naba"
                       class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-900 focus:border-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Rentang Ayat</label>
                <input type="text" name="rentang_ayat" value="{{ old('rentang_ayat') }}" placeholder="Contoh: 1–30"
                       class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-900 focus:border-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Predikat</label>
                <select name="predikat" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-900 focus:border-emerald-500 focus:outline-none">
                    @foreach (['Mutqin', 'Lancar', 'Perlu Ulang'] as $pred)
                        <option value="{{ $pred }}" {{ old('predikat', 'Mutqin') === $pred ? 'selected' : '' }}>{{ $pred }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit"
                    class="w-full inline-flex items-center justify-center rounded-xl bg-emerald-600 hover:bg-emerald-500 px-4 py-3 text-sm font-semibold text-white transition">
                Simpan Setoran
            </button>
        </form>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200/80">
            <h3 class="text-base font-bold text-navy-900">Riwayat Setoran Santri</h3>
            <p class="text-xs text-slate-500 mt-0.5">Catatan setoran hafalan terbaru</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-xs font-semibold text-slate-500">
                        <th class="py-3 px-5">Santri</th>
                        <th class="py-3 px-5">Surah & Ayat</th>
                        <th class="py-3 px-5">Predikat</th>
                        <th class="py-3 px-5">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($riwayatSetoran ?? [] as $row)
                        <tr>
                            <td class="py-3.5 px-5 font-semibold text-navy-900">{{ $row['santri_label'] }}</td>
                            <td class="py-3.5 px-5 text-slate-600">{{ $row['ayat_label'] }}</td>
                            <td class="py-3.5 px-5">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ \Illuminate\Support\Str::contains(strtolower($row['predikat'] ?? ''), 'ulang') ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700' }}">
                                    {{ $row['predikat'] ?? 'Lancar' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-xs text-slate-500">{{ $row['waktu_label'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 px-5 text-center text-xs text-slate-500">
                                Belum ada riwayat setoran santri yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection