<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KelasTahfizh extends Model
{
    protected $table = 'kelas_tahfizh';
    protected $fillable = ['nama', 'program', 'guru_profile_id', 'jadwal_ringkas', 'kuota', 'status'];

    public function guruProfile(): BelongsTo { return $this->belongsTo(GuruProfile::class); }
    public function santriProfiles(): HasMany { return $this->hasMany(SantriProfile::class); }
    public function jadwals(): HasMany { return $this->hasMany(Jadwal::class); }
}
