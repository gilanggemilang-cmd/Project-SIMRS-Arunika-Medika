<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TempatTidur extends Model
{
    protected $table = 'tempat_tidur';

    protected $fillable = [
        'kamar_id',
        'nomor_tempat_tidur',
        'status',
    ];

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class, 'kamar_id');
    }

    public function rawatInap(): HasMany
    {
        return $this->hasMany(RawatInap::class, 'tempat_tidur_id');
    }
}
