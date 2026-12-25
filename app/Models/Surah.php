<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Surah extends Model
{
    protected $fillable = ['nomor', 'nama_latin', 'arti', 'nama_arab', 'juz', 'jumlah_ayat', 'tempat_turun'];

    public function setoranHafalans(): HasMany { return $this->hasMany(SetoranHafalan::class); }
}
