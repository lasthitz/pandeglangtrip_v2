<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ulasan_wisata', function (Blueprint $table) {

            $table->id('id_ulasan');

            $table->unsignedBigInteger('id_pemesanan');

            $table->unsignedTinyInteger('rating');

            $table->text('teks_ulasan');

            $table->enum('sentimen', [
                'positif',
                'netral',
                'negatif',
            ]);

            $table->timestamps();

            $table->softDeletes();

            $table->foreign('id_pemesanan')
                ->references('id')
                ->on('bookings')
                ->restrictOnDelete();

            $table->index(
                ['id_pemesanan', 'deleted_at'],
                'idx_ulasan_pemesanan_aktif'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasan_wisata');
    }
};
