<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dokter extends Model
{
    protected $table = 'dokter';

    protected $fillable = [
        'poli_id',
        'spesialisasi_id',
        'user_id',
        'nama_dokter',
        'no_sip',
        'spesialisasi',
        'no_telepon',
        'alamat',
        'status',
    ];

    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class, 'poli_id');
    }

    public function spesialisasi(): BelongsTo
    {
        return $this->belongsTo(Spesialisasi::class, 'spesialisasi_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function spesialisasiLabel(): string
    {
        return $this->spesialisasi?->nama_spesialisasi
            ?? $this->spesialisasi
            ?? '-';
    }

    public function getSpesialisasiLabelAttribute(): string
    {
        return $this->spesialisasiLabel();
    }

    public function jadwalDokter(): HasMany
    {
        return $this->hasMany(JadwalDokter::class, 'dokter_id');
    }

    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'dokter_id');
    }
}
