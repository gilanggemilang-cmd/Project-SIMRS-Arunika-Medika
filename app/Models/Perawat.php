<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Perawat extends Model
{
    protected $table = 'perawat';

    protected $fillable = [
        'user_id',
        'nama_perawat',
        'no_str',
        'no_telepon',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pemeriksaanAwal(): HasMany
    {
        return $this->hasMany(PemeriksaanAwal::class, 'perawat_id');
    }
}
