<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Murajaah extends Model
{
    protected $fillable = [
        'santri_profile_id', 'guru_profile_id', 'materi', 'cakupan',
        'metode', 'tingkat', 'catatan', 'waktu_murajaah',
    ];

    protected function casts(): array { return ['waktu_murajaah' => 'datetime']; }

    public function santriProfile(): BelongsTo { return $this->belongsTo(SantriProfile::class); }
    public function guruProfile(): BelongsTo { return $this->belongsTo(GuruProfile::class); }
}
