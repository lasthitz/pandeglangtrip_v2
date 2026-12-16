
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('percakapan_ulasan', function (Blueprint $table) {

            $table->id('id_pesan');

            $table->unsignedBigInteger('id_ulasan');

            $table->unsignedBigInteger('id_pesan_induk')
                ->nullable();

            $table->unsignedBigInteger('id_wisatawan')
                ->nullable();

            $table->unsignedBigInteger('id_pengelola')
                ->nullable();

            $table->text('teks_pesan');

            $table->timestamps();

            $table->softDeletes();

            $table->foreign('id_ulasan')
                ->references('id_ulasan')
                ->on('ulasan_wisata')
                ->restrictOnDelete();

            $table->foreign('id_pesan_induk')
                ->references('id_pesan')
                ->on('percakapan_ulasan')
                ->restrictOnDelete();

            $table->foreign('id_wisatawan')
                ->references('id')
                ->on('users')
                ->restrictOnDelete();

            $table->foreign('id_pengelola')
                ->references('id_pengelola')
                ->on('pengelola')
                ->restrictOnDelete();

            $table->index(
                ['id_ulasan', 'created_at'],
                'idx_percakapan_ulasan'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('percakapan_ulasan');
    }
};
