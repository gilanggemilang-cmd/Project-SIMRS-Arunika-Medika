
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resep', function (Blueprint $table) {
            $table->id();

            $table->foreignId('rekam_medis_id')
                ->constrained('rekam_medis')
                ->restrictOnDelete();

            $table->foreignId('dokter_id')
                ->constrained('dokter')
                ->restrictOnDelete();

            $table->date('tanggal_resep');
            $table->text('catatan')->nullable();
            $table->enum('status', [
                'menunggu',
                'diproses',
                'selesai',
                'dibatalkan'
            ])->default('menunggu');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resep');
    }
};
