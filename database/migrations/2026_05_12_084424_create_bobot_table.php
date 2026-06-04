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
        Schema::create('bobot', function (Blueprint $table) {
        $table->id();
        $table->foreignId('kriteria_id')->constrained('kriteria')->onDelete('cascade');
        $table->decimal('bobot', 5, 2); // contoh: 0.30, 0.40
        $table->year('tahun');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bobot');
    }
};
