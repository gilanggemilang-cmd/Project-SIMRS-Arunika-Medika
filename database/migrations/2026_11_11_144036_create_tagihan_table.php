
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kunjungan_id')
                ->unique()
                ->constrained('kunjungan')
                ->restrictOnDelete();

            $table->decimal('biaya_pendaftaran', 12, 2)->default(0);
            $table->decimal('biaya_pemeriksaan', 12, 2)->default(0);
            $table->decimal('biaya_obat', 12, 2)->default(0);
            $table->decimal('biaya_tindakan', 12, 2)->default(0);
            $table->decimal('total_tagihan', 12, 2)->default(0);

            $table->enum('status', [
                'belum_bayar',
                'dibayar',
                'sebagian'
            ])->default('belum_bayar');

            $table->dateTime('tanggal_tagihan');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};
