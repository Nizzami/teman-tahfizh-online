<?php

namespace Database\Seeders;

use App\Models\GuruProfile;
use App\Models\Jadwal;
use App\Models\KelasTahfizh;
use App\Models\Murajaah;
use App\Models\Pengaturan;
use App\Models\SantriProfile;
use App\Models\SetoranHafalan;
use App\Models\Surah;
use App\Models\TargetHafalan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TahfizhSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pengaturan Sistem Default
        Pengaturan::firstOrCreate(
            ['email_admin' => 'admin@temantahfizh.id'],
            [
                'nama_program' => 'Teman Tahfizh Online',
                'periode_aktif' => 'Semester Genap 2026/2027',
                'zona_waktu' => 'Asia/Jakarta',
                'batas_hari_tertinggal' => 5,
                'target_murajaah_pekan' => 4,
                'pengingat_aktif' => true,
            ]
        );

        // 2. Akun Admin Utama
        User::firstOrCreate(
            ['email' => 'admin@temantahfizh.id'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // 3. Master Surah Al-Qur'an
        $surahs = [
            ['nomor' => 1, 'nama_latin' => 'Al-Fatihah', 'arti' => 'Pembukaan', 'nama_arab' => 'الفاتحة', 'juz' => 'Juz 1', 'jumlah_ayat' => 7, 'tempat_turun' => 'Makkiyah'],
            ['nomor' => 67, 'nama_latin' => 'Al-Mulk', 'arti' => 'Kerajaan', 'nama_arab' => 'الملك', 'juz' => 'Juz 29', 'jumlah_ayat' => 30, 'tempat_turun' => 'Makkiyah'],
            ['nomor' => 78, 'nama_latin' => 'An-Naba', 'arti' => 'Berita Besar', 'nama_arab' => 'النبأ', 'juz' => 'Juz 30', 'jumlah_ayat' => 40, 'tempat_turun' => 'Makkiyah'],
            ['nomor' => 79, 'nama_latin' => "An-Nazi'at", 'arti' => 'Malaikat yang Mencabut', 'nama_arab' => 'النازعات', 'juz' => 'Juz 30', 'jumlah_ayat' => 46, 'tempat_turun' => 'Makkiyah'],
            ['nomor' => 114, 'nama_latin' => 'An-Nas', 'arti' => 'Manusia', 'nama_arab' => 'الناس', 'juz' => 'Juz 30', 'jumlah_ayat' => 6, 'tempat_turun' => 'Makkiyah'],
        ];

        foreach ($surahs as $data) {
            Surah::updateOrCreate(['nomor' => $data['nomor']], $data);
        }

        // 4. Data Guru / Musyrif
        $guruData = [
            [
                'name' => 'Ustadz Ahmad Fauzi',
                'email' => 'ahmad.fauzi@temantahfizh.id',
                'gelar' => 'Al-Hafizh • S.Pd.I',
                'no_hp' => '0812-3456-7890',
                'status' => 'Aktif',
            ],
            [
                'name' => 'Ustadzah Fatimah Az-Zahra',
                'email' => 'fatimah.zz@temantahfizh.id',
                'gelar' => 'Al-Hafizhah',
                'no_hp' => '0813-9876-5432',
                'status' => 'Aktif',
            ],
            [
                'name' => 'Ustadz Ridwan Hakim',
                'email' => 'ridwan.hakim@temantahfizh.id',
                'gelar' => 'Pengajar Tahsin & Tahfizh',
                'no_hp' => '0857-2233-4455',
                'status' => 'Cuti',
            ],
        ];

        $guruProfiles = [];
        foreach ($guruData as $g) {
            $user = User::firstOrCreate(
                ['email' => $g['email']],
                [
                    'name' => $g['name'],
                    'password' => Hash::make('password123'),
                    'role' => 'guru',
                ]
            );

            $guruProfiles[] = GuruProfile::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'gelar' => $g['gelar'],
                    'no_hp' => $g['no_hp'],
                    'status' => $g['status'],
                ]
            );
        }

        // 5. Kelas Tahfizh
        $kelasA = KelasTahfizh::firstOrCreate(
            ['nama' => 'Juz 30 - A'],
            [
                'program' => 'Juz 30',
                'guru_profile_id' => $guruProfiles[0]->id,
                'jadwal_ringkas' => 'Senin & Kamis, 16.00-17.30 WIB',
                'kuota' => 20,
                'status' => 'Aktif',
            ]
        );

        $kelasB = KelasTahfizh::firstOrCreate(
            ['nama' => 'Juz 29 - B'],
            [
                'program' => 'Juz 29',
                'guru_profile_id' => $guruProfiles[1]->id,
                'jadwal_ringkas' => 'Selasa & Jumat, 16.00-17.30 WIB',
                'kuota' => 18,
                'status' => 'Penuh',
            ]
        );

        // 6. Data Santri
        $santriData = [
            [
                'nis' => 'SNT-2026-011',
                'name' => 'Muhammad Ali',
                'email' => 'ali.santri@temantahfizh.id',
                'kelas_id' => $kelasA->id,
                'guru_id' => $guruProfiles[0]->id,
                'capaian_label' => 'Juz 30 (80%)',
                'capaian_persen' => 80,
            ],
            [
                'nis' => 'SNT-2026-014',
                'name' => 'Aisyah Zahra',
                'email' => 'aisyah.santri@temantahfizh.id',
                'kelas_id' => $kelasB->id,
                'guru_id' => $guruProfiles[1]->id,
                'capaian_label' => '2,5 Juz',
                'capaian_persen' => 65,
            ],
            [
                'nis' => 'SNT-2026-019',
                'name' => 'Abdullah Karim',
                'email' => 'karim.santri@temantahfizh.id',
                'kelas_id' => $kelasA->id,
                'guru_id' => $guruProfiles[0]->id,
                'capaian_label' => 'Juz 30 Tuntas',
                'capaian_persen' => 100,
            ],
        ];

        foreach ($santriData as $idx => $s) {
            $user = User::firstOrCreate(
                ['email' => $s['email']],
                [
                    'name' => $s['name'],
                    'password' => Hash::make('password123'),
                    'role' => 'santri',
                ]
            );

            $santri = SantriProfile::firstOrCreate(
                ['nis' => $s['nis']],
                [
                    'user_id' => $user->id,
                    'kelas_tahfizh_id' => $s['kelas_id'],
                    'guru_profile_id' => $s['guru_id'],
                    'capaian_label' => $s['capaian_label'],
                    'capaian_persen' => $s['capaian_persen'],
                    'status' => 'Aktif',
                ]
            );

            if ($idx === 0) {
                TargetHafalan::firstOrCreate(
                    ['santri_profile_id' => $santri->id, 'periode' => 'Desember 2026'],
                    [
                        'target_materi' => 'Juz 30 (An-Naba s.d. An-Nas)',
                        'tenggat' => '2026-12-31',
                        'realisasi' => '32 / 40 Surah',
                        'persen' => 80,
                        'status' => 'On Track',
                    ]
                );

                $anNaba = Surah::where('nomor', 78)->first();
                SetoranHafalan::firstOrCreate(
                    [
                        'santri_profile_id' => $santri->id,
                        'surah_nama' => 'An-Naba',
                        'ayat_awal' => 1,
                        'ayat_akhir' => 20,
                    ],
                    [
                        'guru_profile_id' => $guruProfiles[0]->id,
                        'surah_id' => $anNaba?->id,
                        'jumlah_ayat' => 20,
                        'predikat' => 'Mutqin',
                        'catatan' => 'Makhraj dan ghunnah terjaga dengan baik.',
                        'waktu_setor' => now(),
                    ]
                );

                Murajaah::firstOrCreate(
                    [
                        'santri_profile_id' => $santri->id,
                        'materi' => 'Juz 30 (An-Naba - At-Takwir)',
                    ],
                    [
                        'guru_profile_id' => $guruProfiles[0]->id,
                        'cakupan' => '6 surah - 154 ayat',
                        'metode' => 'Disimak Guru',
                        'tingkat' => 'Sangat Lancar',
                        'catatan' => 'Sambungan antar-surah terjaga baik.',
                        'waktu_murajaah' => now(),
                    ]
                );
            }
        }

        // 7. Jadwal Halaqah
        Jadwal::firstOrCreate(
            ['kegiatan' => 'Halaqah Setoran Sore', 'hari' => 'Senin'],
            [
                'kelas_tahfizh_id' => $kelasA->id,
                'guru_profile_id' => $guruProfiles[0]->id,
                'jenis' => 'Halaqah Setoran',
                'jam' => '16.00 - 17.30',
                'kanal' => 'Zoom Room 01',
            ]
        );
    }
}