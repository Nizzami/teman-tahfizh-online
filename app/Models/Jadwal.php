<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jadwal extends Model
{
    protected $fillable = ['kelas_tahfizh_id', 'guru_profile_id', 'kegiatan', 'jenis', 'hari', 'jam', 'kanal'];

    public function kelasTahfizh(): BelongsTo { return $this->belongsTo(KelasTahfizh::class); }
    public function guruProfile(): BelongsTo { return $this->belongsTo(GuruProfile::class); }
}
