
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Integrasi jadwal operasional dengan jadwal kunjungan
        Schema::table('destination_ticket_schedules', function (Blueprint $table) {

            $table->foreignId('id_jadwal')
                ->nullable()
                ->after('destination_ticket_id')
                ->constrained('jadwal_tiket', 'id_jadwal')
                ->restrictOnDelete();

            $table->unsignedInteger('kuota_dewasa')
                ->nullable()
                ->after('remaining_quota');

            $table->unsignedInteger('kuota_anak')
                ->nullable()
                ->after('kuota_dewasa');

            $table->unsignedInteger('sisa_kuota_dewasa')
                ->nullable()
                ->after('kuota_anak');

            $table->unsignedInteger('sisa_kuota_anak')
                ->nullable()
                ->after('sisa_kuota_dewasa');

            $table->unique(
                ['id_jadwal', 'visit_date'],
                'uq_jadwal_tanggal_kunjungan'
            );
        });

        // Mendukung pemesanan tiket dewasa dan anak
        Schema::table('bookings', function (Blueprint $table) {

            $table->unsignedInteger('jumlah_dewasa')
                ->nullable()
                ->after('quantity');

            $table->unsignedInteger('jumlah_anak')
                ->nullable()
                ->after('jumlah_dewasa');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            $table->dropColumn([
                'jumlah_dewasa',
                'jumlah_anak',
            ]);
        });

        Schema::table('destination_ticket_schedules', function (Blueprint $table) {

            $table->dropForeign(['id_jadwal']);

            $table->dropUnique(
                'uq_jadwal_tanggal_kunjungan'
            );

            $table->dropColumn([
                'id_jadwal',
                'kuota_dewasa',
                'kuota_anak',
                'sisa_kuota_dewasa',
                'sisa_kuota_anak',
            ]);
        });
    }
};
