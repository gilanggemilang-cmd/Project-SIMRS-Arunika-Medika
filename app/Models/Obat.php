<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Obat extends Model
{
    protected $table = 'obat';

    protected $fillable = [
        'kode_obat',
        'nama_obat',
        'kategori',
        'satuan',
        'stok',
        'harga',
        'deskripsi',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'stok' => 'integer',
            'harga' => 'decimal:2',
            'status' => 'boolean',
        ];
    }

    public function resepDetail(): HasMany
    {
        return $this->hasMany(ResepDetail::class, 'obat_id');
    }
}
