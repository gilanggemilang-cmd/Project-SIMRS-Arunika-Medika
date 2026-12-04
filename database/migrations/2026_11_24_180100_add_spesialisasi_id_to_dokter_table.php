<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('dokter', 'spesialisasi_id')) {
            Schema::table('dokter', function (Blueprint $table) {
                $table->unsignedBigInteger('spesialisasi_id')
                    ->nullable()
                    ->after('poli_id');
                $table->index('spesialisasi_id', 'dokter_spesialisasi_id_index');
            });
        }

        $this->backfill();

        if (! $this->hasForeignKey('dokter_spesialisasi_id_foreign')) {
            Schema::table('dokter', function (Blueprint $table) {
                $table->foreign('spesialisasi_id', 'dokter_spesialisasi_id_foreign')
                    ->references('id')
                    ->on('spesialisasi')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if ($this->hasForeignKey('dokter_spesialisasi_id_foreign')) {
            Schema::table('dokter', function (Blueprint $table) {
                $table->dropForeign('dokter_spesialisasi_id_foreign');
            });
        }

        if (Schema::hasColumn('dokter', 'spesialisasi_id')) {
            Schema::table('dokter', function (Blueprint $table) {
                $table->dropIndex('dokter_spesialisasi_id_index');
                $table->dropColumn('spesialisasi_id');
            });
        }
    }

    private function backfill(): void
    {
        $names = DB::table('dokter')
            ->whereNotNull('spesialisasi')
            ->where('spesialisasi', '!=', '')
            ->distinct()
            ->pluck('spesialisasi');

        foreach ($names as $name) {
            $spesialisasi = DB::table('spesialisasi')
                ->where('nama_spesialisasi', $name)
                ->first();

            if (! $spesialisasi) {
                $base = Str::upper(Str::slug($name)) ?: 'SPESIALISASI';
                $kode = $base;
                $suffix = 2;

                while (DB::table('spesialisasi')->where('kode_spesialisasi', $kode)->exists()) {
                    $kode = $base.'-'.$suffix++;
                }

                $id = DB::table('spesialisasi')->insertGetId([
                    'kode_spesialisasi' => $kode,
                    'nama_spesialisasi' => $name,
                    'status' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $id = $spesialisasi->id;
            }

            DB::table('dokter')
                ->where('spesialisasi', $name)
                ->whereNull('spesialisasi_id')
                ->update(['spesialisasi_id' => $id]);
        }
    }

    private function hasForeignKey(string $name): bool
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'sqlite') {
            foreach (DB::select("PRAGMA foreign_key_list('dokter')") as $row) {
                if (($row->from ?? null) === 'spesialisasi_id') {
                    return true;
                }
            }

            return false;
        }

        $row = DB::selectOne('SHOW CREATE TABLE dokter');

        if (! $row) {
            return false;
        }

        foreach ((array) $row as $value) {
            if (is_string($value) && str_contains($value, $name)) {
                return true;
            }
        }

        return false;
    }
};
