
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tempat_tidur', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kamar_id')
                ->constrained('kamar')
                ->restrictOnDelete();

            $table->string('nomor_tempat_tidur');

            $table->enum('status', [
                'tersedia',
                'terisi',
                'perawatan'
            ])->default('tersedia');

            $table->timestamps();

            $table->unique([
                'kamar_id',
                'nomor_tempat_tidur'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tempat_tidur');
    }
};
