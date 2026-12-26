<?php

namespace App\Http\Controllers;

use App\Models\GuruProfile;
use App\Models\Jadwal;
use App\Models\KelasTahfizh;
use App\Models\Murajaah;
use App\Models\Pengaturan;
use App\Models\SantriProfile;
use App\Models\SetoranHafalan;
use App\Models\Surah;
use App\Models\TargetHafalan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalSantri = SantriProfile::count();
        $santriBaruBulanIni = SantriProfile::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $totalGuru = GuruProfile::count();
        $totalKelasAktif = KelasTahfizh::where('status', 'Aktif')->count();

        $setoranHariIni = SetoranHafalan::whereDate('waktu_setor', today())->count();
        $setoranTuntasHariIni = SetoranHafalan::whereDate('waktu_setor', today())
            ->whereIn('predikat', ['Mutqin', 'Lancar'])
            ->count();
        $setoranUlangHariIni = max(0, $setoranHariIni - $setoranTuntasHariIni);

        $targetMurajaahPekan = (int) (Pengaturan::first()?->target_murajaah_pekan ?? 4);
        $murajaahPekanIni = Murajaah::whereBetween('waktu_murajaah', [
            now()->startOfWeek(),
            now()->endOfWeek(),
        ])->count();

        $persenMurajaahPekan = ($totalSantri > 0 && $targetMurajaahPekan > 0)
            ? min(100, (int) round(($murajaahPekanIni / ($totalSantri * $targetMurajaahPekan)) * 100))
            : 0;

        $aktivitasTerbaru = SetoranHafalan::with(['santriProfile.user', 'santriProfile.kelasTahfizh'])
            ->latest('waktu_setor')
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'santri' => $item->santriProfile?->user?->name ?? 'Santri',
                    'kelas' => $item->santriProfile?->kelasTahfizh?->nama ?? '-',
                    'surah_ayat' => "{$item->surah_nama} : {$item->ayat_awal}-{$item->ayat_akhir}",
                    'jenis' => 'Setoran Baru',
                    'status' => $item->predikat,
                ];
            });

        return view('admin.dashboard', compact(
            'totalSantri',
            'santriBaruBulanIni',
            'totalGuru',
            'totalKelasAktif',
            'setoranHariIni',
            'setoranTuntasHariIni',
            'setoranUlangHariIni',
            'persenMurajaahPekan',
            'aktivitasTerbaru'
        ));
    }

    public function guru(Request $request)
    {
        $query = GuruProfile::with(['user', 'kelasTahfizh'])
            ->withCount('santriProfiles');

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('gelar', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $gurus = $query->latest()->get()->map(function ($guru) {
            $kelasNama = $guru->kelasTahfizh->pluck('nama')->implode(', ');

            return [
                'id' => $guru->id,
                'nama' => $guru->user?->name ?? 'Guru',
                'gelar' => $guru->gelar ?? '-',
                'email' => $guru->user?->email ?? '-',
                'hp' => $guru->no_hp ?? '-',
                'kelas' => $kelasNama !== '' ? $kelasNama : 'Belum ada kelas',
                'jumlah_santri' => $guru->santri_profiles_count,
                'status' => $guru->status,
            ];
        });

        $statsGuru = [
            'total' => GuruProfile::count(),
            'aktif' => GuruProfile::where('status', 'Aktif')->count(),
            'nonaktif' => GuruProfile::whereIn('status', ['Cuti', 'Nonaktif'])->count(),
        ];

        return view('admin.guru.index', compact('gurus', 'statsGuru'));
    }

    public function storeGuru(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'gelar' => ['nullable', 'string', 'max:120'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'no_hp' => ['nullable', 'string', 'max:25'],
            'status' => ['nullable', 'in:Aktif,Cuti,Nonaktif'],
        ], [
            'name.required' => 'Nama lengkap guru wajib diisi.',
            'email.required' => 'Email guru wajib diisi.',
            'email.email' => 'Format email guru tidak valid.',
            'email.unique' => 'Email guru sudah terdaftar di sistem.',
            'jenis_kelamin.required' => 'Jenis kelamin (L/P) wajib dipilih.',
        ]);

        DB::transaction(function () use ($validated) {
            $user = \App\Models\User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make('password123'),
                'role' => 'guru',
            ]);

            GuruProfile::create([
                'user_id' => $user->id,
                'gelar' => $validated['gelar'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'no_hp' => $validated['no_hp'] ?? null,
                'status' => $validated['status'] ?? 'Aktif',
            ]);
        });

        return redirect()
            ->route('admin.guru')
            ->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function updateGuru(Request $request, GuruProfile $guru)
    {
        $guru->load('user');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $guru->user_id],
            'gelar' => ['nullable', 'string', 'max:120'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'no_hp' => ['nullable', 'string', 'max:25'],
            'status' => ['required', 'in:Aktif,Cuti,Nonaktif'],
        ], [
            'name.required' => 'Nama lengkap guru wajib diisi.',
            'email.required' => 'Email guru wajib diisi.',
            'email.email' => 'Format email guru tidak valid.',
            'email.unique' => 'Email sudah dipakai akun lain.',
            'jenis_kelamin.required' => 'Jenis kelamin (L/P) wajib dipilih.',
            'status.required' => 'Status guru wajib dipilih.',
        ]);

        DB::transaction(function () use ($validated, $guru) {
            if ($guru->user) {
                $guru->user->update([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                ]);
            }

            $guru->update([
                'gelar' => $validated['gelar'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'no_hp' => $validated['no_hp'] ?? null,
                'status' => $validated['status'],
            ]);
        });

        return redirect()
            ->route('admin.guru')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroyGuru(GuruProfile $guru)
    {
        DB::transaction(function () use ($guru) {
            $user = $guru->user;
            $guru->delete();
            if ($user && $user->role === 'guru') {
                $user->delete();
            }
        });

        return redirect()
            ->route('admin.guru')
            ->with('success', 'Data guru berhasil dihapus.');
    }

    public function destroySantri(SantriProfile $santri)
    {
        DB::transaction(function () use ($santri) {
            $user = $santri->user;
            $santri->delete();
            if ($user && $user->role === 'santri') {
                $user->delete();
            }
        });

        return redirect()
            ->route('admin.santri')
            ->with('success', 'Data santri berhasil dihapus.');
    }
    private function generateNextSantriNis(): string
    {
        $prefix = 'SNT-' . now()->format('Y') . '-';
        $existingNis = SantriProfile::pluck('nis')->all();
        $usedNumbers = [];

        foreach ($existingNis as $nis) {
            if (preg_match('/(\d+)\s*$/', (string) $nis, $matches)) {
                $num = (int) $matches[1];
                if ($num > 0) {
                    $usedNumbers[$num] = true;
                }
            }
        }

        $nextNumber = 1;
        while (isset($usedNumbers[$nextNumber])) {
            $nextNumber++;
        }

        return $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }

    public function santri(Request $request)
    {
        $query = SantriProfile::with(['user', 'kelasTahfizh.guruProfile.user']);

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('nis', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('kelasTahfizh', function ($kq) use ($search) {
                        $kq->where('nama', 'like', "%{$search}%")
                            ->orWhereHas('guruProfile.user', fn ($gq) => $gq->where('name', 'like', "%{$search}%"));
                    });
            });
        }

        if ($request->filled('kelas_id')) {
            $query->where('kelas_tahfizh_id', $request->integer('kelas_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $santris = $query->latest()->get()->map(function ($santri) {
            $kelas = $santri->kelasTahfizh;
            $guruDariKelas = $kelas?->guruProfile?->user?->name ?? '-';

            return [
                'id' => $santri->id,
                'nama' => $santri->user?->name ?? 'Santri',
                'email' => $santri->user?->email ?? '',
                'nis' => $santri->nis,
                'gender' => $santri->gender ?? 'L',
                'no_hp' => $santri->no_hp ?? '',
                'kelas_id' => $santri->kelas_tahfizh_id,
                'kelas_tahfizh' => $kelas?->nama ?? 'Belum masuk kelas',
                'guru_pembimbing' => $kelas ? $guruDariKelas : '-',
                'capaian_label' => $santri->capaian_label,
                'persen' => (int) $santri->capaian_persen,
                'status' => $santri->status,
            ];
        });

        $totalSantri = SantriProfile::count();
        $aktifSantri = SantriProfile::where('status', 'Aktif')->count();
        $baruSantri = SantriProfile::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $rataRataCapaian = round((float) SantriProfile::avg('capaian_persen'), 1);

        $kelasOptions = KelasTahfizh::with('guruProfile.user')->orderBy('nama')->get();
        $nextNis = $this->generateNextSantriNis();

        return view('admin.santri.index', compact(
            'santris',
            'totalSantri',
            'aktifSantri',
            'baruSantri',
            'rataRataCapaian',
            'kelasOptions',
            'nextNis'
        ));
    }
    public function storeSantri(Request $request)
    {
        $request->merge([
            'nis' => $request->filled('nis') ? $request->input('nis') : $this->generateNextSantriNis(),
        ]);

        $validated = $request->validate([
            'nis' => ['required', 'string', 'max:50', 'unique:santri_profiles,nis'],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'gender' => ['required', 'in:L,P'],
            'no_hp' => ['nullable', 'string', 'max:25'],
        ], [
            'nis.required' => 'NIS santri wajib diisi.',
            'nis.unique' => 'NIS santri sudah digunakan.',
            'name.required' => 'Nama lengkap santri wajib diisi.',
            'email.required' => 'Email santri wajib diisi.',
            'email.email' => 'Format email santri tidak valid.',
            'email.unique' => 'Email santri sudah terdaftar.',
            'gender.required' => 'Gender santri wajib dipilih.',
        ]);

        DB::transaction(function () use ($validated) {
            $user = \App\Models\User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make('password123'),
                'role' => 'santri',
            ]);

            SantriProfile::create([
                'user_id' => $user->id,
                'nis' => $validated['nis'],
                'gender' => $validated['gender'],
                'no_hp' => $validated['no_hp'] ?? null,
                'kelas_tahfizh_id' => null,
                'guru_profile_id' => null,
                'capaian_label' => '0 Juz',
                'capaian_persen' => 0,
                'status' => 'Aktif',
            ]);
        });

        return redirect()
            ->route('admin.santri')
            ->with('success', 'Data santri berhasil ditambahkan.');
    }
    public function updateSantri(Request $request, SantriProfile $santri)
    {
        $santri->load('user');

        $validated = $request->validate([
            'nis' => ['required', 'string', 'max:50', 'unique:santri_profiles,nis,' . $santri->id],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $santri->user_id],
            'gender' => ['required', 'in:L,P'],
            'no_hp' => ['nullable', 'string', 'max:25'],
            'status' => ['required', 'in:Aktif,Cuti,Lulus'],
        ], [
            'nis.required' => 'NIS santri wajib diisi.',
            'nis.unique' => 'NIS santri sudah dipakai santri lain.',
            'name.required' => 'Nama lengkap santri wajib diisi.',
            'email.required' => 'Email santri wajib diisi.',
            'email.email' => 'Format email santri tidak valid.',
            'email.unique' => 'Email sudah dipakai akun lain.',
            'gender.required' => 'Gender santri wajib dipilih.',
            'status.required' => 'Status santri wajib dipilih.',
        ]);

        DB::transaction(function () use ($validated, $santri) {
            if ($santri->user) {
                $santri->user->update([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                ]);
            }

            $santri->update([
                'nis' => $validated['nis'],
                'gender' => $validated['gender'],
                'no_hp' => $validated['no_hp'] ?? null,
                'status' => $validated['status'],
            ]);
        });

        return redirect()
            ->route('admin.santri')
            ->with('success', 'Data santri berhasil diperbarui.');
    }
    public function kelas(Request $request)
    {
        $query = KelasTahfizh::with(['guruProfile.user', 'santriProfiles.user']);

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('program', 'like', "%{$search}%")
                    ->orWhere('jadwal', 'like', "%{$search}%")
                    ->orWhereHas('guruProfile.user', fn ($gq) => $gq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('program')) {
            $query->where('program', $request->string('program'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $kelasList = $query->orderBy('nama')->get()->map(function ($kls) {
            $terisi = $kls->santriProfiles->count();
            $kuota = max(1, (int) $kls->kuota);
            $persen = min(100, (int) round(($terisi / $kuota) * 100));

            return [
                'id' => $kls->id,
                'nama' => $kls->nama,
                'program' => $kls->program ?? 'Juz 30',
                'guru_id' => $kls->guru_profile_id,
                'guru' => $kls->guruProfile?->user?->name ?? 'Belum ditentukan',
                'jadwal' => $kls->jadwal ?? '-',
                'terisi' => $terisi,
                'kuota' => (int) $kls->kuota,
                'persen' => $persen,
                'status' => $kls->status ?? 'Aktif',
                'santri_ids' => $kls->santriProfiles->pluck('id')->all(),
                'santri_names' => $kls->santriProfiles->map(fn ($s) => $s->user?->name ?? $s->nis)->values()->all(),
            ];
        });

        $allKelas = KelasTahfizh::withCount('santriProfiles')->get();
        $totalKelasAktif = $allKelas->where('status', '!=', 'Nonaktif')->count();
        $totalSlot = (int) $allKelas->sum('kuota');
        $totalTerisi = (int) $allKelas->sum('santri_profiles_count');
        $kuotaTerisiPersen = $totalSlot > 0 ? round(($totalTerisi / $totalSlot) * 100) : 0;

        $totalSetoran = SetoranHafalan::count();
        $setoranLancar = SetoranHafalan::whereIn('predikat', ['Mutqin', 'Lancar'])->count();
        $kehadiranPersen = $totalSetoran > 0 ? round(($setoranLancar / $totalSetoran) * 100) : 100;

        $guruOptions = GuruProfile::with('user')->where('status', 'Aktif')->get();
        if ($guruOptions->isEmpty()) {
            $guruOptions = GuruProfile::with('user')->get();
        }

        $santriOptions = SantriProfile::with(['user', 'kelasTahfizh'])->orderBy('nis')->get();

        $programOptions = collect(['Pemula', 'Reguler', 'Intensif']);

        return view('admin.kelas.index', compact(
            'kelasList',
            'totalKelasAktif',
            'totalSlot',
            'totalTerisi',
            'kuotaTerisiPersen',
            'kehadiranPersen',
            'guruOptions',
            'santriOptions',
            'programOptions'
        ));
    }

    public function storeKelas(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'program' => ['required', 'string', 'max:100'],
            'guru_profile_id' => ['nullable', 'exists:guru_profiles,id'],
            'kuota' => ['required', 'integer', 'min:1', 'max:200'],
            'jadwal_ringkas' => ['nullable', 'string', 'max:150'],
            'status' => ['nullable', 'in:Aktif,Penuh,Arsip'],
        ], [
            'nama.required' => 'Nama kelas tahfizh wajib diisi.',
            'program.required' => 'Program hafalan wajib dipilih.',
            'kuota.required' => 'Kuota maksimal kelas wajib diisi.',
            'kuota.min' => 'Kuota kelas minimal 1 santri.',
        ]);

        KelasTahfizh::create([
            'nama' => $validated['nama'],
            'program' => $validated['program'],
            'guru_profile_id' => $validated['guru_profile_id'] ?? null,
            'kuota' => $validated['kuota'],
            'jadwal_ringkas' => $validated['jadwal_ringkas'] ?? null,
            'status' => $validated['status'] ?? 'Aktif',
        ]);

        return redirect()
            ->route('admin.kelas')
            ->with('success', 'Kelas tahfizh baru berhasil dibuat.');
    }

    public function updateKelas(Request $request, KelasTahfizh $kelas)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'program' => ['required', 'string', 'max:100'],
            'guru_profile_id' => ['nullable', 'exists:guru_profiles,id'],
            'kuota' => ['required', 'integer', 'min:1', 'max:200'],
            'jadwal_ringkas' => ['nullable', 'string', 'max:150'],
            'status' => ['nullable', 'in:Aktif,Penuh,Arsip'],
        ]);

        $kelas->update($validated);

        return redirect()
            ->route('admin.kelas')
            ->with('success', 'Kelas tahfizh berhasil diperbarui.');
    }
    public function alquran(Request $request)
    {
        $query = Surah::query();

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('nama_latin', 'like', "%{$search}%")
                    ->orWhere('arti', 'like', "%{$search}%")
                    ->orWhere('nama_arab', 'like', "%{$search}%");

                if (is_numeric($search)) {
                    $q->orWhere('nomor', (int) $search);
                }
            });
        }

        if ($request->filled('juz')) {
            $query->where('juz', $request->string('juz'));
        }

        if ($request->filled('tempat_turun')) {
            $query->where('tempat_turun', $request->string('tempat_turun'));
        }

        $surahs = $query->orderBy('nomor')->get()->map(function ($s) {
            return [
                'nomor' => $s->nomor,
                'nama_latin' => $s->nama_latin,
                'arti' => $s->arti,
                'nama_arab' => $s->nama_arab,
                'juz' => $s->juz,
                'jumlah_ayat' => $s->jumlah_ayat,
                'tempat_turun' => $s->tempat_turun,
            ];
        });

        return view('admin.alquran.index', compact('surahs'));
    }

    public function target()
    {
        $santriList = \App\Models\SantriProfile::with(['user', 'kelasTahfizh'])
            ->orderBy('id')
            ->get();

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
        $periodeAktif = now()->translatedFormat('F Y');
        $tenggatAktif = $monthEnd->format('d M Y');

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

        $targets = $santriList->map(function ($s) use ($savedTargets, $setoranBulanIni, $murajaahBulanIni, $periodeAktif, $tenggatAktif) {
            $custom = $savedTargets[(string) $s->id] ?? [];

            $targetHafalanJuz = $custom['target_hafalan_juz'] ?? '2 Juz';
            $fokusHafalanBaru = $custom['fokus_hafalan_baru'] ?? ($s->capaian_label ?? 'Juz 29–30');
            $targetMurajaahJuz = $custom['target_murajaah_juz'] ?? '5 Juz';
            $daftarJuzMurajaah = $custom['daftar_juz_murajaah'] ?? 'Juz 30, Juz 29';
            $frekuensiUlang = (int) ($custom['frekuensi_ulang_murajaah'] ?? 2);
            $catatan = $custom['catatan'] ?? '';

            $milikSetoran = $setoranBulanIni->where('santri_profile_id', $s->id);
            $realisasiAyat = $milikSetoran->sum(function ($row) {
                if (isset($row->jumlah_ayat) && (int) $row->jumlah_ayat > 0) {
                    return (int) $row->jumlah_ayat;
                }
                if (isset($row->ayat_awal, $row->ayat_akhir) && (int) $row->ayat_akhir >= (int) $row->ayat_awal) {
                    return ((int) $row->ayat_akhir - (int) $row->ayat_awal) + 1;
                }
                return 0;
            });

            $jumlahMurajaahBulan = $murajaahBulanIni->where('santri_profile_id', $s->id)->count();

            $angkaTargetHafalan = max(1, (int) preg_replace('/[^0-9]/', '', (string) $targetHafalanJuz));
            $estimasiJuzSetoran = min($angkaTargetHafalan, (int) round($realisasiAyat / 20));
            $persen = min(100, (int) round(($estimasiJuzSetoran / $angkaTargetHafalan) * 100));

            if ($persen >= 100) {
                $status = 'Tuntas';
            } elseif ($persen >= 75) {
                $status = 'On Track';
            } else {
                $status = 'Perlu Evaluasi';
            }

            return [
                'santri_id' => $s->id,
                'santri' => data_get($s, 'user.name') ?? ($s->nis ?? 'Santri #' . $s->id),
                'kelas' => data_get($s, 'kelasTahfizh.nama') ?? '-',
                'target_hafalan_juz' => $targetHafalanJuz,
                'fokus_hafalan_baru' => $fokusHafalanBaru,
                'target_murajaah_juz' => $targetMurajaahJuz,
                'daftar_juz_murajaah' => $daftarJuzMurajaah,
                'frekuensi_ulang_murajaah' => $frekuensiUlang,
                'catatan' => $catatan,
                'target_materi' => "{$targetHafalanJuz} ({$fokusHafalanBaru})",
                'periode' => $periodeAktif,
                'tenggat' => $tenggatAktif,
                'realisasi' => "{$realisasiAyat} Ayat ({$milikSetoran->count()} setoran)",
                'murajaah_info' => "{$targetMurajaahJuz} • {$daftarJuzMurajaah} ({$frekuensiUlang}x)",
                'jumlah_murajaah' => $jumlahMurajaahBulan,
                'persen' => $persen,
                'status' => $status,
            ];
        });

        return view('admin.target.index', compact('targets'));
    }

    public function storeTarget(Request $request)
    {
        $santriId = $request->input('santri_id');
        if (empty($santriId) && $request->filled('santri_nama')) {
            $namaBersih = trim((string) preg_replace('/\s*\(.*\)\s*$/', '', (string) $request->input('santri_nama')));
            $santri = \App\Models\SantriProfile::whereHas('user', function ($q) use ($namaBersih) {
                $q->where('name', $namaBersih);
            })->first();
            if ($santri) {
                $santriId = $santri->id;
            }
        }

        $request->merge(['santri_id' => $santriId]);

        $validated = $request->validate([
            'santri_id' => ['required', 'exists:santri_profiles,id'],
            'target_hafalan_juz' => ['required', 'string', 'max:100'],
            'fokus_hafalan_baru' => ['nullable', 'string', 'max:255'],
            'target_murajaah_juz' => ['required', 'string', 'max:100'],
            'daftar_juz_murajaah' => ['nullable', 'string', 'max:255'],
            'frekuensi_ulang_murajaah' => ['nullable', 'integer', 'min:1'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'santri_id.required' => 'Santri wajib dipilih.',
            'santri_id.exists' => 'Data santri tidak ditemukan.',
            'target_hafalan_juz.required' => 'Target hafalan baru per bulan wajib diisi.',
            'target_murajaah_juz.required' => 'Target murajaah per bulan wajib diisi.',
        ]);

        $targetStorePath = storage_path('app/target_hafalan_bulanan.json');
        if (!is_dir(dirname($targetStorePath))) {
            mkdir(dirname($targetStorePath), 0775, true);
        }

        $savedTargets = [];
        if (file_exists($targetStorePath)) {
            $decoded = json_decode((string) file_get_contents($targetStorePath), true);
            if (is_array($decoded)) {
                $savedTargets = $decoded;
            }
        }

        $santriKey = (string) $validated['santri_id'];
        $existing = $savedTargets[$santriKey] ?? [];

        $savedTargets[$santriKey] = array_merge($existing, [
            'target_hafalan_juz' => trim($validated['target_hafalan_juz']),
            'fokus_hafalan_baru' => trim((string) ($validated['fokus_hafalan_baru'] ?? '')),
            'target_murajaah_juz' => trim($validated['target_murajaah_juz']),
            'daftar_juz_murajaah' => trim((string) ($validated['daftar_juz_murajaah'] ?? '')),
            'frekuensi_ulang_murajaah' => (int) ($validated['frekuensi_ulang_murajaah'] ?? 2),
            'catatan' => trim((string) ($validated['catatan'] ?? '')),
            'updated_at' => now()->format('d M Y, H:i'),
        ]);

        file_put_contents(
            $targetStorePath,
            json_encode($savedTargets, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        return redirect()
            ->route('admin.target')
            ->with('success', 'Target bulanan santri berhasil disimpan.');
    }

    public function setoran(Request $request)
    {
        $hasTanggal = \Illuminate\Support\Facades\Schema::hasColumn('setoran_hafalans', 'tanggal_setoran');
        $hasWaktu = \Illuminate\Support\Facades\Schema::hasColumn('setoran_hafalans', 'waktu_setor');
        $dateCol = $hasTanggal ? 'tanggal_setoran' : ($hasWaktu ? 'waktu_setor' : 'created_at');
        $hasSurahNama = \Illuminate\Support\Facades\Schema::hasColumn('setoran_hafalans', 'surah_nama');
        $hasSurah = \Illuminate\Support\Facades\Schema::hasColumn('setoran_hafalans', 'surah');

        $query = SetoranHafalan::with([
            'santriProfile.user',
            'santriProfile.kelasTahfizh',
            'guruProfile.user',
        ]);

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search, $hasSurahNama, $hasSurah) {
                $q->where('catatan', 'like', "%{$search}%");
                if ($hasSurahNama) {
                    $q->orWhere('surah_nama', 'like', "%{$search}%");
                }
                if ($hasSurah) {
                    $q->orWhere('surah', 'like', "%{$search}%");
                }
                $q->orWhereHas('santriProfile', function ($sq) use ($search) {
                    $sq->where('nis', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('kelasTahfizh', fn ($kq) => $kq->where('nama', 'like', "%{$search}%"));
                })->orWhereHas('guruProfile.user', fn ($gq) => $gq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('predikat')) {
            $query->where('predikat', $request->string('predikat'));
        }

        if ($request->filled('tanggal')) {
            $query->whereDate($dateCol, $request->date('tanggal'));
        }

        $setoranList = $query->orderByDesc($dateCol)->orderByDesc('id')->get()->map(function ($item) use ($dateCol, $hasSurahNama, $hasSurah) {
            $santri = $item->santriProfile;
            $santriNama = $santri?->user?->name ?? 'Santri';
            $santriNis = $santri?->nis ?? '-';
            $kelasNama = $santri?->kelasTahfizh?->nama ?? 'Belum masuk kelas';
            $guruNama = $item->guruProfile?->user?->name
                ?? $santri?->kelasTahfizh?->guruProfile?->user?->name
                ?? '-';

            $surahTitle = ($hasSurahNama ? $item->surah_nama : null)
                ?? ($hasSurah ? $item->surah : null)
                ?? '-';

            $rawDate = $item->{$dateCol} ?? $item->created_at;
            $ayatLabel = $item->ayat_akhir
                ? "Ayat {$item->ayat_awal}–{$item->ayat_akhir}"
                : "Ayat {$item->ayat_awal}";

            $jumlahAyat = max(1, ((int) ($item->ayat_akhir ?? $item->ayat_awal)) - (int) $item->ayat_awal + 1);

            return [
                'id' => $item->id,
                'tanggal' => optional($rawDate)->format('d M Y H:i') ?? (is_string($rawDate) ? $rawDate : '-'),
                'santri_id' => $item->santri_profile_id,
                'santri_nama' => $santriNama,
                'santri_nis' => $santriNis,
                'kelas_nama' => $kelasNama,
                'surah' => $surahTitle,
                'ayat_awal' => $item->ayat_awal,
                'ayat_akhir' => $item->ayat_akhir,
                'ayat_label' => $ayatLabel,
                'jumlah_ayat' => $jumlahAyat,
                'guru_nama' => $guruNama,
                'predikat' => $item->predikat ?? 'Lancar',
                'catatan' => $item->catatan ?? '-',
            ];
        });

        $today = now()->toDateString();
        $weekStart = now()->startOfWeek()->toDateString();

        $allSetoran = SetoranHafalan::all();
        $setoranHariIni = SetoranHafalan::whereDate($dateCol, $today)->count();
        $mutqinLancarCount = $allSetoran->whereIn('predikat', ['Mutqin', 'Lancar'])->count();
        $totalSemuaSetoran = max(1, $allSetoran->count());
        $persenLolos = round(($mutqinLancarCount / $totalSemuaSetoran) * 100, 1);
        $perluDiulangCount = $allSetoran->where('predikat', 'Ulang')->count();

        $totalAyatPekanIni = SetoranHafalan::whereDate($dateCol, '>=', $weekStart)
            ->get()
            ->sum(fn ($s) => max(1, ((int) ($s->ayat_akhir ?? $s->ayat_awal)) - (int) $s->ayat_awal + 1));

        $santriOptions = SantriProfile::with(['user', 'kelasTahfizh.guruProfile.user'])
            ->orderBy('nis')
            ->get();

        $guruOptions = GuruProfile::with('user')->get();

        return view('admin.setoran.index', compact(
            'setoranList',
            'setoranHariIni',
            'mutqinLancarCount',
            'persenLolos',
            'perluDiulangCount',
            'totalAyatPekanIni',
            'santriOptions',
            'guruOptions'
        ));
    }

    public function storeSetoran(Request $request)
    {
        $validated = $request->validate([
            'santri_profile_id' => ['required', 'exists:santri_profiles,id'],
            'guru_profile_id' => ['nullable', 'exists:guru_profiles,id'],
            'surah' => ['required', 'string', 'max:120'],
            'ayat_awal' => ['required', 'integer', 'min:1'],
            'ayat_akhir' => ['nullable', 'integer', 'min:1', 'gte:ayat_awal'],
            'predikat' => ['required', 'in:Mutqin,Lancar,Ulang'],
            'tanggal_setoran' => ['nullable', 'date'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'santri_profile_id.required' => 'Data santri wajib dipilih.',
            'surah.required' => 'Nama surah wajib diisi.',
            'ayat_awal.required' => 'Ayat awal wajib diisi.',
            'ayat_akhir.gte' => 'Ayat akhir tidak boleh lebih kecil dari ayat awal.',
            'predikat.required' => 'Predikat wajib dipilih.',
        ]);

        $santri = SantriProfile::with('kelasTahfizh')->findOrFail($validated['santri_profile_id']);
        $guruId = $validated['guru_profile_id']
            ?? $santri->guru_profile_id
            ?? $santri->kelasTahfizh?->guru_profile_id;

        $ayatAwal = (int) $validated['ayat_awal'];
        $ayatAkhir = isset($validated['ayat_akhir']) ? (int) $validated['ayat_akhir'] : $ayatAwal;
        $jumlahAyat = max(1, $ayatAkhir - $ayatAwal + 1);

        $payload = [
            'santri_profile_id' => $santri->id,
            'guru_profile_id' => $guruId,
            'ayat_awal' => $ayatAwal,
            'ayat_akhir' => $ayatAkhir,
            'predikat' => $validated['predikat'],
            'catatan' => $validated['catatan'] ?? null,
        ];

        if (\Illuminate\Support\Facades\Schema::hasColumn('setoran_hafalans', 'jumlah_ayat')) {
            $payload['jumlah_ayat'] = $jumlahAyat;
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('setoran_hafalans', 'surah_nama')) {
            $payload['surah_nama'] = $validated['surah'];
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('setoran_hafalans', 'surah')) {
            $payload['surah'] = $validated['surah'];
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('setoran_hafalans', 'tanggal_setoran')) {
            $payload['tanggal_setoran'] = $validated['tanggal_setoran'] ?? now();
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('setoran_hafalans', 'waktu_setor')) {
            $payload['waktu_setor'] = $validated['tanggal_setoran'] ?? now();
        }

        SetoranHafalan::create($payload);

        return redirect()
            ->route('admin.setoran')
            ->with('success', 'Setoran hafalan santri berhasil dicatat.');
    }

    public function destroySetoran(SetoranHafalan $setoran)
    {
        $setoran->delete();

        return redirect()
            ->route('admin.setoran')
            ->with('success', 'Data setoran hafalan berhasil dihapus.');
    }



    private function resolveJadwalRelations(?string $kelasNama, ?string $guruNama): array
    {
        $kelasId = null;
        if (!empty($kelasNama) && strtolower(trim($kelasNama)) !== 'semua kelas') {
            $kelas = \App\Models\KelasTahfizh::where('nama', 'like', '%' . trim($kelasNama) . '%')->first();
            $kelasId = $kelas?->id;
        }

        $guruId = null;
        if (!empty($guruNama) && trim($guruNama) !== '-') {
            $namaBersih = trim((string) preg_replace('/^(ustadz|ustadzah|ust\.?|bu|pak)\s+/i', '', trim($guruNama)));
            $guru = \App\Models\GuruProfile::whereHas('user', function ($q) use ($guruNama, $namaBersih) {
                $q->where('name', 'like', '%' . trim($guruNama) . '%')
                  ->orWhere('name', 'like', '%' . $namaBersih . '%');
            })->first();
            $guruId = $guru?->id;
        }

        return [$kelasId, $guruId];
    }

    public function jadwal()
    {
        $rawJadwals = \App\Models\Jadwal::with(['kelasTahfizh', 'guruProfile.user'])
            ->orderBy('id')
            ->get();

        $jadwals = $rawJadwals->map(function ($j) {
            return [
                'id' => $j->id,
                'hari' => $j->hari,
                'jam' => $j->jam,
                'kegiatan' => $j->kegiatan,
                'kelas' => $j->kelasTahfizh?->nama ?? 'Semua Kelas',
                'jenis' => $j->jenis,
                'pengampu' => $j->guruProfile?->user?->name ?? '-',
                'kanal' => $j->kanal ?? '-',
            ];
        });

        $hariMap = [
            'Sunday' => 'Ahad',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        ];
        $hariIni = $hariMap[now()->format('l')] ?? now()->format('l');

        $jadwalHariIniRows = $rawJadwals->filter(function ($j) use ($hariIni) {
            return strcasecmp(trim((string) $j->hari), $hariIni) === 0;
        });

        $halaqahHariIni = $jadwalHariIniRows->filter(function ($j) {
            return stripos((string) $j->jenis, 'halaqah') !== false;
        })->count();

        $murajaahHariIni = $jadwalHariIniRows->filter(function ($j) {
            return stripos((string) $j->jenis, 'murajaah') !== false;
        })->count();

        $agendaUjianCount = $rawJadwals->filter(function ($j) {
            $teks = strtolower((string) $j->jenis . ' ' . (string) $j->kegiatan);
            return str_contains($teks, 'ujian') || str_contains($teks, 'tasmi') || str_contains($teks, 'evaluasi');
        })->count();

        $statsJadwal = [
            'sesi_pekan_ini' => $rawJadwals->count(),
            'jadwal_hari_ini' => $jadwalHariIniRows->count(),
            'halaqah_hari_ini' => $halaqahHariIni,
            'murajaah_hari_ini' => $murajaahHariIni,
            'agenda_ujian' => $agendaUjianCount,
            'hari_ini_label' => $hariIni,
        ];

        $kelasOptions = \App\Models\KelasTahfizh::orderBy('nama')->pluck('nama');
        $guruOptions = \App\Models\GuruProfile::with('user')->get()->map(function ($g) {
            return $g->user?->name;
        })->filter()->unique()->values();

        $guruList = \App\Models\GuruProfile::with('user')->get()->map(function ($g) {
            return trim((string) ($g->user?->name ?? ''));
        })->filter()->unique()->sort()->values();

        return view('admin.jadwal.index', compact('jadwals', 'statsJadwal', 'kelasOptions', 'guruOptions', 'guruList'));
    }

    public function storeJadwal(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'kegiatan' => ['required', 'string', 'max:150'],
            'hari' => ['required', 'string', 'max:30'],
            'jam' => ['required', 'string', 'max:80'],
            'jenis' => ['required', 'string', 'max:100'],
            'kelas' => ['nullable', 'string', 'max:120'],
            'pengampu' => ['nullable', 'string', 'max:120'],
            'kanal' => ['nullable', 'string', 'max:120'],
        ], [
            'kegiatan.required' => 'Nama kegiatan wajib diisi.',
            'hari.required' => 'Hari wajib dipilih.',
            'jam.required' => 'Waktu / jam wajib diisi.',
            'jenis.required' => 'Jenis kegiatan wajib dipilih.',
        ]);

        [$kelasId, $guruId] = $this->resolveJadwalRelations($validated['kelas'] ?? null, $validated['pengampu'] ?? null);

        \App\Models\Jadwal::create([
            'kegiatan' => trim($validated['kegiatan']),
            'hari' => trim($validated['hari']),
            'jam' => trim($validated['jam']),
            'jenis' => trim($validated['jenis']),
            'kelas_tahfizh_id' => $kelasId,
            'guru_profile_id' => $guruId,
            'kanal' => trim((string) ($validated['kanal'] ?? '')) ?: 'Online / Halaqah',
        ]);

        return redirect()->route('admin.jadwal')->with('success', 'Jadwal kegiatan berhasil ditambahkan.');
    }

    public function updateJadwal(\Illuminate\Http\Request $request, \App\Models\Jadwal $jadwal)
    {
        $validated = $request->validate([
            'kegiatan' => ['required', 'string', 'max:150'],
            'hari' => ['required', 'string', 'max:30'],
            'jam' => ['required', 'string', 'max:80'],
            'jenis' => ['required', 'string', 'max:100'],
            'kelas' => ['nullable', 'string', 'max:120'],
            'pengampu' => ['nullable', 'string', 'max:120'],
            'kanal' => ['nullable', 'string', 'max:120'],
        ], [
            'kegiatan.required' => 'Nama kegiatan wajib diisi.',
            'hari.required' => 'Hari wajib dipilih.',
            'jam.required' => 'Waktu / jam wajib diisi.',
            'jenis.required' => 'Jenis kegiatan wajib dipilih.',
        ]);

        [$kelasId, $guruId] = $this->resolveJadwalRelations($validated['kelas'] ?? null, $validated['pengampu'] ?? null);

        $jadwal->update([
            'kegiatan' => trim($validated['kegiatan']),
            'hari' => trim($validated['hari']),
            'jam' => trim($validated['jam']),
            'jenis' => trim($validated['jenis']),
            'kelas_tahfizh_id' => $kelasId,
            'guru_profile_id' => $guruId,
            'kanal' => trim((string) ($validated['kanal'] ?? '')) ?: 'Online / Halaqah',
        ]);

        return redirect()->route('admin.jadwal')->with('success', 'Jadwal kegiatan berhasil diperbarui.');
    }

    public function destroyJadwal(\App\Models\Jadwal $jadwal)
    {
        $jadwal->delete();
        return redirect()->route('admin.jadwal')->with('success', 'Jadwal kegiatan berhasil dihapus.');
    }

    public function murajaah()
    {
        $murajaahQuery = \App\Models\Murajaah::with([
            'santriProfile.user',
            'santriProfile.kelasTahfizh',
            'guruProfile.user',
        ]);

        $murajaahs = $murajaahQuery
            ->orderByDesc('waktu_murajaah')
            ->get()
            ->map(function ($item) {
                $santri = $item->santriProfile;
                $guru = $item->guruProfile;

                return [
                    'santri' => data_get($santri, 'user.name')
                        ?? $santri?->nama
                        ?? 'Santri',
                    'kelas' => data_get($santri, 'kelasTahfizh.nama')
                        ?? '-',
                    'waktu' => $item->waktu_murajaah
                        ? $item->waktu_murajaah->translatedFormat('d M Y, H:i')
                        : '-',
                    'materi' => $item->materi,
                    'cakupan' => $item->cakupan ?? '-',
                    'metode' => $item->metode,
                    'penyimak' => data_get($guru, 'user.name')
                        ?? 'Mandiri',
                    'tingkat' => $item->tingkat,
                    'catatan' => $item->catatan ?? '-',
                ];
            });

        $awalPekan = now()->startOfWeek();
        $akhirPekan = now()->endOfWeek();

        $totalSantri = \App\Models\SantriProfile::count();

        $santriAktifPekan = \App\Models\Murajaah::whereBetween(
            'waktu_murajaah',
            [$awalPekan, $akhirPekan]
        )->distinct()->count('santri_profile_id');

        $statsMurajaah = [
            'hari_ini' => \App\Models\Murajaah::whereDate(
                'waktu_murajaah',
                today()
            )->count(),

            'sangat_lancar' => \App\Models\Murajaah::where(
                'tingkat',
                'Sangat Lancar'
            )->count(),

            'perlu_diulang' => \App\Models\Murajaah::where(
                'tingkat',
                'Perlu Ulang'
            )->count(),

            'konsistensi_pekan' => $totalSantri > 0
                ? (int) round(($santriAktifPekan / $totalSantri) * 100)
                : 0,
        ];

        return view('admin.murajaah.index', compact(
            'murajaahs',
            'statsMurajaah'
        ));
    }

    public function storeMurajaah(Request $request)
    {
        $validated = $request->validate([
            'santri_profile_id' => ['required', 'exists:santri_profiles,id'],
            'guru_profile_id' => ['nullable', 'exists:guru_profiles,id'],
            'materi' => ['required', 'string', 'max:150'],
            'cakupan' => ['nullable', 'string', 'max:150'],
            'metode' => ['required', 'in:Disimak Guru,Tasmi / Pasangan,Murajaah Mandiri'],
            'tingkat' => ['required', 'in:Sangat Lancar,Lancar,Perlu Ulang'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'waktu_murajaah' => ['nullable', 'date'],
        ], [
            'santri_profile_id.required' => 'Santri wajib dipilih.',
            'santri_profile_id.exists' => 'Data santri tidak ditemukan.',
            'materi.required' => 'Materi juz atau surah murajaah wajib diisi.',
            'metode.required' => 'Metode murajaah wajib dipilih.',
            'tingkat.required' => 'Tingkat kelancaran wajib dipilih.',
        ]);

        $santri = SantriProfile::find($validated['santri_profile_id']);
        $guruId = $validated['guru_profile_id'] ?? $santri?->guru_profile_id;

        Murajaah::create([
            'santri_profile_id' => $validated['santri_profile_id'],
            'guru_profile_id' => $guruId,
            'materi' => $validated['materi'],
            'cakupan' => $validated['cakupan'] ?? 'Sesuai target harian',
            'metode' => $validated['metode'],
            'tingkat' => $validated['tingkat'],
            'catatan' => $validated['catatan'] ?? null,
            'waktu_murajaah' => $validated['waktu_murajaah'] ?? now(),
        ]);

        return redirect()
            ->route('admin.murajaah')
            ->with('success', 'Sesi murajaah berhasil dicatat.');
    }


    public function laporan()
    {
        $laporans = SantriProfile::with(['user', 'kelasTahfizh'])
            ->withCount(['setoranHafalans', 'murajaahs'])
            ->withSum('setoranHafalans', 'jumlah_ayat')
            ->get()
            ->map(function ($s) {
                $totalAyat = (int) ($s->setoran_hafalans_sum_jumlah_ayat ?? 0);
                $persenTarget = (int) $s->capaian_persen;

                return [
                    'santri' => $s->user?->name ?? 'Santri',
                    'kelas' => $s->kelasTahfizh?->nama ?? '-',
                    'setoran_baru' => "{$totalAyat} Ayat",
                    'murajaah' => $s->murajaahs_count . ' sesi',
                    'kehadiran' => '95%',
                    'persen_target' => $persenTarget,
                    'status' => $persenTarget >= 100
                        ? 'Tuntas Target'
                        : ($persenTarget >= 75 ? 'Sangat Baik' : 'Perlu Pendampingan'),
                ];
            });

        return view('admin.laporan.index', compact('laporans'));
    }

    public function pengaturan()
    {
        $record = Pengaturan::first();

        $pengaturan = [
            'nama_program' => $record?->nama_program ?? 'Teman Tahfizh Online',
            'periode_aktif' => $record?->periode_aktif ?? 'Semester Genap 2026/2027',
            'zona_waktu' => $record?->zona_waktu ?? 'Asia/Jakarta',
            'email_admin' => $record?->email_admin ?? 'admin@temantahfizh.id',
            'batas_hari_tertinggal' => $record?->batas_hari_tertinggal ?? 5,
            'target_murajaah_pekan' => $record?->target_murajaah_pekan ?? 4,
            'pengingat_aktif' => (bool) ($record?->pengingat_aktif ?? true),
        ];

        return view('admin.pengaturan.index', compact('pengaturan'));
    }



    public function destroyKelas(KelasTahfizh $kelas)
    {
        DB::transaction(function () use ($kelas) {
            SantriProfile::where('kelas_tahfizh_id', $kelas->id)->update([
                'kelas_tahfizh_id' => null,
                'guru_profile_id' => null,
            ]);
            $kelas->delete();
        });

        return redirect()
            ->route('admin.kelas')
            ->with('success', 'Kelas tahfizh berhasil dihapus.');
    }

    public function realtimeSantriAktif()
    {
        $modelClass = null;
        foreach ([\App\Models\SantriProfile::class, \App\Models\Santri::class] as $candidate) {
            if (class_exists($candidate)) {
                $modelClass = $candidate;
                break;
            }
        }

        $totalSantriAktif = 0;
        $subText = 'Belum ada model santri terdeteksi';

        if ($modelClass) {
            $instance = new $modelClass();
            $table = $instance->getTable();
            $query = $modelClass::query();

            if (\Illuminate\Support\Facades\Schema::hasTable($table)) {
                if (\Illuminate\Support\Facades\Schema::hasColumn($table, 'status')) {
                    $totalSantriAktif = (clone $query)->whereIn('status', ['aktif', 'Aktif', 'active', 'Active', 1, '1'])->count();
                    $subText = 'Santri berstatus aktif di database';
                } elseif (\Illuminate\Support\Facades\Schema::hasColumn($table, 'is_active')) {
                    $totalSantriAktif = (clone $query)->where('is_active', true)->count();
                    $subText = 'Santri aktif (is_active = 1)';
                } elseif (\Illuminate\Support\Facades\Schema::hasColumn($table, 'aktif')) {
                    $totalSantriAktif = (clone $query)->where('aktif', true)->count();
                    $subText = 'Santri aktif di database';
                } else {
                    $totalSantriAktif = $query->count();
                    $subText = 'Total santri terdaftar di database';
                }
            }
        }

        return response()->json([
            'total_santri_aktif' => $totalSantriAktif,
            'sub_text' => $subText,
            'updated_at' => now()->format('H:i:s'),
        ]);
    }

    public function realtimeGuruMusyrif()
    {
        $guruModel = null;
        foreach ([\App\Models\GuruProfile::class, \App\Models\Guru::class] as $candidate) {
            if (class_exists($candidate)) {
                $guruModel = $candidate;
                break;
            }
        }

        $kelasModel = null;
        foreach ([\App\Models\KelasTahfizh::class, \App\Models\Kelas::class] as $candidate) {
            if (class_exists($candidate)) {
                $kelasModel = $candidate;
                break;
            }
        }

        $totalGuru = 0;
        if ($guruModel) {
            $gInstance = new $guruModel();
            $gTable = $gInstance->getTable();
            $gQuery = $guruModel::query();

            if (\Illuminate\Support\Facades\Schema::hasTable($gTable)) {
                if (\Illuminate\Support\Facades\Schema::hasColumn($gTable, 'status')) {
                    $totalGuru = (clone $gQuery)->whereIn('status', ['aktif', 'Aktif', 'active', 'Active', 1, '1'])->count();
                } elseif (\Illuminate\Support\Facades\Schema::hasColumn($gTable, 'is_active')) {
                    $totalGuru = (clone $gQuery)->where('is_active', true)->count();
                } else {
                    $totalGuru = $gQuery->count();
                }
            }
        }

        $totalKelas = 0;
        if ($kelasModel) {
            $kInstance = new $kelasModel();
            $kTable = $kInstance->getTable();
            $kQuery = $kelasModel::query();

            if (\Illuminate\Support\Facades\Schema::hasTable($kTable)) {
                if (\Illuminate\Support\Facades\Schema::hasColumn($kTable, 'status')) {
                    $totalKelas = (clone $kQuery)->whereIn('status', ['aktif', 'Aktif', 'active', 'Active', 'berjalan', 'Berjalan', 1, '1'])->count();
                } elseif (\Illuminate\Support\Facades\Schema::hasColumn($kTable, 'is_active')) {
                    $totalKelas = (clone $kQuery)->where('is_active', true)->count();
                } else {
                    $totalKelas = $kQuery->count();
                }
            }
        }

        return response()->json([
            'total_guru' => $totalGuru,
            'total_kelas' => $totalKelas,
            'sub_text' => "{$totalKelas} kelas tahfizh berjalan",
            'updated_at' => now()->format('H:i:s'),
        ]);
    }
}
