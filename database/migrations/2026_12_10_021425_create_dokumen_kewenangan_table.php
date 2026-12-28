<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_kewenangan', function (Blueprint $table) {
            $table->id('id_dokumen');

            $table->unsignedBigInteger('id_pengelola')->unique();

            $table->string('foto_ktp', 255);
            $table->string('surat_kewenangan', 255);
            $table->timestamp('diunggah_pada');

            $table->foreign('id_pengelola')
                ->references('id_pengelola')
                ->on('pengelola')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_kewenangan');
    }
};