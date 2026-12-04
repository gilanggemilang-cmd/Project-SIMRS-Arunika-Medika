<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RawatInap extends Model
{
    protected $table = 'rawat_inap';

    protected $fillable = [
        'kunjungan_id',
        'tempat_tidur_id',
        'tanggal_masuk',
        'tanggal_keluar',
        'diagnosis_masuk',
        'catatan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'datetime',
            'tanggal_keluar' => 'datetime',
        ];
    }

    public function kunjungan(): BelongsTo
    {
        return $this->belongsTo(Kunjungan::class, 'kunjungan_id');
    }

    public function tempatTidur(): BelongsTo
    {
        return $this->belongsTo(TempatTidur::class, 'tempat_tidur_id');
    }
}
