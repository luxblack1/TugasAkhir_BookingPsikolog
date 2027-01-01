<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Psikolog extends Model
{
    protected $table = 'psikolog';

    protected $fillable = [
        'nama',
        'foto',
        'spesialisasi',
        'deskripsi',
        'tarif',
        'alamat_praktik',
    ];

    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'psikolog_id');
    }
}
