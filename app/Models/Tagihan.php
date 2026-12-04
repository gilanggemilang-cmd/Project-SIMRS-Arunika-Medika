<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tagihan extends Model
{
    protected $table = 'tagihan';

    protected $fillable = [
        'kunjungan_id',
        'biaya_pendaftaran',
        'biaya_pemeriksaan',
        'biaya_obat',
        'biaya_tindakan',
        'total_tagihan',
        'status',
        'tanggal_tagihan',
    ];

    protected function casts(): array
    {
        return [
            'biaya_pendaftaran' => 'decimal:2',
            'biaya_pemeriksaan' => 'decimal:2',
            'biaya_obat' => 'decimal:2',
            'biaya_tindakan' => 'decimal:2',
            'total_tagihan' => 'decimal:2',
            'tanggal_tagihan' => 'datetime',
        ];
    }

    public function kunjungan(): BelongsTo
    {
        return $this->belongsTo(Kunjungan::class, 'kunjungan_id');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'tagihan_id');
    }
}
