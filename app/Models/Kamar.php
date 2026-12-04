<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kamar extends Model
{
    protected $table = 'kamar';

    protected $fillable = [
        'kode_kamar',
        'nama_kamar',
        'kelas',
        'kapasitas',
        'harga_per_hari',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'kapasitas' => 'integer',
            'harga_per_hari' => 'decimal:2',
            'status' => 'boolean',
        ];
    }

    public static function kelasOptions(): array
    {
        return [
            'vip' => 'VIP',
            'kelas_1' => 'Kelas 1',
            'kelas_2' => 'Kelas 2',
            'kelas_3' => 'Kelas 3',
        ];
    }

    public function kelasLabel(): string
    {
        return static::kelasOptions()[$this->kelas] ?? $this->kelas;
    }

    public function getKelasLabelAttribute(): string
    {
        return $this->kelasLabel();
    }

    public function tempatTidur(): HasMany
    {
        return $this->hasMany(TempatTidur::class, 'kamar_id');
    }
}
