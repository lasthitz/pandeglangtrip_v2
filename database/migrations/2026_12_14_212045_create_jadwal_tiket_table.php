
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_tiket', function (Blueprint $table) {

            $table->id('id_jadwal');

            $table->foreignId('id_tiket_destinasi')
                ->constrained('destination_tickets')
                ->cascadeOnDelete();

            $table->enum('hari_operasional', [
                'Senin',
                'Selasa',
                'Rabu',
                'Kamis',
                'Jumat',
                'Sabtu',
                'Minggu',
            ]);

            $table->time('jam_buka');
            $table->time('jam_tutup');

            $table->unsignedInteger('kuota_dewasa');
            $table->unsignedInteger('kuota_anak');

            $table->timestamps();
            $table->softDeletes();

            $table->index(
                ['id_tiket_destinasi', 'hari_operasional'],
                'idx_jadwal_destinasi_hari'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_tiket');
    }
};
