@extends('layouts.guru')

@section('title', 'Murajaah')
@section('page_title', 'Murajaah')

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

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-navy-900">Pemantauan Murajaah Hafalan</h2>
            <p class="text-sm text-slate-500 mt-0.5">Rekap pengulangan hafalan juz/surah yang telah disetorkan santri binaan.</p>
        </div>
        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70 shrink-0">
            Target Pekan Ini: {{ $targetMurajaahPekan ?? 4 }}x Murajaah / Santri
        </span>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 sm:p-6">
        <h3 class="text-base font-bold text-navy-900">Catat Sesi Murajaah</h3>
        <p class="text-xs text-slate-500 mt-0.5">Pilih juz, surah, serta tentukan apakah satu surah penuh atau rentang ayat.</p>

        <form method="POST" action="{{ route('guru.murajaah.store') }}" class="mt-4 space-y-4">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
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
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Metode Murajaah</label>
                    <select name="metode" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-900 focus:border-emerald-500 focus:outline-none">
                        @foreach (['Disimak Guru', 'Tasmi / Pasangan', 'Murajaah Mandiri'] as $met)
                            <option value="{{ $met }}" {{ old('metode', 'Disimak Guru') === $met ? 'selected' : '' }}>{{ $met }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Juz</label>
                    @php $selectedJuz = old('juz', 'Juz 30'); @endphp
                    <select id="selectJuz" name="juz" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-900 focus:border-emerald-500 focus:outline-none">
                        @for ($j = 30; $j >= 1; $j--)
                            @php $juzVal = "Juz {$j}"; @endphp
                            <option value="{{ $juzVal }}" {{ $selectedJuz === $juzVal ? 'selected' : '' }}>{{ $juzVal }}</option>
                        @endfor
                    </select>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-semibold text-slate-700">Surah</label>
                        <label class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-emerald-700 cursor-pointer">
                            <input type="checkbox" id="toggleMultiSurah" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                            <span>Pilih beberapa surah</span>
                        </label>
                    </div>

                    <div id="singleSurahWrap">
                        <select id="selectSurah" name="surah" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-900 focus:border-emerald-500 focus:outline-none">
                            <option value="">-- Pilih Surah --</option>
                        </select>
                    </div>

                    <div id="multiSurahWrap" class="hidden rounded-xl border border-slate-200 bg-slate-50/70 p-3 max-h-48 overflow-y-auto space-y-1.5">
                        <div class="flex items-center justify-between pb-1.5 mb-1 border-b border-slate-200/80 text-[11px]">
                            <span class="font-semibold text-slate-600">Centang surah pada juz terpilih:</span>
                            <button type="button" id="btnPilihSemuaSurah" class="font-semibold text-emerald-700 hover:underline">
                                Pilih Semua
                            </button>
                        </div>
                        <div id="checkboxSurahList" class="grid grid-cols-1 sm:grid-cols-2 gap-1.5"></div>
                    </div>

                    <p id="infoJumlahAyat" class="text-xs font-medium text-emerald-700 mt-1.5">
                        Pilih surah untuk melihat jumlah ayat.
                    </p>
                </div>
            </div>

            <input type="hidden" id="jumlahAyatSurah" name="total_ayat_terpilih" value="{{ old('total_ayat_terpilih') }}">

            <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-4 space-y-3">
                <div class="flex flex-wrap items-center gap-5">
                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                        <input type="radio" name="mode_ayat" value="penuh" class="text-emerald-600 focus:ring-emerald-500"
                               {{ old('mode_ayat', 'penuh') === 'penuh' ? 'checked' : '' }}>
                        <span>Satu Surah Penuh (tanpa rentang ayat)</span>
                    </label>
                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                        <input type="radio" name="mode_ayat" value="rentang" class="text-emerald-600 focus:ring-emerald-500"
                               {{ old('mode_ayat') === 'rentang' ? 'checked' : '' }}>
                        <span>Rentang Ayat Tertentu</span>
                    </label>
                </div>

                <div id="boxRentangAyat" class="{{ old('mode_ayat', 'penuh') === 'penuh' ? 'hidden' : '' }} space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Batas Ayat Surah Terakhir (Opsional)</label>
                            <input type="number" min="1" id="batasAyatTerakhir"
                                   placeholder="Contoh: 15 (s.d. ayat 15 surah terakhir)"
                                   class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-900 focus:border-emerald-500 focus:outline-none">
                            <p id="hintSurahTerakhir" class="text-[11px] text-slate-500 mt-1">
                                Berguna jika surah terakhir hanya diulang sampai ayat tertentu.
                            </p>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Keterangan / Rentang Ayat</label>
                            <input type="text" id="inputRentangAyat" name="rentang_ayat" value="{{ old('rentang_ayat') }}"
                                   placeholder="Contoh: Nuh s.d. ayat 15 atau 1-20"
                                   class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-900 focus:border-emerald-500 focus:outline-none">
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Cakupan / Catatan</label>
                <input type="text" name="cakupan" value="{{ old('cakupan') }}" placeholder="Contoh: Sesuai target harian"
                       class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-navy-900 focus:border-emerald-500 focus:outline-none">
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                <span class="text-xs text-slate-400">Waktu pencatatan otomatis tercatat saat disimpan.</span>
                <button type="submit"
                        class="inline-flex items-center justify-center rounded-xl bg-emerald-600 hover:bg-emerald-500 px-5 py-2.5 text-sm font-semibold text-white transition">
                    Simpan Murajaah
                </button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @forelse ($rekapSantri ?? [] as $item)
            @php
                $isTambahan = ($item['status_label'] ?? '') === 'Perlu Tambahan';
                $metaColor = $isTambahan ? 'text-amber-600' : 'text-emerald-600';
            @endphp
            <div class="bg-white border border-slate-200/80 rounded-2xl p-5 flex flex-col justify-between gap-2">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ $item['nama_upper'] }}</p>
                    <p class="text-sm font-bold text-navy-900 mt-1.5">{{ $item['materi'] }}</p>
                </div>
                <div class="pt-1">
                    <p class="text-xs font-semibold {{ $metaColor }}">
                        {{ $item['jumlah_pekan_ini'] }}x Pekan Ini • {{ $item['status_label'] }}
                    </p>
                    @if (!empty($item['waktu']))
                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $item['waktu'] }}@if(!empty($item['metode'])) • {{ $item['metode'] }}@endif</p>
                    @endif
                </div>
            </div>
        @empty
            <div class="md:col-span-3 bg-white border border-slate-200/80 rounded-2xl p-6 text-center text-xs text-slate-500">
                Belum ada data santri binaan yang tercatat.
            </div>
        @endforelse
    </div>

</div>

<script>
(function () {
    const surahByJuz = {
        "Juz 1": [
            { nama: "Al-Fatihah", ayat: 7, juzAyat: "Ayat 1-7" },
            { nama: "Al-Baqarah", ayat: 286, juzAyat: "Ayat 1-141" }
        ],
        "Juz 2": [
            { nama: "Al-Baqarah", ayat: 286, juzAyat: "Ayat 142-252" }
        ],
        "Juz 3": [
            { nama: "Al-Baqarah", ayat: 286, juzAyat: "Ayat 253-286" },
            { nama: "Ali 'Imran", ayat: 200, juzAyat: "Ayat 1-92" }
        ],
        "Juz 4": [
            { nama: "Ali 'Imran", ayat: 200, juzAyat: "Ayat 93-200" },
            { nama: "An-Nisa", ayat: 176, juzAyat: "Ayat 1-23" }
        ],
        "Juz 5": [
            { nama: "An-Nisa", ayat: 176, juzAyat: "Ayat 24-147" }
        ],
        "Juz 6": [
            { nama: "An-Nisa", ayat: 176, juzAyat: "Ayat 148-176" },
            { nama: "Al-Ma'idah", ayat: 120, juzAyat: "Ayat 1-81" }
        ],
        "Juz 7": [
            { nama: "Al-Ma'idah", ayat: 120, juzAyat: "Ayat 82-120" },
            { nama: "Al-An'am", ayat: 165, juzAyat: "Ayat 1-110" }
        ],
        "Juz 8": [
            { nama: "Al-An'am", ayat: 165, juzAyat: "Ayat 111-165" },
            { nama: "Al-A'raf", ayat: 206, juzAyat: "Ayat 1-87" }
        ],
        "Juz 9": [
            { nama: "Al-A'raf", ayat: 206, juzAyat: "Ayat 88-206" },
            { nama: "Al-Anfal", ayat: 75, juzAyat: "Ayat 1-40" }
        ],
        "Juz 10": [
            { nama: "Al-Anfal", ayat: 75, juzAyat: "Ayat 41-75" },
            { nama: "At-Taubah", ayat: 129, juzAyat: "Ayat 1-92" }
        ],
        "Juz 11": [
            { nama: "At-Taubah", ayat: 129, juzAyat: "Ayat 93-129" },
            { nama: "Hud", ayat: 123, juzAyat: "Ayat 1-5" },
            { nama: "Yusuf", ayat: 111, juzAyat: "Ayat 1-52" }
        ],
        "Juz 12": [
            { nama: "Yusuf", ayat: 111, juzAyat: "Ayat 53-111" },
            { nama: "Ar-Ra'd", ayat: 43, juzAyat: "Ayat 1-43" }
        ],
        "Juz 13": [
            { nama: "Ibrahim", ayat: 52, juzAyat: "Ayat 1-52" },
            { nama: "Al-Hijr", ayat: 99, juzAyat: "Ayat 1-99" }
        ],
        "Juz 14": [
            { nama: "An-Nahl", ayat: 128, juzAyat: "Ayat 1-128" },
            { nama: "Al-Isra'", ayat: 111, juzAyat: "Ayat 1" }
        ],
        "Juz 15": [
            { nama: "Al-Isra'", ayat: 111, juzAyat: "Ayat 2-111" },
            { nama: "Al-Kahf", ayat: 110, juzAyat: "Ayat 1-74" }
        ],
        "Juz 16": [
            { nama: "Al-Kahf", ayat: 110, juzAyat: "Ayat 75-110" },
            { nama: "Maryam", ayat: 98, juzAyat: "Ayat 1-98" },
            { nama: "Ta Ha", ayat: 135, juzAyat: "Ayat 1-135" }
        ],
        "Juz 17": [
            { nama: "Al-Anbiya'", ayat: 112, juzAyat: "Ayat 1-112" },
            { nama: "Al-Hajj", ayat: 78, juzAyat: "Ayat 1-78" }
        ],
        "Juz 18": [
            { nama: "Al-Mu'minun", ayat: 118, juzAyat: "Ayat 1-118" },
            { nama: "An-Nur", ayat: 64, juzAyat: "Ayat 1-64" },
            { nama: "Al-Furqan", ayat: 77, juzAyat: "Ayat 1-20" }
        ],
        "Juz 19": [
            { nama: "Al-Furqan", ayat: 77, juzAyat: "Ayat 21-77" },
            { nama: "Asy-Syu'ara'", ayat: 227, juzAyat: "Ayat 1-227" },
            { nama: "An-Naml", ayat: 93, juzAyat: "Ayat 1-55" }
        ],
        "Juz 20": [
            { nama: "An-Naml", ayat: 93, juzAyat: "Ayat 56-93" },
            { nama: "Al-Qasas", ayat: 88, juzAyat: "Ayat 1-88" },
            { nama: "Al-'Ankabut", ayat: 69, juzAyat: "Ayat 1-45" }
        ],
        "Juz 21": [
            { nama: "Al-'Ankabut", ayat: 69, juzAyat: "Ayat 46-69" },
            { nama: "Ar-Rum", ayat: 60, juzAyat: "Ayat 1-60" },
            { nama: "Luqman", ayat: 34, juzAyat: "Ayat 1-34" },
            { nama: "As-Sajdah", ayat: 30, juzAyat: "Ayat 1-30" },
            { nama: "Al-Ahzab", ayat: 73, juzAyat: "Ayat 1-30" }
        ],
        "Juz 22": [
            { nama: "Al-Ahzab", ayat: 73, juzAyat: "Ayat 31-73" },
            { nama: "Saba'", ayat: 54, juzAyat: "Ayat 1-54" },
            { nama: "Fatir", ayat: 45, juzAyat: "Ayat 1-45" },
            { nama: "Ya Sin", ayat: 83, juzAyat: "Ayat 1-27" }
        ],
        "Juz 23": [
            { nama: "Ya Sin", ayat: 83, juzAyat: "Ayat 28-83" },
            { nama: "As-Saffat", ayat: 182, juzAyat: "Ayat 1-182" },
            { nama: "Sad", ayat: 88, juzAyat: "Ayat 1-88" },
            { nama: "Az-Zumar", ayat: 75, juzAyat: "Ayat 1-31" }
        ],
        "Juz 24": [
            { nama: "Az-Zumar", ayat: 75, juzAyat: "Ayat 32-75" },
            { nama: "Ghafir", ayat: 85, juzAyat: "Ayat 1-85" },
            { nama: "Fussilat", ayat: 54, juzAyat: "Ayat 1-46" }
        ],
        "Juz 25": [
            { nama: "Fussilat", ayat: 54, juzAyat: "Ayat 47-54" },
            { nama: "Asy-Syura", ayat: 53, juzAyat: "Ayat 1-53" },
            { nama: "Az-Zukhruf", ayat: 89, juzAyat: "Ayat 1-89" },
            { nama: "Ad-Dukhan", ayat: 59, juzAyat: "Ayat 1-59" },
            { nama: "Al-Jasiyah", ayat: 37, juzAyat: "Ayat 1-37" }
        ],
        "Juz 26": [
            { nama: "Al-Ahqaf", ayat: 35, juzAyat: "Ayat 1-35" },
            { nama: "Muhammad", ayat: 38, juzAyat: "Ayat 1-38" },
            { nama: "Al-Fath", ayat: 29, juzAyat: "Ayat 1-29" },
            { nama: "Al-Hujurat", ayat: 18, juzAyat: "Ayat 1-18" },
            { nama: "Qaf", ayat: 45, juzAyat: "Ayat 1-45" },
            { nama: "Az-Zariyat", ayat: 60, juzAyat: "Ayat 1-30" }
        ],
        "Juz 27": [
            { nama: "Az-Zariyat", ayat: 60, juzAyat: "Ayat 31-60" },
            { nama: "At-Tur", ayat: 49, juzAyat: "Ayat 1-49" },
            { nama: "An-Najm", ayat: 62, juzAyat: "Ayat 1-62" },
            { nama: "Al-Qamar", ayat: 55, juzAyat: "Ayat 1-55" },
            { nama: "Ar-Rahman", ayat: 78, juzAyat: "Ayat 1-78" },
            { nama: "Al-Waqi'ah", ayat: 96, juzAyat: "Ayat 1-96" },
            { nama: "Al-Hadid", ayat: 29, juzAyat: "Ayat 1-29" }
        ],
        "Juz 28": [
            { nama: "Al-Mujadilah", ayat: 22, juzAyat: "Ayat 1-22" },
            { nama: "Al-Hasyr", ayat: 24, juzAyat: "Ayat 1-24" },
            { nama: "Al-Mumtahanah", ayat: 13, juzAyat: "Ayat 1-13" },
            { nama: "As-Saff", ayat: 14, juzAyat: "Ayat 1-14" },
            { nama: "Al-Jumu'ah", ayat: 11, juzAyat: "Ayat 1-11" },
            { nama: "Al-Munafiqun", ayat: 11, juzAyat: "Ayat 1-11" },
            { nama: "At-Tagabun", ayat: 18, juzAyat: "Ayat 1-18" },
            { nama: "At-Talaq", ayat: 12, juzAyat: "Ayat 1-12" },
            { nama: "At-Tahrim", ayat: 12, juzAyat: "Ayat 1-12" }
        ],
        "Juz 29": [
            { nama: "Al-Mulk", ayat: 30, juzAyat: "Ayat 1-30" },
            { nama: "Al-Qalam", ayat: 52, juzAyat: "Ayat 1-52" },
            { nama: "Al-Haqqah", ayat: 52, juzAyat: "Ayat 1-52" },
            { nama: "Al-Ma'arij", ayat: 44, juzAyat: "Ayat 1-44" },
            { nama: "Nuh", ayat: 28, juzAyat: "Ayat 1-28" },
            { nama: "Al-Jinn", ayat: 28, juzAyat: "Ayat 1-28" },
            { nama: "Al-Muzzammil", ayat: 20, juzAyat: "Ayat 1-20" },
            { nama: "Al-Muddatstsir", ayat: 56, juzAyat: "Ayat 1-56" },
            { nama: "Al-Qiyamah", ayat: 40, juzAyat: "Ayat 1-40" },
            { nama: "Al-Insan", ayat: 31, juzAyat: "Ayat 1-31" },
            { nama: "Al-Mursalat", ayat: 50, juzAyat: "Ayat 1-50" }
        ],
        "Juz 30": [
            { nama: "An-Naba'", ayat: 40, juzAyat: "Ayat 1-40" },
            { nama: "An-Nazi'at", ayat: 46, juzAyat: "Ayat 1-46" },
            { nama: "'Abasa", ayat: 42, juzAyat: "Ayat 1-42" },
            { nama: "At-Takwir", ayat: 29, juzAyat: "Ayat 1-29" },
            { nama: "Al-Infitar", ayat: 19, juzAyat: "Ayat 1-19" },
            { nama: "Al-Mutaffifin", ayat: 36, juzAyat: "Ayat 1-36" },
            { nama: "Al-Insyiqaq", ayat: 25, juzAyat: "Ayat 1-25" },
            { nama: "Al-Buruj", ayat: 22, juzAyat: "Ayat 1-22" },
            { nama: "At-Tariq", ayat: 17, juzAyat: "Ayat 1-17" },
            { nama: "Al-A'la", ayat: 19, juzAyat: "Ayat 1-19" },
            { nama: "Al-Ghasyiyah", ayat: 26, juzAyat: "Ayat 1-26" },
            { nama: "Al-Fajr", ayat: 30, juzAyat: "Ayat 1-30" },
            { nama: "Al-Balad", ayat: 20, juzAyat: "Ayat 1-20" },
            { nama: "Asy-Syams", ayat: 15, juzAyat: "Ayat 1-15" },
            { nama: "Al-Lail", ayat: 21, juzAyat: "Ayat 1-21" },
            { nama: "Ad-Duha", ayat: 11, juzAyat: "Ayat 1-11" },
            { nama: "Asy-Syarh", ayat: 8, juzAyat: "Ayat 1-8" },
            { nama: "At-Tin", ayat: 8, juzAyat: "Ayat 1-8" },
            { nama: "Al-'Alaq", ayat: 19, juzAyat: "Ayat 1-19" },
            { nama: "Al-Qadr", ayat: 5, juzAyat: "Ayat 1-5" },
            { nama: "Al-Bayyinah", ayat: 8, juzAyat: "Ayat 1-8" },
            { nama: "Az-Zalzalah", ayat: 8, juzAyat: "Ayat 1-8" },
            { nama: "Al-'Adiyat", ayat: 11, juzAyat: "Ayat 1-11" },
            { nama: "Al-Qari'ah", ayat: 11, juzAyat: "Ayat 1-11" },
            { nama: "At-Takasur", ayat: 8, juzAyat: "Ayat 1-8" },
            { nama: "Al-'Asr", ayat: 3, juzAyat: "Ayat 1-3" },
            { nama: "Al-Humazah", ayat: 9, juzAyat: "Ayat 1-9" },
            { nama: "Al-Fil", ayat: 5, juzAyat: "Ayat 1-5" },
            { nama: "Quraisy", ayat: 4, juzAyat: "Ayat 1-4" },
            { nama: "Al-Ma'un", ayat: 7, juzAyat: "Ayat 1-7" },
            { nama: "Al-Kausar", ayat: 3, juzAyat: "Ayat 1-3" },
            { nama: "Al-Kafirun", ayat: 6, juzAyat: "Ayat 1-6" },
            { nama: "An-Nasr", ayat: 3, juzAyat: "Ayat 1-3" },
            { nama: "Al-Lahab", ayat: 5, juzAyat: "Ayat 1-5" },
            { nama: "Al-Ikhlas", ayat: 4, juzAyat: "Ayat 1-4" },
            { nama: "Al-Falaq", ayat: 5, juzAyat: "Ayat 1-5" },
            { nama: "An-Nas", ayat: 6, juzAyat: "Ayat 1-6" }
        ]
    };

    function initMurajaahForm() {
        const selectJuz = document.getElementById('selectJuz');
        const selectSurah = document.getElementById('selectSurah');
        const toggleMulti = document.getElementById('toggleMultiSurah');
        const singleWrap = document.getElementById('singleSurahWrap');
        const multiWrap = document.getElementById('multiSurahWrap');
        const checkboxList = document.getElementById('checkboxSurahList');
        const btnPilihSemua = document.getElementById('btnPilihSemuaSurah');
        const infoAyat = document.getElementById('infoJumlahAyat');
        const hiddenJumlahAyat = document.getElementById('jumlahAyatSurah');
        const boxRentang = document.getElementById('boxRentangAyat');
        const inputRentang = document.getElementById('inputRentangAyat');
        const radiosMode = document.querySelectorAll('input[name="mode_ayat"]');

        if (!selectJuz || !selectSurah) return;

        const oldSurah = @json(old('surah', ''));
        const oldSurahList = @json(old('surah_list', []));

        function isMultiMode() {
            return Boolean(toggleMulti && toggleMulti.checked);
        }

        function updateAyatInfo() {
            if (!infoAyat || !hiddenJumlahAyat) return;

            if (isMultiMode()) {
                const checkedBoxes = checkboxList ? Array.from(checkboxList.querySelectorAll('input[type="checkbox"]:checked')) : [];
                if (checkedBoxes.length > 0) {
                    const totalAyat = checkedBoxes.reduce(function (sum, cb) {
                        return sum + parseInt(cb.dataset.ayat || '0', 10);
                    }, 0);
                    const names = checkedBoxes.map(function (cb) { return cb.value; }).join(', ');
                    infoAyat.textContent = checkedBoxes.length + ' surah terpilih (' + names + ') • Total ' + totalAyat + ' ayat';
                    hiddenJumlahAyat.value = totalAyat;
                } else {
                    infoAyat.textContent = 'Centang satu atau beberapa surah untuk melihat total ayat.';
                    hiddenJumlahAyat.value = '';
                }
                return;
            }

            const chosen = selectSurah.options[selectSurah.selectedIndex];
            const ayatCount = chosen ? parseInt(chosen.dataset.ayat || '0', 10) : 0;
            const juzAyat = chosen ? (chosen.dataset.juzAyat || '') : '';

            if (chosen && chosen.value && ayatCount > 0) {
                const porsiText = juzAyat ? ' (di juz ini: ' + juzAyat + ')' : '';
                infoAyat.textContent = 'Jumlah ayat surah ' + chosen.value + ': ' + ayatCount + ' ayat' + porsiText;
                hiddenJumlahAyat.value = ayatCount;
            } else {
                infoAyat.textContent = 'Pilih surah untuk melihat jumlah ayat.';
                hiddenJumlahAyat.value = '';
            }
        }

        function populateSurah(selectedSurahName, checkedNames) {
            const juzVal = selectJuz.value;
            const list = surahByJuz[juzVal] || [];
            const checkedSet = new Set(Array.isArray(checkedNames) ? checkedNames : []);

            selectSurah.innerHTML = '<option value="">-- Pilih Surah --</option>';
            if (checkboxList) checkboxList.innerHTML = '';

            list.forEach(function (item, idx) {
                const opt = document.createElement('option');
                opt.value = item.nama;
                opt.dataset.ayat = item.ayat;
                opt.dataset.juzAyat = item.juzAyat || '';
                opt.textContent = item.nama + ' (' + item.ayat + ' ayat)';
                if (selectedSurahName && selectedSurahName === item.nama) {
                    opt.selected = true;
                }
                selectSurah.appendChild(opt);

                if (checkboxList) {
                    const idCb = 'cb_surah_' + idx;
                    const label = document.createElement('label');
                    label.htmlFor = idCb;
                    label.className = 'flex items-center gap-2 rounded-lg bg-white px-2.5 py-1.5 border border-slate-200/80 text-xs text-navy-900 cursor-pointer hover:border-emerald-400';

                    const cb = document.createElement('input');
                    cb.type = 'checkbox';
                    cb.id = idCb;
                    cb.name = 'surah_list[]';
                    cb.value = item.nama;
                    cb.dataset.ayat = item.ayat;
                    cb.className = 'rounded border-slate-300 text-emerald-600 focus:ring-emerald-500';
                    if (checkedSet.has(item.nama)) {
                        cb.checked = true;
                    }
                    cb.addEventListener('change', updateAyatInfo);

                    const span = document.createElement('span');
                    span.className = 'truncate';
                    span.textContent = item.nama + ' (' + item.ayat + ')';

                    label.appendChild(cb);
                    label.appendChild(span);
                    checkboxList.appendChild(label);
                }
            });

            updateAyatInfo();
        }

        function syncSurahModeUI() {
            const multi = isMultiMode();
            if (singleWrap && multiWrap) {
                if (multi) {
                    singleWrap.classList.add('hidden');
                    multiWrap.classList.remove('hidden');
                    selectSurah.value = '';
                } else {
                    singleWrap.classList.remove('hidden');
                    multiWrap.classList.add('hidden');
                    if (checkboxList) {
                        checkboxList.querySelectorAll('input[type="checkbox"]').forEach(function (cb) {
                            cb.checked = false;
                        });
                    }
                }
            }
            updateAyatInfo();
        }

        function updateModeAyat() {
            const activeRadio = document.querySelector('input[name="mode_ayat"]:checked');
            const mode = activeRadio ? activeRadio.value : 'penuh';
            if (boxRentang) {
                if (mode === 'penuh') {
                    boxRentang.classList.add('hidden');
                    if (inputRentang) inputRentang.value = '';
                } else {
                    boxRentang.classList.remove('hidden');
                }
            }
        }

        const batasAyatTerakhir = document.getElementById('batasAyatTerakhir');
        const hintSurahTerakhir = document.getElementById('hintSurahTerakhir');

        function syncBatasAyatTerakhir() {
            if (!batasAyatTerakhir || !inputRentang) return;
            const batas = parseInt(batasAyatTerakhir.value || '0', 10);
            if (batas <= 0) return;

            let lastSurahName = '';
            if (isMultiMode() && checkboxList) {
                const checkedBoxes = Array.from(checkboxList.querySelectorAll('input[type="checkbox"]:checked'));
                if (checkedBoxes.length > 0) {
                    lastSurahName = checkedBoxes[checkedBoxes.length - 1].value;
                }
            } else if (selectSurah && selectSurah.value) {
                lastSurahName = selectSurah.value;
            }

            inputRentang.value = lastSurahName
                ? lastSurahName + ' s.d. ayat ' + batas
                : 's.d. ayat ' + batas;
        }

        function updateLastSurahHint() {
            if (!hintSurahTerakhir) return;
            let lastSurahName = '';
            let lastSurahAyat = 0;

            if (isMultiMode() && checkboxList) {
                const checkedBoxes = Array.from(checkboxList.querySelectorAll('input[type="checkbox"]:checked'));
                if (checkedBoxes.length > 0) {
                    const lastCb = checkedBoxes[checkedBoxes.length - 1];
                    lastSurahName = lastCb.value;
                    lastSurahAyat = parseInt(lastCb.dataset.ayat || '0', 10);
                }
            } else if (selectSurah && selectSurah.value) {
                const chosen = selectSurah.options[selectSurah.selectedIndex];
                lastSurahName = selectSurah.value;
                lastSurahAyat = chosen ? parseInt(chosen.dataset.ayat || '0', 10) : 0;
            }

            if (lastSurahName) {
                hintSurahTerakhir.textContent = 'Surah terakhir terpilih: ' + lastSurahName + (lastSurahAyat ? ' (total ' + lastSurahAyat + ' ayat)' : '');
            } else {
                hintSurahTerakhir.textContent = 'Berguna jika surah terakhir hanya diulang sampai ayat tertentu.';
            }
        }

        if (batasAyatTerakhir) {
            batasAyatTerakhir.addEventListener('input', syncBatasAyatTerakhir);
        }

        const origUpdateAyatInfo = updateAyatInfo;
        updateAyatInfo = function () {
            origUpdateAyatInfo();
            updateLastSurahHint();
            if (batasAyatTerakhir && parseInt(batasAyatTerakhir.value || '0', 10) > 0) {
                syncBatasAyatTerakhir();
            }
        };

        selectJuz.addEventListener('change', function () {
            populateSurah('', []);
        });
        selectSurah.addEventListener('change', updateAyatInfo);
        if (toggleMulti) {
            toggleMulti.addEventListener('change', syncSurahModeUI);
        }
        if (btnPilihSemua && checkboxList) {
            btnPilihSemua.addEventListener('click', function () {
                const allBoxes = Array.from(checkboxList.querySelectorAll('input[type="checkbox"]'));
                const allChecked = allBoxes.length > 0 && allBoxes.every(function (b) { return b.checked; });
                allBoxes.forEach(function (b) { b.checked = !allChecked; });
                btnPilihSemua.textContent = allChecked ? 'Pilih Semua' : 'Batal Pilih';
                updateAyatInfo();
            });
        }
        radiosMode.forEach(function (r) {
            r.addEventListener('change', updateModeAyat);
        });

        const hasOldMulti = Array.isArray(oldSurahList) && oldSurahList.length > 0;
        if (toggleMulti && hasOldMulti) {
            toggleMulti.checked = true;
            singleWrap.classList.add('hidden');
            multiWrap.classList.remove('hidden');
        }
        populateSurah(oldSurah, oldSurahList);
        updateModeAyat();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initMurajaahForm);
    } else {
        initMurajaahForm();
    }
})();
</script>
@endsection