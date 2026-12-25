<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function dashboard()
    {
        return view('guru.dashboard');
    }

    public function santri()
    {
        $santriList = collect();

        $modelClass = null;
        foreach ([\App\Models\SantriProfile::class, \App\Models\Santri::class] as $candidate) {
            if (class_exists($candidate)) {
                $modelClass = $candidate;
                break;
            }
        }

        if ($modelClass) {
            $instance = new $modelClass();
            $table = $instance->getTable();

            if (\Illuminate\Support\Facades\Schema::hasTable($table)) {
                $relations = [];
                foreach (['user', 'kelasTahfizh', 'kelas'] as $rel) {
                    if (method_exists($instance, $rel)) {
                        $relations[] = $rel;
                    }
                }

                $query = $modelClass::query();
                if (!empty($relations)) {
                    $query->with($relations);
                }

                $rows = $query->latest('id')->get();

                $santriList = $rows->map(function ($item) use ($table) {
                    $nama = data_get($item, 'user.name')
                        ?? (\Illuminate\Support\Facades\Schema::hasColumn($table, 'nama') ? $item->nama : null)
                        ?? (\Illuminate\Support\Facades\Schema::hasColumn($table, 'name') ? $item->name : null)
                        ?? 'Santri #' . $item->id;

                    $kelas = data_get($item, 'kelasTahfizh.nama')
                        ?? data_get($item, 'kelasTahfizh.nama_kelas')
                        ?? data_get($item, 'kelas.nama')
                        ?? data_get($item, 'kelas.nama_kelas')
                        ?? (\Illuminate\Support\Facades\Schema::hasColumn($table, 'kelas') ? $item->kelas : null)
                        ?? 'Halaqah Tahfizh';

                    $hafalanTerakhir = (\Illuminate\Support\Facades\Schema::hasColumn($table, 'hafalan_terakhir') ? $item->hafalan_terakhir : null)
                        ?? (\Illuminate\Support\Facades\Schema::hasColumn($table, 'surah_terakhir') ? $item->surah_terakhir : null)
                        ?? 'Juz 30 • An-Naba 1–20';

                    $rawProgress = (\Illuminate\Support\Facades\Schema::hasColumn($table, 'capaian_persen') ? $item->capaian_persen : null)
                        ?? (\Illuminate\Support\Facades\Schema::hasColumn($table, 'progress_persen') ? $item->progress_persen : null)
                        ?? (\Illuminate\Support\Facades\Schema::hasColumn($table, 'persentase_target') ? $item->persentase_target : null)
                        ?? 75;

                    $progress = max(0, min(100, (int) $rawProgress));

                    $rawStatus = strtolower((string) (
                        (\Illuminate\Support\Facades\Schema::hasColumn($table, 'status_hafalan') ? $item->status_hafalan : null)
                        ?? (\Illuminate\Support\Facades\Schema::hasColumn($table, 'predikat') ? $item->predikat : null)
                        ?? (\Illuminate\Support\Facades\Schema::hasColumn($table, 'status') ? $item->status : null)
                        ?? 'lancar'
                    ));

                    $isUlang = str_contains($rawStatus, 'ulang') || str_contains($rawStatus, 'belum') || $rawStatus === 'inactive' || $rawStatus === '0';
                    $statusKey = $isUlang ? 'ulang' : 'mutqin';
                    $statusLabel = $isUlang
                        ? 'Perlu Ulang'
                        : (str_contains($rawStatus, 'mutqin') ? 'Mutqin' : 'Lancar');

                    return [
                        'id' => $item->id,
                        'nama' => $nama,
                        'kelas' => $kelas,
                        'hafalan_terakhir' => $hafalanTerakhir,
                        'progress' => $progress,
                        'status_key' => $statusKey,
                        'status_label' => $statusLabel,
                    ];
                });
            }
        }

        if ($santriList->isEmpty()) {
            $santriList = collect([
                [
                    'id' => 1,
                    'nama' => 'Muhammad Ali',
                    'kelas' => 'Juz 30 - A',
                    'hafalan_terakhir' => 'An-Naba : 1–25',
                    'progress' => 90,
                    'status_key' => 'mutqin',
                    'status_label' => 'Mutqin',
                ],
                [
                    'id' => 2,
                    'nama' => 'Salman Al-Farisi',
                    'kelas' => 'Juz 30 - A',
                    'hafalan_terakhir' => 'Al-Mursalat : 1–20',
                    'progress' => 78,
                    'status_key' => 'mutqin',
                    'status_label' => 'Lancar',
                ],
                [
                    'id' => 3,
                    'nama' => 'Bilal Rabah',
                    'kelas' => 'Juz 29 - B',
                    'hafalan_terakhir' => 'Al-Qalam : 1–30',
                    'progress' => 65,
                    'status_key' => 'ulang',
                    'status_label' => 'Perlu Ulang',
                ],
            ]);
        }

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

    public function setoran()
    {
        return view('guru.setoran');
    }

    public function murajaah()
    {
        return view('guru.murajaah');
    }

    public function target()
    {
        return view('guru.target');
    }
}