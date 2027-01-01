<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jadwal extends Model
{
    protected $table = 'jadwal';

    protected $fillable = [
        'psikolog_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'mode',
        'tersedia',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'tersedia' => 'boolean',
        ];
    }

    public function psikolog(): BelongsTo
    {
        return $this->belongsTo(Psikolog::class, 'psikolog_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'jadwal_id');
    }
}
