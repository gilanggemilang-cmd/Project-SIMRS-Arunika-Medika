<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $indexes = [
            ['pasien', 'nama_pasien', 'pasien_nama_pasien_index'],
            ['dokter', 'nama_dokter', 'dokter_nama_dokter_index'],
            ['perawat', 'nama_perawat', 'perawat_nama_perawat_index'],
            ['poli', 'nama_poli', 'poli_nama_poli_index'],
            ['spesialisasi', 'nama_spesialisasi', 'spesialisasi_nama_spesialisasi_index'],
            ['kamar', 'nama_kamar', 'kamar_nama_kamar_index'],
            ['tempat_tidur', 'nomor_tempat_tidur', 'tempat_tidur_nomor_index'],
            ['obat', 'nama_obat', 'obat_nama_obat_index'],
            ['users', 'name', 'users_name_index'],
        ];

        foreach ($indexes as [$table, $column, $index]) {
            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
                continue;
            }

            if ($this->hasIndex($table, $index)) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint) use ($column, $index) {
                $blueprint->index($column, $index);
            });
        }
    }

    public function down(): void
    {
        // Index hanya dihapus saat migration dicabut secara eksplisit.
        // Data dan tabel tidak pernah dihapus oleh migration ini.
    }

    private function hasIndex(string $table, string $index): bool
    {
        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            foreach (DB::select("PRAGMA index_list('".$table."')") as $row) {
                if (($row->name ?? null) === $index) {
                    return true;
                }
            }

            return false;
        }

        return DB::select(
            'SELECT 1 FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ?',
            [$table, $index]
        ) !== [];
    }
};
