<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SantriProfile extends Model
{
    protected $fillable = [
        'user_id', 'nis', 'foto', 'gender', 'no_hp', 'kelas_tahfizh_id', 'guru_profile_id',
        'capaian_label', 'capaian_persen', 'status',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function kelasTahfizh(): BelongsTo { return $this->belongsTo(KelasTahfizh::class); }
    public function guruProfile(): BelongsTo { return $this->belongsTo(GuruProfile::class); }
    public function targetHafalans(): HasMany { return $this->hasMany(TargetHafalan::class); }
    public function setoranHafalans(): HasMany { return $this->hasMany(SetoranHafalan::class); }
    public function murajaahs(): HasMany { return $this->hasMany(Murajaah::class); }
}