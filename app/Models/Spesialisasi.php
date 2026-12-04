<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Spesialisasi extends Model
{
    protected $table = 'spesialisasi';

    protected $fillable = [
        'kode_spesialisasi',
        'nama_spesialisasi',
        'deskripsi',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function dokter(): HasMany
    {
        return $this->hasMany(Dokter::class, 'spesialisasi_id');
    }
}
