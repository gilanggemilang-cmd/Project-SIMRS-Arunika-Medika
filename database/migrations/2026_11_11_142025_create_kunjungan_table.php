
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pasien_id')
                ->constrained('pasien')
                ->restrictOnDelete();

            $table->foreignId('dokter_id')
                ->constrained('dokter')
                ->restrictOnDelete();

            $table->foreignId('jadwal_dokter_id')
                ->constrained('jadwal_dokter')
                ->restrictOnDelete();

            $table->date('tanggal_kunjungan');
            $table->unsignedInteger('no_antrian');
            $table->text('keluhan_awal')->nullable();

            $table->enum('status', [
                'menunggu',
                'diperiksa',
                'selesai',
                'batal'
            ])->default('menunggu');

            $table->timestamps();

            $table->unique([
                'tanggal_kunjungan',
                'dokter_id',
                'no_antrian'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan');
    }
};
