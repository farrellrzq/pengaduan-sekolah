<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('id_pelaporan');
    $table->enum('status', ['Menunggu', 'Diteruskan', 'Proses', 'Selesai'])->default('Menunggu');
    $table->unsignedBigInteger('id_kategori');
    $table->text('feedback')->nullable();
    $table->timestamps();
    $table->string('foto_before')->nullable();
    $table->string('foto_after')->nullable();
    $table->foreign('id_pelaporan')->references('id_pelaporan')->on('input_laporan')->cascadeOnDelete();
    $table->foreign('id_kategori')->references('id_kategori')->on('kategori')->cascadeOnDelete();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
