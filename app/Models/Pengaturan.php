<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $fillable = [
        'nama_program', 'periode_aktif', 'zona_waktu', 'email_admin',
        'batas_hari_tertinggal', 'target_murajaah_pekan', 'pengingat_aktif',
    ];

    protected function casts(): array { return ['pengingat_aktif' => 'boolean']; }
}
