<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_ulasan', function (Blueprint $table) {

            $table->id('id_media');

            $table->unsignedBigInteger('id_ulasan');

            $table->enum('jenis_media', [
                'foto',
                'video',
            ]);

            $table->string('lokasi_berkas', 255);

            $table->foreign('id_ulasan')
                ->references('id_ulasan')
                ->on('ulasan_wisata')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_ulasan');
    }
};
