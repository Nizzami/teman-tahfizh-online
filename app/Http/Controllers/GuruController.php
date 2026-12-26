<?php

namespace App\Http\Controllers;

use App\Models\GuruProfile;
use App\Models\Jadwal;
use App\Models\Murajaah;
use App\Models\SantriProfile;
use App\Models\SetoranHafalan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class GuruController extends Controller
{
public function index(Request $request)
    {
        $santriList = collect();
        if (class_exists(\App\Models\SantriProfile::class) && \Illuminate\Support\Facades\Schema::hasTable('santri_profiles')) {
            $instance = new \App\Models\SantriProfile();
            $relations = [];
            foreach (['user', 'kelasTahfizh', 'kelas'] as $rel) {
                if (method_exists($instance, $rel)) {
                    $relations[] = $rel;
                }
            }

            $q = \App\Models\SantriProfile::query();
            if (!empty($relations)) {
                $q->with($relations);
            }

            $santriList = $q->orderBy('id')->get();
        }

        $setoranTable = \Illuminate\Support\Facades\Schema::hasTable('setoran_hafalans')
            ? 'setoran_hafalans'
            : (\Illuminate\Support\Facades\Schema::hasTable('setoran_hafalan') ? 'setoran_hafalan' : null);

        $setoranAll = $setoranTable
            ? \Illuminate\Support\Facades\DB::table($setoranTable)->orderByDesc('id')->get()
            : collect();

        $murajaahTable = \Illuminate\Support\Facades\Schema::hasTable('murajaahs')
            ? 'murajaahs'
            : (\Illuminate\Support\Facades\Schema::hasTable('murajaah') ? 'murajaah' : null);

        $murajaahAll = $murajaahTable
            ? \Illuminate\Support\Facades\DB::table($murajaahTable)->orderByDesc('id')->get()
            : collect();

        $todayStr = now()->toDateString();
        $weekStart = now()->startOfWeek();
        $weekEnd = now()->endOfWeek();

        $setoranHariIniRows = $setoranAll->filter(function ($row) use ($todayStr) {
            $rawDate = $row->waktu_setor ?? $row->tanggal_setoran ?? $row->created_at ?? null;
            if (!$rawDate) {
                return false;
            }
            return \Illuminate\Support\Carbon::parse($rawDate)->toDateString() === $todayStr;
        });

        $murajaahPekanIniRows = $murajaahAll->filter(function ($row) use ($weekStart, $weekEnd) {
            $rawDate = $row->waktu_murajaah ?? $row->tanggal_murajaah ?? $row->created_at ?? null;
            if (!$rawDate) {
                return false;
            }
            $dt = \Illuminate\Support\Carbon::parse($rawDate);
            return $dt->betweenIncluded($weekStart, $weekEnd);
        });

        $jumlahSantriBinaan = $santriList->count();
        $penyebutSantri = max(1, $jumlahSantriBinaan);
        $setoranHariIni = $setoranHariIniRows->count();
        $murajaahPekanIni = $murajaahPekanIniRows->count();
        $rataMurajaahPerSantri = number_format($murajaahPekanIni / $penyebutSantri, 1, ',', '.');

        $setoranLancarHariIni = $setoranHariIniRows->filter(function ($row) {
            $val = strtolower((string) ($row->predikat ?? $row->status ?? $row->kualitas ?? 'lancar'));
            return !str_contains($val, 'ulang') && !str_contains($val, 'belum');
        })->count();

        $kehadiranPersen = 100;

        $targetStorePath = storage_path('app/target_hafalan_bulanan.json');
        $savedTargets = [];
        if (file_exists($targetStorePath)) {
            $decoded = json_decode((string) file_get_contents($targetStorePath), true);
            if (is_array($decoded)) {
                $savedTargets = $decoded;
            }
        }

        $progresSantri = $santriList->map(function ($s) use ($setoranAll, $murajaahAll, $savedTargets) {
            $nama = data_get($s, 'user.name')
                ?? (\Illuminate\Support\Facades\Schema::hasColumn('santri_profiles', 'nama') ? $s->nama : null)
                ?? ($s->nis ?? 'Santri #' . $s->id);

            $kelas = data_get($s, 'kelasTahfizh.nama')
                ?? data_get($s, 'kelasTahfizh.nama_kelas')
                ?? data_get($s, 'kelas.nama')
                ?? data_get($s, 'kelas.nama_kelas')
                ?? 'Halaqah Tahfizh';

            $lastSetoran = $setoranAll->where('santri_profile_id', $s->id)->first();
            $lastMurajaah = $murajaahAll->where('santri_profile_id', $s->id)->first();

            $terakhir = 'Belum ada setoran';
            if ($lastSetoran) {
                $surah = $lastSetoran->surah_nama ?? $lastSetoran->surah ?? 'Surah';
                $ayatAwal = $lastSetoran->ayat_awal ?? null;
                $ayatAkhir = $lastSetoran->ayat_akhir ?? null;
                $ayatText = ($ayatAwal && $ayatAkhir) ? " ({$ayatAwal}-{$ayatAkhir})" : '';
                $terakhir = "{$surah}{$ayatText}";
            } elseif ($lastMurajaah) {
                $terakhir = "Murajaah: " . ($lastMurajaah->materi ?? 'Sesi tercatat');
            }

            $customTarget = $savedTargets[(string) $s->id] ?? [];
            $targetHafalanJuz = max(1, (int) preg_replace('/[^0-9]/', '', (string) ($customTarget['target_hafalan_juz'] ?? 2)));
            $targetMurajaahJuz = max(1, (int) preg_replace('/[^0-9]/', '', (string) ($customTarget['target_murajaah_juz'] ?? 5)));
            $frekUlang = max(1, (int) ($customTarget['frekuensi_ulang_murajaah'] ?? 3));

            $totalAyatSantri = $setoranAll->where('santri_profile_id', $s->id)->sum(function ($r) {
                if (isset($r->jumlah_ayat) && (int) $r->jumlah_ayat > 0) {
                    return (int) $r->jumlah_ayat;
                }
                if (isset($r->ayat_awal, $r->ayat_akhir) && (int) $r->ayat_akhir >= (int) $r->ayat_awal) {
                    return ((int) $r->ayat_akhir - (int) $r->ayat_awal) + 1;
                }
                return 0;
            });

            $jumlahMurajaahSantri = $murajaahAll->where('santri_profile_id', $s->id)->count();
            $juzTercapai = (int) floor($totalAyatSantri / 20);
            $targetSesiMurajaah = max(1, $targetMurajaahJuz * $frekUlang);

            $persenSetoran = min(100, (int) round(($juzTercapai / max(1, $targetHafalanJuz)) * 100));
            $persenMurajaah = min(100, (int) round(($jumlahMurajaahSantri / $targetSesiMurajaah) * 100));
            $persen = (int) round(($persenSetoran + $persenMurajaah) / 2);

            return [
                'id' => $s->id,
                'nama' => $nama,
                'kelas' => $kelas,
                'terakhir' => $terakhir,
                'target_label' => "{$juzTercapai} / {$targetHafalanJuz}",
                'persen' => $persen,
            ];
        });

        $hariMapAgenda = [
            'Sunday' => 'Ahad',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        ];

        $hariIniAgenda = $hariMapAgenda[now()->format('l')];
        $guruProfileAgenda = $request->attributes->get('guru_profile');
        $agendaGuru = collect();

        if ($guruProfileAgenda) {
            $kelasIdsAgenda = \App\Models\KelasTahfizh::where(
                'guru_profile_id',
                $guruProfileAgenda->id
            )->pluck('id');

            $agendaGuru = \App\Models\Jadwal::with('kelasTahfizh')
                ->whereRaw('LOWER(TRIM(hari)) = ?', [strtolower($hariIniAgenda)])
                ->where(function ($query) use ($guruProfileAgenda, $kelasIdsAgenda) {
                    $query->where('guru_profile_id', $guruProfileAgenda->id)
                        ->orWhereIn('kelas_tahfizh_id', $kelasIdsAgenda);
                })
                ->orderBy('jam')
                ->get()
                ->map(function ($jadwal) {
                    return [
                        'hari' => $jadwal->hari,
                        'jam' => $jadwal->jam,
                        'kegiatan' => $jadwal->kegiatan,
                        'kelas' => $jadwal->kelasTahfizh?->nama ?? 'Semua Kelas',
                        'jenis' => $jadwal->jenis,
                        'kanal' => $jadwal->kanal ?? '-',
                    ];
                });
        }

        $capaianTargetPersen = $progresSantri->count() > 0
            ? (int) round($progresSantri->avg('persen'))
            : 0;

        return view('guru.dashboard', compact(
            'santriList',
            'jumlahSantriBinaan',
            'setoranHariIni',
            'setoranLancarHariIni',
            'murajaahPekanIni',
            'rataMurajaahPerSantri',
            'capaianTargetPersen',
            'kehadiranPersen',
            'progresSantri'
        , 'agendaGuru'));
    }
    public function jadwal(Request $request)
    {
        $guruProfile = $request->attributes->get('guru_profile');

        abort_unless($guruProfile, 403, 'Profil guru tidak ditemukan.');

        $santriList = SantriProfile::with(['user', 'kelasTahfizh'])
            ->where('guru_profile_id', $guruProfile->id)
            ->orderBy('id')
            ->get();

        $kelasList = \App\Models\KelasTahfizh::where('guru_profile_id', $guruProfile->id)
            ->orderBy('nama')
            ->get();

        $jadwals = Jadwal::with(['kelasTahfizh', 'guruProfile.user'])
            ->where(function ($query) use ($guruProfile, $kelasList) {
                $query->where('guru_profile_id', $guruProfile->id)
                    ->orWhereIn(
                        'kelas_tahfizh_id',
                        $kelasList->pluck('id')
                    );
            })
            ->orderBy('hari')
            ->orderBy('jam')
            ->get();

        return view('guru.jadwal', compact(
            'santriList',
            'kelasList',
            'jadwals'
        ));
    }

    public function storeJadwal(Request $request)
    {
        $guruProfile = $request->attributes->get('guru_profile');
        abort_unless($guruProfile, 403);

        $validated = $request->validate([
            'kegiatan' => ['required', 'string', 'max:150'],
            'hari' => ['required', 'string', 'max:30'],
            'jam' => ['required', 'string', 'max:80'],
            'jenis' => ['required', 'in:Halaqah Setoran,Murajaah Bersama,Evaluasi'],
            'kelas_tahfizh_id' => ['nullable', 'exists:kelas_tahfizh,id'],
            'kanal' => ['nullable', 'string', 'max:120'],
        ]);

        if (!empty($validated['kelas_tahfizh_id'])) {
            $milikGuru = \App\Models\KelasTahfizh::where('id', $validated['kelas_tahfizh_id'])
                ->where('guru_profile_id', $guruProfile->id)
                ->exists();

            abort_unless($milikGuru, 403, 'Kelas bukan bagian dari binaan Anda.');
        }

        Jadwal::create([
            'kegiatan' => trim($validated['kegiatan']),
            'hari' => $validated['hari'],
            'jam' => trim($validated['jam']),
            'jenis' => $validated['jenis'],
            'kelas_tahfizh_id' => $validated['kelas_tahfizh_id'] ?? null,
            'guru_profile_id' => $guruProfile->id,
            'kanal' => trim($validated['kanal'] ?? '') ?: 'Online / Halaqah',
        ]);

        return redirect()->route('guru.jadwal')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function updateJadwal(Request $request, Jadwal $jadwal)
    {
        $guruProfile = $request->attributes->get('guru_profile');
        abort_unless($guruProfile, 403);
        abort_unless((int) $jadwal->guru_profile_id === (int) $guruProfile->id, 403);

        $validated = $request->validate([
            'kegiatan' => ['required', 'string', 'max:150'],
            'hari' => ['required', 'string', 'max:30'],
            'jam' => ['required', 'string', 'max:80'],
            'jenis' => ['required', 'in:Halaqah Setoran,Murajaah Bersama,Evaluasi'],
            'kelas_tahfizh_id' => ['nullable', 'exists:kelas_tahfizh,id'],
            'kanal' => ['nullable', 'string', 'max:120'],
        ]);

        if (!empty($validated['kelas_tahfizh_id'])) {
            $milikGuru = \App\Models\KelasTahfizh::where('id', $validated['kelas_tahfizh_id'])
                ->where('guru_profile_id', $guruProfile->id)
                ->exists();

            abort_unless($milikGuru, 403);
        }

        $jadwal->update([
            'kegiatan' => trim($validated['kegiatan']),
            'hari' => $validated['hari'],
            'jam' => trim($validated['jam']),
            'jenis' => $validated['jenis'],
            'kelas_tahfizh_id' => $validated['kelas_tahfizh_id'] ?? null,
            'kanal' => trim($validated['kanal'] ?? '') ?: 'Online / Halaqah',
        ]);

        return redirect()->route('guru.jadwal')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroyJadwal(Request $request, Jadwal $jadwal)
    {
        $guruProfile = $request->attributes->get('guru_profile');
        abort_unless($guruProfile, 403);
        abort_unless((int) $jadwal->guru_profile_id === (int) $guruProfile->id, 403);

        $jadwal->delete();

        return redirect()->route('guru.jadwal')
            ->with('success', 'Jadwal berhasil dihapus.');
    }    

public function santri()
{
    $santriList = SantriProfile::with(['user', 'kelasTahfizh', 'setoranHafalans' => fn ($q) => $q->latest('id')])
        ->latest('id')
        ->get()
        ->map(function ($item) {
            $terakhir = $item->setoranHafalans->first();
            $surah = $terakhir?->surah_nama ?? $terakhir?->surah ?? null;
            $ayatAwal = $terakhir?->ayat_awal ?? null;
            $ayatAkhir = $terakhir?->ayat_akhir ?? null;

            $hafalanTerakhir = $surah
                ? ($surah . ($ayatAwal || $ayatAkhir ? " ({$ayatAwal}-{$ayatAkhir})" : ''))
                : ($item->capaian_label ?? 'Belum ada setoran');

            $progress = max(0, min(100, (int) ($item->capaian_persen ?? 0)));
            $rawStatus = strtolower((string) ($terakhir?->predikat ?? $item->capaian_label ?? 'lancar'));
            $isUlang = str_contains($rawStatus, 'ulang') || str_contains($rawStatus, 'belum');

            return [
                'id' => $item->id,
                'nama' => $item->user?->name ?? ($item->nis ?? 'Santri #' . $item->id),
                'kelas' => $item->kelasTahfizh?->nama ?? 'Halaqah Tahfizh',
                'hafalan_terakhir' => $hafalanTerakhir,
                'progress' => $progress,
                'status_key' => $isUlang ? 'ulang' : 'mutqin',
                'status_label' => $isUlang ? 'Perlu Ulang' : (str_contains($rawStatus, 'mutqin') ? 'Mutqin' : 'Lancar'),
            ];
        });

    $totalBinaan = $santriList->count();
    $totalMutqin = $santriList->where('status_key', 'mutqin')->count();
    $totalUlang = $santriList->where('status_key', 'ulang')->count();
    $avgProgress = $totalBinaan > 0 ? (int) round($santriList->avg('progress')) : 0;

    return view('guru.santri', compact(
        'santriList',
        'totalBinaan',
        'totalMutqin',
        'totalUlang',
        'avgProgress'
    ));
}

public function setoran(Request $request)
    {
        $santriList = collect();

        if (class_exists(\App\Models\SantriProfile::class) && Schema::hasTable('santri_profiles')) {
            $instance = new \App\Models\SantriProfile();
            $relations = [];
            foreach (['user', 'kelasTahfizh', 'kelas'] as $rel) {
                if (method_exists($instance, $rel)) {
                    $relations[] = $rel;
                }
            }

            $q = \App\Models\SantriProfile::query();
            if (!empty($relations)) {
                $q->with($relations);
            }

            $santriList = $q->latest('id')->get();
        }

        $santriOptions = $santriList->map(function ($s) {
            $nama = data_get($s, 'user.name')
                ?? (Schema::hasColumn('santri_profiles', 'nama') ? $s->nama : null)
                ?? ($s->nis ?? 'Santri #' . $s->id);

            $kelas = data_get($s, 'kelasTahfizh.nama')
                ?? data_get($s, 'kelasTahfizh.nama_kelas')
                ?? data_get($s, 'kelas.nama')
                ?? data_get($s, 'kelas.nama_kelas')
                ?? 'Halaqah Tahfizh';

            return [
                'id' => $s->id,
                'nama' => $nama,
                'kelas' => $kelas,
                'label' => "{$nama} ({$kelas})",
            ];
        });

        $riwayatSetoran = collect();
        if (class_exists(\App\Models\SetoranHafalan::class) && Schema::hasTable('setoran_hafalans')) {
            $hasTanggal = Schema::hasColumn('setoran_hafalans', 'tanggal_setoran');
            $hasWaktu = Schema::hasColumn('setoran_hafalans', 'waktu_setor');
            $dateCol = $hasTanggal ? 'tanggal_setoran' : ($hasWaktu ? 'waktu_setor' : 'created_at');

            $sInstance = new \App\Models\SetoranHafalan();
            $sRelations = [];
            foreach (['santriProfile.user', 'santriProfile.kelasTahfizh', 'santriProfile'] as $rel) {
                $rootRel = explode('.', $rel)[0];
                if (method_exists($sInstance, $rootRel)) {
                    $sRelations[] = $rel;
                }
            }

            $sq = \App\Models\SetoranHafalan::query();
            if (!empty($sRelations)) {
                $sq->with($sRelations);
            }

            $riwayatSetoran = $sq->orderByDesc($dateCol)->orderByDesc('id')->limit(20)->get()->map(function ($item) use ($dateCol) {
                $santri = data_get($item, 'santriProfile');
                $nama = data_get($santri, 'user.name') ?? (data_get($santri, 'nis') ?? 'Santri');
                $kelas = data_get($santri, 'kelasTahfizh.nama') ?? 'Halaqah Tahfizh';

                $surah = $item->surah_nama ?? $item->surah ?? '-';
                $ayatAwal = $item->ayat_awal ?? null;
                $ayatAkhir = $item->ayat_akhir ?? null;
                $ayatLabel = ($ayatAwal !== null || $ayatAkhir !== null)
                    ? "{$surah} : {$ayatAwal}-{$ayatAkhir}"
                    : $surah;

                $rawDate = $item->{$dateCol} ?? $item->created_at;
                $waktuLabel = $rawDate
                    ? (\Illuminate\Support\Carbon::parse($rawDate)->isToday()
                        ? 'Hari ini â€¢ ' . \Illuminate\Support\Carbon::parse($rawDate)->format('H:i')
                        : \Illuminate\Support\Carbon::parse($rawDate)->translatedFormat('d M Y'))
                    : '-';

                return [
                    'santri_label' => "{$nama} ({$kelas})",
                    'ayat_label' => $ayatLabel,
                    'predikat' => $item->predikat ?? 'Lancar',
                    'waktu_label' => $waktuLabel,
                ];
            });
        }

        return view('guru.setoran', compact('santriOptions', 'riwayatSetoran'));
    }


public function storeSetoran(Request $request)
    {
        $validated = $request->validate([
            'santri_profile_id' => ['required', 'integer', 'exists:santri_profiles,id'],
            'surah' => ['required', 'string', 'max:150'],
            'rentang_ayat' => ['nullable', 'string', 'max:100'],
            'predikat' => ['required', 'string', 'max:50'],
        ], [
            'santri_profile_id.required' => 'Nama santri wajib dipilih.',
            'santri_profile_id.exists' => 'Data santri tidak ditemukan.',
            'surah.required' => 'Surah wajib diisi.',
            'predikat.required' => 'Predikat wajib dipilih.',
        ]);

        $santri = SantriProfile::findOrFail($validated['santri_profile_id']);
        $guruProfileId = $request->session()->get('guru_profile_id')
            ?? ($request->attributes->get('guru_profile')?->id)
            ?? $santri->guru_profile_id;

        $ayatAwal = 1;
        $ayatAkhir = 1;
        if (!empty($validated['rentang_ayat'])) {
            $normalized = str_replace(['â€“', 'â€”', 's.d.', 'sd', 'sampai'], '-', $validated['rentang_ayat']);
            if (preg_match('/(\d+)\s*-\s*(\d+)/', $normalized, $m)) {
                $ayatAwal = (int) $m[1];
                $ayatAkhir = (int) $m[2];
            } elseif (preg_match('/(\d+)/', $normalized, $m)) {
                $ayatAwal = (int) $m[1];
                $ayatAkhir = (int) $m[1];
            }
        }

        if ($ayatAkhir < $ayatAwal) {
            [$ayatAwal, $ayatAkhir] = [$ayatAkhir, $ayatAwal];
        }

        $jumlahAyat = max(1, $ayatAkhir - $ayatAwal + 1);

        $payload = [
            'santri_profile_id' => $santri->id,
            'guru_profile_id' => $guruProfileId,
            'ayat_awal' => $ayatAwal,
            'ayat_akhir' => $ayatAkhir,
            'predikat' => ($validated['predikat'] === 'Perlu Ulang') ? 'Ulang' : $validated['predikat'],
        ];

        if (Schema::hasColumn('setoran_hafalans', 'jumlah_ayat')) {
            $payload['jumlah_ayat'] = $jumlahAyat;
        }
        if (Schema::hasColumn('setoran_hafalans', 'surah_nama')) {
            $payload['surah_nama'] = $validated['surah'];
        }
        if (Schema::hasColumn('setoran_hafalans', 'surah')) {
            $payload['surah'] = $validated['surah'];
        }
        if (Schema::hasColumn('setoran_hafalans', 'tanggal_setoran')) {
            $payload['tanggal_setoran'] = now();
        }
        if (Schema::hasColumn('setoran_hafalans', 'waktu_setor')) {
            $payload['waktu_setor'] = now();
        }

        SetoranHafalan::create($payload);

        return redirect()
            ->route('guru.setoran')
            ->with('success', 'Setoran hafalan santri berhasil disimpan.');
    }
public function murajaah(Request $request)
    {
        $targetMurajaahPekan = 4;
        if (class_exists(\App\Models\Pengaturan::class) && Schema::hasTable('pengaturans')) {
            $targetMurajaahPekan = (int) (\App\Models\Pengaturan::first()?->target_murajaah_pekan ?? 4);
        }

        $santriList = collect();
        if (class_exists(\App\Models\SantriProfile::class) && Schema::hasTable('santri_profiles')) {
            $instance = new \App\Models\SantriProfile();
            $relations = [];
            foreach (['user', 'kelasTahfizh', 'kelas'] as $rel) {
                if (method_exists($instance, $rel)) {
                    $relations[] = $rel;
                }
            }

            $q = \App\Models\SantriProfile::query();
            if (!empty($relations)) {
                $q->with($relations);
            }

            $santriList = $q->latest('id')->get();
        }

        $santriOptions = $santriList->map(function ($s) {
            $nama = data_get($s, 'user.name')
                ?? (Schema::hasColumn('santri_profiles', 'nama') ? $s->nama : null)
                ?? ($s->nis ?? 'Santri #' . $s->id);

            $kelas = data_get($s, 'kelasTahfizh.nama')
                ?? data_get($s, 'kelasTahfizh.nama_kelas')
                ?? data_get($s, 'kelas.nama')
                ?? data_get($s, 'kelas.nama_kelas')
                ?? 'Halaqah Tahfizh';

            return [
                'id' => $s->id,
                'nama' => $nama,
                'kelas' => $kelas,
                'label' => "{$nama} ({$kelas})",
            ];
        });

        $weekStart = now()->startOfWeek();
        $weekEnd = now()->endOfWeek();

        $murajaahPekanRows = collect();
        if (class_exists(\App\Models\Murajaah::class) && Schema::hasTable('murajaahs')) {
            $murajaahPekanRows = \App\Models\Murajaah::whereBetween('waktu_murajaah', [$weekStart, $weekEnd])
                ->orderByDesc('waktu_murajaah')
                ->orderByDesc('id')
                ->get();
        }

        $rekapSantri = $santriList->map(function ($s) use ($murajaahPekanRows, $targetMurajaahPekan) {
            $nama = data_get($s, 'user.name')
                ?? (Schema::hasColumn('santri_profiles', 'nama') ? $s->nama : null)
                ?? ($s->nis ?? 'Santri #' . $s->id);

            $milikSantri = $murajaahPekanRows->where('santri_profile_id', $s->id);
            $jumlahPekanIni = $milikSantri->count();
            $sesiTerakhir = $milikSantri->first();

            $materiLabel = $sesiTerakhir?->materi
                ?? ($s->capaian_label ? "Murajaah {$s->capaian_label}" : 'Belum ada sesi murajaah pekan ini');

            $statusLabel = $jumlahPekanIni >= $targetMurajaahPekan
                ? 'Tercapai'
                : ($jumlahPekanIni > 0 ? 'Lancar' : 'Perlu Tambahan');

            return [
                'nama_upper' => strtoupper($nama),
                'materi' => $materiLabel,
                'jumlah_pekan_ini' => $jumlahPekanIni,
                'status_label' => $statusLabel,
                'metode' => $sesiTerakhir?->metode ?? null,
                'waktu' => $sesiTerakhir?->waktu_murajaah
                    ? \Illuminate\Support\Carbon::parse($sesiTerakhir->waktu_murajaah)->translatedFormat('d M Y, H:i')
                    : null,
            ];
        });

        return view('guru.murajaah', compact(
            'targetMurajaahPekan',
            'santriOptions',
            'rekapSantri'
        ));
    }



    public function storeMurajaah(Request $request)
    {
        $validated = $request->validate([
            'santri_profile_id' => ['required', 'integer', 'exists:santri_profiles,id'],
            'juz' => ['required', 'string', 'max:50'],
            'surah' => ['nullable', 'string', 'max:120'],
            'surah_list' => ['nullable', 'array'],
            'surah_list.*' => ['string', 'max:120'],
            'total_ayat_terpilih' => ['nullable', 'integer', 'min:0'],
            'mode_ayat' => ['nullable', 'in:penuh,rentang'],
            'rentang_ayat' => ['nullable', 'string', 'max:150'],
            'metode' => ['required', 'string', 'max:100'],
            'cakupan' => ['nullable', 'string', 'max:150'],
            'waktu_murajaah' => ['nullable', 'date'],
        ], [
            'santri_profile_id.required' => 'Nama santri wajib dipilih.',
            'santri_profile_id.exists' => 'Data santri tidak ditemukan.',
            'juz.required' => 'Juz wajib dipilih.',
            'metode.required' => 'Metode murajaah wajib dipilih.',
        ]);

        $selectedSurahs = collect($validated['surah_list'] ?? [])
            ->map(fn ($s) => trim((string) $s))
            ->filter()
            ->values();

        if ($selectedSurahs->isEmpty() && !empty($validated['surah'])) {
            $selectedSurahs = collect([trim((string) $validated['surah'])]);
        }

        if ($selectedSurahs->isEmpty()) {
            return back()
                ->withInput()
                ->withErrors(['surah' => 'Pilih minimal satu surah untuk dicatat.']);
        }

        $modeAyat = $validated['mode_ayat'] ?? 'penuh';
        $rentangClean = trim((string) ($validated['rentang_ayat'] ?? ''));
        $totalAyat = (int) ($validated['total_ayat_terpilih'] ?? 0);

        $surahText = $selectedSurahs->implode(', ');

        if ($modeAyat === 'rentang' && $rentangClean !== '') {
            $ayatPart = "Ayat {$rentangClean}";
        } elseif ($selectedSurahs->count() > 1) {
            $ayatPart = $totalAyat > 0
                ? "{$selectedSurahs->count()} surah â€¢ {$totalAyat} ayat"
                : "{$selectedSurahs->count()} surah penuh";
        } else {
            $ayatPart = $totalAyat > 0
                ? "Ayat 1-{$totalAyat} (1 surah penuh)"
                : '1 surah penuh';
        }

        $materiGabungan = "{$validated['juz']} â€¢ {$surahText} ({$ayatPart})";

        $santri = \App\Models\SantriProfile::findOrFail($validated['santri_profile_id']);
        $guruProfileId = $request->session()->get('guru_profile_id')
            ?? ($request->attributes->get('guru_profile')?->id)
            ?? $santri->guru_profile_id;

        $payload = [
            'santri_profile_id' => $santri->id,
            'materi' => $materiGabungan,
            'metode' => $validated['metode'],
        ];

        if (\Illuminate\Support\Facades\Schema::hasColumn('murajaahs', 'guru_profile_id')) {
            $payload['guru_profile_id'] = $guruProfileId;
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('murajaahs', 'cakupan')) {
            $payload['cakupan'] = $validated['cakupan'] ?? 'Sesuai target harian';
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('murajaahs', 'waktu_murajaah')) {
            $payload['waktu_murajaah'] = !empty($validated['waktu_murajaah'])
                ? $validated['waktu_murajaah']
                : now();
        }

        \App\Models\Murajaah::create($payload);

        return redirect()
            ->route('guru.murajaah')
            ->with('success', 'Sesi murajaah santri berhasil disimpan.');
    }

    
    public function dashboard(Request $request)
    {

        $hariMap = [
            'Sunday' => 'Ahad',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        ];
        $hariIniGuru = $hariMap[now()->format('l')] ?? now()->format('l');
        $userId = auth()->id();
        $guruProfile = \App\Models\GuruProfile::where('user_id', $userId)->first();
        $kelasIdsGuru = \App\Models\KelasTahfizh::where('guru_profile_id', $guruProfile?->id)->pluck('id');

        $allJadwals = \App\Models\Jadwal::with(['kelasTahfizh', 'guruProfile.user'])
            ->orderBy('id')
            ->get();

        $jadwalGuru = $allJadwals->filter(function ($j) use ($guruProfile, $kelasIdsGuru) {
            if ($guruProfile && (int) $j->guru_profile_id === (int) $guruProfile->id) {
                return true;
            }
            if ($j->kelas_tahfizh_id && $kelasIdsGuru->contains((int) $j->kelas_tahfizh_id)) {
                return true;
            }
            return false;
        });

        // Jika tidak ada jadwal yang diikat spesifik ke guru/kelas ini, tampilkan semua jadwal agar tetap terlihat saat uji coba
        $sumberJadwal = $jadwalGuru->isNotEmpty() ? $jadwalGuru : $allJadwals;

        $agendaHariIni = $sumberJadwal->filter(function ($j) use ($hariIniGuru) {
            return strcasecmp(trim((string) $j->hari), $hariIniGuru) === 0;
        })->values();

        $agendaGuru = [
            'hari_ini' => $hariIniGuru,
            'items' => ($agendaHariIni->isNotEmpty() ? $agendaHariIni : $sumberJadwal)->map(function ($j) {
                return [
                    'hari' => $j->hari,
                    'jam' => $j->jam,
                    'kegiatan' => $j->kegiatan,
                    'kelas' => $j->kelasTahfizh?->nama ?? 'Semua Kelas',
                    'jenis' => $j->jenis,
                    'kanal' => $j->kanal ?? '-',
                ];
            })->values()->all(),
            'is_fallback_hari' => $agendaHariIni->isEmpty() && $sumberJadwal->isNotEmpty(),
        ];

        return $this->index($request);
    }

    public function target(Request $request)
    {
        $santriList = collect();
        if (class_exists(\App\Models\SantriProfile::class) && \Illuminate\Support\Facades\Schema::hasTable('santri_profiles')) {
            $instance = new \App\Models\SantriProfile();
            $relations = [];
            foreach (['user', 'kelasTahfizh', 'kelas'] as $rel) {
                if (method_exists($instance, $rel)) {
                    $relations[] = $rel;
                }
            }

            $q = \App\Models\SantriProfile::query();
            if (!empty($relations)) {
                $q->with($relations);
            }

            $santriList = $q->orderBy('id')->get();
        }

        $targetStorePath = storage_path('app/target_hafalan_bulanan.json');
        $savedTargets = [];
        if (file_exists($targetStorePath)) {
            $decoded = json_decode((string) file_get_contents($targetStorePath), true);
            if (is_array($decoded)) {
                $savedTargets = $decoded;
            }
        }

        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();

        $setoranBulanIni = collect();
        if (class_exists(\App\Models\SetoranHafalan::class) && \Illuminate\Support\Facades\Schema::hasTable('setoran_hafalans')) {
            $dateCol = \Illuminate\Support\Facades\Schema::hasColumn('setoran_hafalans', 'tanggal_setoran')
                ? 'tanggal_setoran'
                : (\Illuminate\Support\Facades\Schema::hasColumn('setoran_hafalans', 'waktu_setor') ? 'waktu_setor' : 'created_at');

            $setoranBulanIni = \App\Models\SetoranHafalan::whereBetween($dateCol, [$monthStart, $monthEnd])->get();
        }

        $murajaahBulanIni = collect();
        if (class_exists(\App\Models\Murajaah::class) && \Illuminate\Support\Facades\Schema::hasTable('murajaahs')) {
            $mDateCol = \Illuminate\Support\Facades\Schema::hasColumn('murajaahs', 'waktu_murajaah') ? 'waktu_murajaah' : 'created_at';
            $murajaahBulanIni = \App\Models\Murajaah::whereBetween($mDateCol, [$monthStart, $monthEnd])->get();
        }

        $santriOptions = $santriList->map(function ($s) {
            $nama = data_get($s, 'user.name')
                ?? (\Illuminate\Support\Facades\Schema::hasColumn('santri_profiles', 'nama') ? $s->nama : null)
                ?? ($s->nis ?? 'Santri #' . $s->id);

            $kelas = data_get($s, 'kelasTahfizh.nama')
                ?? data_get($s, 'kelasTahfizh.nama_kelas')
                ?? data_get($s, 'kelas.nama')
                ?? data_get($s, 'kelas.nama_kelas')
                ?? 'Halaqah Tahfizh';

            return [
                'id' => $s->id,
                'nama' => $nama,
                'kelas' => $kelas,
                'label' => "{$nama} ({$kelas})",
            ];
        });

        $targetItems = $santriList->map(function ($s) use ($savedTargets, $setoranBulanIni, $murajaahBulanIni) {
            $nama = data_get($s, 'user.name')
                ?? (\Illuminate\Support\Facades\Schema::hasColumn('santri_profiles', 'nama') ? $s->nama : null)
                ?? ($s->nis ?? 'Santri #' . $s->id);

            $kelas = data_get($s, 'kelasTahfizh.nama')
                ?? data_get($s, 'kelasTahfizh.nama_kelas')
                ?? data_get($s, 'kelas.nama')
                ?? data_get($s, 'kelas.nama_kelas')
                ?? 'Halaqah Tahfizh';

            $custom = $savedTargets[(string) $s->id] ?? [];

            $targetHafalanJuz = $custom['target_hafalan_juz'] ?? '2 Juz';
            $fokusHafalanBaru = $custom['fokus_hafalan_baru'] ?? ($s->capaian_label ?? 'Juz 29â€“30');
            $targetMurajaahJuz = $custom['target_murajaah_juz'] ?? '5 Juz';
            $daftarJuzMurajaah = $custom['daftar_juz_murajaah'] ?? 'Juz 30, Juz 29, Juz 28, Juz 27, Juz 26';
            $frekuensiUlang = (int) ($custom['frekuensi_ulang_murajaah'] ?? 3);
            $catatanTarget = $custom['catatan'] ?? 'Evaluasi capaian hafalan baru & murajaah bulanan';

            $milikSetoran = $setoranBulanIni->where('santri_profile_id', $s->id);
            $jumlahSetoranBulan = $milikSetoran->count();
            $realisasiAyat = $milikSetoran->sum(function ($row) {
                if (isset($row->jumlah_ayat) && (int) $row->jumlah_ayat > 0) {
                    return (int) $row->jumlah_ayat;
                }
                if (isset($row->ayat_awal, $row->ayat_akhir) && (int) $row->ayat_akhir >= (int) $row->ayat_awal) {
                    return ((int) $row->ayat_akhir - (int) $row->ayat_awal) + 1;
                }
                return 0;
            });

            $sesiMurajaahBulan = $murajaahBulanIni->where('santri_profile_id', $s->id);
            $jumlahMurajaahBulan = $sesiMurajaahBulan->count();

            $angkaTargetHafalan = max(1, (int) preg_replace('/[^0-9]/', '', (string) $targetHafalanJuz));
            $angkaTargetMurajaahJuz = max(1, (int) preg_replace('/[^0-9]/', '', (string) $targetMurajaahJuz));
            $totalTargetUlanganSesi = max(1, $angkaTargetMurajaahJuz * max(1, $frekuensiUlang));

            $persenMurajaah = min(100, (int) round(($jumlahMurajaahBulan / $totalTargetUlanganSesi) * 100));
            $estimasiJuzSetoran = min($angkaTargetHafalan, (int) round($realisasiAyat / 20));
            $persenHafalan = min(100, (int) round(($estimasiJuzSetoran / $angkaTargetHafalan) * 100));

            return [
                'santri_id' => $s->id,
                'nama' => $nama,
                'kelas' => $kelas,
                'target_hafalan_juz' => $targetHafalanJuz,
                'fokus_hafalan_baru' => $fokusHafalanBaru,
                'target_murajaah_juz' => $targetMurajaahJuz,
                'daftar_juz_murajaah' => $daftarJuzMurajaah,
                'frekuensi_ulang_murajaah' => $frekuensiUlang,
                'total_target_ulangan_sesi' => $totalTargetUlanganSesi,
                'realisasi_ayat' => $realisasiAyat,
                'jumlah_setoran_bulan' => $jumlahSetoranBulan,
                'jumlah_murajaah_bulan' => $jumlahMurajaahBulan,
                'persen_hafalan' => $persenHafalan,
                'persen_murajaah' => $persenMurajaah,
                'catatan' => $catatanTarget,
                'diperbarui_pada' => $custom['updated_at'] ?? null,
            ];
        });

        $bulanAktif = now()->translatedFormat('F Y');

        return view('guru.target', compact(
            'santriOptions',
            'targetItems',
            'savedTargets',
            'bulanAktif'
        ));
    }

    public function storeTarget(Request $request)
    {
        $validated = $request->validate([
            'santri_profile_id' => ['required', 'integer', 'exists:santri_profiles,id'],
            'target_hafalan_juz' => ['required', 'string', 'max:50'],
            'fokus_hafalan_baru' => ['nullable', 'string', 'max:150'],
            'target_murajaah_juz' => ['required', 'string', 'max:50'],
            'daftar_juz_murajaah' => ['required', 'string', 'max:250'],
            'frekuensi_ulang_murajaah' => ['required', 'integer', 'min:1', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:250'],
        ], [
            'santri_profile_id.required' => 'Nama santri wajib dipilih.',
            'santri_profile_id.exists' => 'Data santri tidak ditemukan.',
            'target_hafalan_juz.required' => 'Target hafalan baru per bulan wajib diisi.',
            'target_murajaah_juz.required' => 'Target murajaah per bulan wajib diisi.',
            'daftar_juz_murajaah.required' => 'Daftar juz murajaah wajib diisi.',
            'frekuensi_ulang_murajaah.required' => 'Jumlah pengulangan murajaah wajib diisi.',
        ]);

        $targetStorePath = storage_path('app/target_hafalan_bulanan.json');
        if (!is_dir(dirname($targetStorePath))) {
            mkdir(dirname($targetStorePath), 0775, true);
        }

        $data = [];
        if (file_exists($targetStorePath)) {
            $decoded = json_decode((string) file_get_contents($targetStorePath), true);
            if (is_array($decoded)) {
                $data = $decoded;
            }
        }

        $hafalanJuzClean = trim($validated['target_hafalan_juz']);
        if (is_numeric($hafalanJuzClean)) {
            $hafalanJuzClean = $hafalanJuzClean . ' Juz';
        }

        $murajaahJuzClean = trim($validated['target_murajaah_juz']);
        if (is_numeric($murajaahJuzClean)) {
            $murajaahJuzClean = $murajaahJuzClean . ' Juz';
        }

        $santriKey = (string) $validated['santri_profile_id'];
        $data[$santriKey] = [
            'target_hafalan_juz' => $hafalanJuzClean,
            'fokus_hafalan_baru' => trim((string) ($validated['fokus_hafalan_baru'] ?? '')) ?: 'Sesuai rencana setoran bulan ini',
            'target_murajaah_juz' => $murajaahJuzClean,
            'daftar_juz_murajaah' => trim($validated['daftar_juz_murajaah']),
            'frekuensi_ulang_murajaah' => (int) $validated['frekuensi_ulang_murajaah'],
            'catatan' => trim((string) ($validated['catatan'] ?? '')) ?: 'Evaluasi capaian hafalan baru & murajaah bulanan',
            'updated_at' => now()->translatedFormat('d M Y, H:i'),
        ];

        file_put_contents($targetStorePath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return redirect()
            ->route('guru.target')
            ->with('success', 'Target hafalan baru & murajaah bulanan santri berhasil disimpan.');
    }


}
