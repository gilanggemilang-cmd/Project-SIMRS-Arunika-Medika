
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rawat_inap', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kunjungan_id')
                ->unique()
                ->constrained('kunjungan')
                ->restrictOnDelete();

            $table->foreignId('tempat_tidur_id')
                ->constrained('tempat_tidur')
                ->restrictOnDelete();

            $table->dateTime('tanggal_masuk');
            $table->dateTime('tanggal_keluar')->nullable();

            $table->text('diagnosis_masuk');
            $table->text('catatan')->nullable();

            $table->enum('status', [
                'dirawat',
                'pulang',
                'dirujuk'
            ])->default('dirawat');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rawat_inap');
    }
};
