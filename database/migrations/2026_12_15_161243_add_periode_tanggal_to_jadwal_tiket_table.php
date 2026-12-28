<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_tiket', function (Blueprint $table) {

            $table->date('tanggal_mulai')
                ->nullable()
                ->after('hari_operasional');

            $table->date('tanggal_berakhir')
                ->nullable()
                ->after('tanggal_mulai');
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_tiket', function (Blueprint $table) {

            $table->dropColumn([
                'tanggal_mulai',
                'tanggal_berakhir',
            ]);
        });
    }
};