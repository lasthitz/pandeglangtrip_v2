<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class M_JadwalTiket extends Model
{
    use SoftDeletes;

    protected $table = 'jadwal_tiket';

    protected $primaryKey = 'id_jadwal';

    public const HARI_OPERASIONAL = [
        'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu',
        'Minggu',
    ];

    
protected $fillable = [
    'id_tiket_destinasi',
    'hari_operasional',
    'tanggal_mulai',
    'tanggal_berakhir',
    'jam_buka',
    'jam_tutup',
    'kuota_dewasa',
    'kuota_anak',
];

protected function casts(): array
{
    return [
        'tanggal_mulai' => 'date',
        'tanggal_berakhir' => 'date',
        'kuota_dewasa' => 'integer',
        'kuota_anak' => 'integer',
        'deleted_at' => 'datetime',
    ];
}


    // Relasi dengan tiket destinasi UC-03
    public function tiketDestinasi()
    {
        return $this->belongsTo(
            DestinationTicket::class,
            'id_tiket_destinasi',
            'id'
        );
    }

        // Relasi jadwal mingguan dengan jadwal kunjungan
    public function jadwalKunjungan()
    {
        return $this->hasMany(
            DestinationTicketSchedule::class,
            'id_jadwal',
            'id_jadwal'
        );
    }

    // Mengambil daftar jadwal berdasarkan destinasi
    public static function getDaftarByTiketDestinasi(
        int $idTiketDestinasi
    ) {
        return static::where(
            'id_tiket_destinasi',
            $idTiketDestinasi
        )
            ->orderByRaw(
                "FIELD(hari_operasional,
                'Senin', 'Selasa', 'Rabu',
                'Kamis', 'Jumat', 'Sabtu', 'Minggu')"
            )
            ->get();
    }

    // Mengambil jadwal berdasarkan hari operasional
    public static function getJadwalByHari(
        int $idTiketDestinasi,
        string $hari
    ) {
        return static::where(
            'id_tiket_destinasi',
            $idTiketDestinasi
        )
            ->where('hari_operasional', $hari)
            ->first();
    }

    // Menyimpan jadwal untuk setiap hari operasional
    public static function createJadwalPerHari(array $data)
    {
        return static::create($data);
    }

    // Mengambil detail jadwal
    public static function getDetailById(int $idJadwal)
    {
        return static::with('tiketDestinasi')
            ->findOrFail($idJadwal);
    }

    // Menghitung total kuota harian
    public function getTotalKuotaAttribute(): int
    {
        return $this->kuota_dewasa
            + $this->kuota_anak;
    }

    // Penghapusan permanen
    public function hardDelete(): bool
    {
        return (bool) $this->forceDelete();
    }

    // Penghapusan dengan mempertahankan data
    public function softDelete(): bool
    {
        return (bool) $this->delete();
    }
}
