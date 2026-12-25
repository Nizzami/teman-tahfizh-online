<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TargetHafalan extends Model
{
    protected $fillable = ['santri_profile_id', 'periode', 'target_materi', 'tenggat', 'realisasi', 'persen', 'status'];

    protected function casts(): array { return ['tenggat' => 'date']; }

    public function santriProfile(): BelongsTo { return $this->belongsTo(SantriProfile::class); }
}
