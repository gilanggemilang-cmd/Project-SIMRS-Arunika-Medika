<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('spesialisasi')) {
            return;
        }

        Schema::create('spesialisasi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_spesialisasi', 50)->unique();
            $table->string('nama_spesialisasi')->unique();
            $table->text('deskripsi')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spesialisasi');
    }
};
