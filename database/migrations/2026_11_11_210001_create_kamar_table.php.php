
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kamar', function (Blueprint $table) {
            $table->id();

            $table->string('kode_kamar')->unique();
            $table->string('nama_kamar');
            $table->enum('kelas', [
                'vip',
                'kelas_1',
                'kelas_2',
                'kelas_3'
            ]);

            $table->integer('kapasitas')->default(1);
            $table->decimal('harga_per_hari', 12, 2)->default(0);
            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kamar');
    }
};
