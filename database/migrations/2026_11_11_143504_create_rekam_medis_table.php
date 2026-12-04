
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekam_medis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kunjungan_id')
                ->unique()
                ->constrained('kunjungan')
                ->restrictOnDelete();

            $table->foreignId('dokter_id')
                ->constrained('dokter')
                ->restrictOnDelete();

            $table->text('diagnosis');
            $table->text('tindakan')->nullable();
            $table->text('catatan_dokter')->nullable();
            $table->text('rencana_pengobatan')->nullable();
            $table->dateTime('tanggal_pemeriksaan');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekam_medis');
    }
};
