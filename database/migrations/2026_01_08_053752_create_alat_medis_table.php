<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('alat_medis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_alat');
            $table->string('merk');
            $table->year('tahun');
            $table->string('kondisi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alat_medis');
    }
};
