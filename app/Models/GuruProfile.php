<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GuruProfile extends Model
{
    protected $fillable = ['user_id', 'gelar', 'jenis_kelamin', 'no_hp', 'status'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function kelasTahfizh(): HasMany { return $this->hasMany(KelasTahfizh::class); }
    public function santriProfiles(): HasMany { return $this->hasMany(SantriProfile::class); }
    public function setoranHafalans(): HasMany { return $this->hasMany(SetoranHafalan::class); }
    public function murajaahs(): HasMany { return $this->hasMany(Murajaah::class); }
    public function jadwals(): HasMany { return $this->hasMany(Jadwal::class); }
}