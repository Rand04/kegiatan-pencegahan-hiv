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
        Schema::create('kriteria', function (Blueprint $table) {
        $table->id();
        $table->string('kode_kriteria'); // contoh: C1, C2, C3
        $table->string('nama_kriteria'); // contoh: Frekuensi Kegiatan
        $table->enum('tipe', ['benefit', 'cost'])->default('benefit');
        $table->text('keterangan')->nullable();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kriteria');
    }
};
