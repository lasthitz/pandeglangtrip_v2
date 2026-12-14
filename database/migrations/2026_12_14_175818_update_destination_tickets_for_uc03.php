<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('destination_tickets', function (Blueprint $table) {

            // Mendukung penyimpanan Draft
            $table->text('description')->nullable()->change();
            $table->string('location', 255)->nullable()->change();
            $table->decimal('price', 12, 2)->nullable()->change();

            // Informasi tambahan destinasi
            $table->string('kategori', 100)
                ->nullable()
                ->after('name');

            $table->text('fasilitas')
                ->nullable()
                ->after('location');

            $table->text('ketentuan_umum')
                ->nullable()
                ->after('fasilitas');

            // Informasi tambahan tiket
            $table->text('ketentuan_tiket')
                ->nullable()
                ->after('price');

            // Media video destinasi
            $table->string('video_path', 255)
                ->nullable()
                ->after('image_path');

            // Status publikasi destinasi
            $table->string('status_publikasi', 30)
                ->default('Draft')
                ->after('is_active');

            // Mendukung Soft Delete
            $table->softDeletes();
        });

        // Mempertahankan status destinasi lama
        DB::table('destination_tickets')
            ->where('is_active', true)
            ->update([
                'status_publikasi' => 'Dipublikasikan'
            ]);

        DB::table('destination_tickets')
            ->where('is_active', false)
            ->update([
                'status_publikasi' => 'Nonaktif'
            ]);
    }

    public function down(): void
    {
        Schema::table('destination_tickets', function (Blueprint $table) {

            $table->dropColumn([
                'kategori',
                'fasilitas',
                'ketentuan_umum',
                'ketentuan_tiket',
                'video_path',
                'status_publikasi',
                'deleted_at'
            ]);
        });

        // Kolom nullable dipertahankan untuk menghindari
        // kegagalan rollback pada data Draft yang belum lengkap.
    }
};