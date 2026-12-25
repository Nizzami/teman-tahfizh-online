<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SetoranHafalan extends Model
{
    protected $fillable = [
        'santri_profile_id', 'guru_profile_id', 'surah_id', 'surah_nama',
        'ayat_awal', 'ayat_akhir', 'jumlah_ayat', 'predikat', 'catatan', 'waktu_setor',
    ];

    protected function casts(): array { return ['waktu_setor' => 'datetime']; }

    public function santriProfile(): BelongsTo { return $this->belongsTo(SantriProfile::class); }
    public function guruProfile(): BelongsTo { return $this->belongsTo(GuruProfile::class); }
    public function surah(): BelongsTo { return $this->belongsTo(Surah::class); }
}
