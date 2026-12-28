<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ulasan_wisata', function (Blueprint $table) {

            $table->enum('sentimen', [
                'positif',
                'netral',
                'negatif',
            ])->nullable()->change();

        });
    }

    public function down(): void
    {
        if (DB::table('ulasan_wisata')->whereNull('sentimen')->exists()) {
            throw new \RuntimeException(
                'Rollback tidak dapat dilakukan karena masih terdapat ulasan yang belum dianalisis.'
            );
        }

        Schema::table('ulasan_wisata', function (Blueprint $table) {

            $table->enum('sentimen', [
                'positif',
                'netral',
                'negatif',
            ])->nullable(false)->change();

        });
    }
};
