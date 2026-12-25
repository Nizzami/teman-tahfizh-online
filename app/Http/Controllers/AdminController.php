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
        $targets = TargetHafalan::with(['santriProfile.user', 'santriProfile.kelasTahfizh'])
            ->latest()
            ->get()
            ->map(function ($t) {
                return [
                    'santri' => $t->santriProfile?->user?->name ?? 'Santri',
                    'kelas' => $t->santriProfile?->kelasTahfizh?->nama ?? '-',
                    'target_materi' => $t->target_materi,
                    'periode' => $t->periode,
                    'tenggat' => $t->tenggat?->format('d M Y') ?? '-',
                    'realisasi' => $t->realisasi,
                    'persen' => (int) $t->persen,
                    'status' => $t->status,
                ];
            });

        return view('admin.target.index', compact('targets'));
    }

    public function storeTarget(Request $request)
    {
        $validated = $request->validate([
            'santri_profile_id' => ['required', 'exists:santri_profiles,id'],
            'periode' => ['required', 'string', 'max:100'],
            'target_materi' => ['required', 'string', 'max:150'],
            'tenggat' => ['nullable', 'date'],
            'realisasi' => ['nullable', 'string', 'max:100'],
            'persen' => ['nullable', 'integer', 'min:0', 'max:100'],
            'status' => ['nullable', 'in:On Track,Tuntas,Perlu Evaluasi'],
        ], [
            'santri_profile_id.required' => 'Santri wajib dipilih.',
            'santri_profile_id.exists' => 'Data santri tidak ditemukan.',
            'periode.required' => 'Periode target wajib diisi.',
            'target_materi.required' => 'Target surah atau juz wajib diisi.',
            'persen.min' => 'Persentase ketercapaian minimal 0%.',
            'persen.max' => 'Persentase ketercapaian maksimal 100%.',
        ]);

        $persen = (int) ($validated['persen'] ?? 0);
        $status = $validated['status'] ?? ($persen >= 100 ? 'Tuntas' : ($persen >= 60 ? 'On Track' : 'Perlu Evaluasi'));

        TargetHafalan::create([
            'santri_profile_id' => $validated['santri_profile_id'],
            'periode' => $validated['periode'],
            'target_materi' => $validated['target_materi'],
            'tenggat' => $validated['tenggat'] ?? null,
            'realisasi' => $validated['realisasi'] ?? '0 / Target',
            'persen' => $persen,
            'status' => $status,
        ]);

        return redirect()
            ->route('admin.target')
            ->with('success', 'Target hafalan baru berhasil disimpan.');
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



    public function murajaah()
    {
        $murajaahs = Murajaah::with([
            'santriProfile.user',
            'santriProfile.kelasTahfizh',
            'guruProfile.user',
        ])
            ->latest('waktu_murajaah')
            ->get()
            ->map(function ($m) {
                return [
                    'santri' => $m->santriProfile?->user?->name ?? 'Santri',
                    'kelas' => $m->santriProfile?->kelasTahfizh?->nama ?? '-',
                    'waktu' => $m->waktu_murajaah?->format('d M Y, H:i') . ' WIB',
                    'materi' => $m->materi,
                    'cakupan' => $m->cakupan,
                    'metode' => $m->metode,
                    'penyimak' => $m->guruProfile?->user?->name ?? '-',
                    'tingkat' => $m->tingkat,
                    'catatan' => $m->catatan ?? '-',
                ];
            });

        return view('admin.murajaah.index', compact('murajaahs'));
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

    public function jadwal()
    {
        $jadwals = Jadwal::with(['kelasTahfizh', 'guruProfile.user'])
            ->orderBy('id')
            ->get()
            ->map(function ($j) {
                return [
                    'hari' => $j->hari,
                    'jam' => $j->jam,
                    'kegiatan' => $j->kegiatan,
                    'kelas' => $j->kelasTahfizh?->nama ?? 'Semua Kelas',
                    'jenis' => $j->jenis,
                    'pengampu' => $j->guruProfile?->user?->name ?? '-',
                    'kanal' => $j->kanal ?? '-',
                ];
            });

        return view('admin.jadwal.index', compact('jadwals'));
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
