<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PemeriksaanAwal extends Model
{
    protected $table = 'pemeriksaan_awal';

    protected $fillable = [
        'kunjungan_id',
        'perawat_id',
        'tekanan_darah',
        'suhu',
        'berat_badan',
        'tinggi_badan',
        'keluhan',
        'catatan',
    ];

    public function kunjungan(): BelongsTo
    {
        return $this->belongsTo(Kunjungan::class, 'kunjungan_id');
    }

    public function perawat(): BelongsTo
    {
        return $this->belongsTo(Perawat::class, 'perawat_id');
    }
}
