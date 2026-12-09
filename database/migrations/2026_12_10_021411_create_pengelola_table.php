<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengelola', function (Blueprint $table) {
            $table->id('id_pengelola');
            $table->string('nama_lengkap', 150);
            $table->string('email', 150)->unique();
            $table->string('no_wa_utama', 20);
            $table->string('no_kontak_alternatif', 20);
            $table->text('alamat_domisili');
            $table->string('foto_profil', 255);
            $table->boolean('persetujuan_ketentuan');
            $table->timestamp('waktu_persetujuan');
            $table->string('status_akun', 30);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengelola');
    }
};