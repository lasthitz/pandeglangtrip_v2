<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class M_UlasanWisata extends Model
{
    use SoftDeletes;

    protected $table = 'ulasan_wisata';

    protected $primaryKey = 'id_ulasan';

    protected $fillable = [
        'id_pemesanan',
        'rating',
        'teks_ulasan',
        'sentimen',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    const SENTIMEN_POSITIF = 'positif';
    const SENTIMEN_NETRAL = 'netral';
    const SENTIMEN_NEGATIF = 'negatif';

    // =====================================================
    // RELASI DATABASE
    // =====================================================

    public function pemesanan()
    {
        return $this->belongsTo(
            Booking::class,
            'id_pemesanan',
            'id'
        );
    }

    public function media()
    {
        return $this->hasMany(
            M_MediaUlasan::class,
            'id_ulasan',
            'id_ulasan'
        );
    }

    public function percakapan()
    {
        return $this->hasMany(
            M_PercakapanUlasan::class,
            'id_ulasan',
            'id_ulasan'
        );
    }

    // =====================================================
    // PENGELOLAAN DATA ULASAN
    // =====================================================

    public static function getById($idUlasan)
    {
        return static::findOrFail($idUlasan);
    }

    public static function getAktifByPemesanan($idPemesanan)
    {
        return static::where(
            'id_pemesanan',
            $idPemesanan
        )->first();
    }

    public static function getAktifByDestinasi($idTiketDestinasi)
    {
        return static::whereHas('pemesanan', function ($query) use ($idTiketDestinasi) {
            $query->where('bookable_type', 'destination')
                ->where('bookable_id', $idTiketDestinasi);
        })
            ->latest('created_at')
            ->get();
    }

    public static function getHistoriByPemesanan($idPemesanan)
    {
        return static::onlyTrashed()
            ->where('id_pemesanan', $idPemesanan)
            ->latest('deleted_at')
            ->get();
    }

    public static function getHistoriByDestinasi($idTiketDestinasi)
    {
        return static::onlyTrashed()
            ->whereHas('pemesanan', function ($query) use ($idTiketDestinasi) {
                $query->where('bookable_type', 'destination')
                    ->where('bookable_id', $idTiketDestinasi);
            })
            ->latest('deleted_at')
            ->get();
    }

    // =====================================================
    // STATISTIK ULASAN AKTIF
    // =====================================================

    public static function getStatistikAktif($idTiketDestinasi)
    {
        $ulasan = static::getAktifByDestinasi(
            $idTiketDestinasi
        );

        return [
            'total_ulasan' => $ulasan->count(),

            'rata_rata_rating' => round(
                $ulasan->avg('rating') ?? 0,
                2
            ),

            'rating_1' => $ulasan->where('rating', 1)->count(),
            'rating_2' => $ulasan->where('rating', 2)->count(),
            'rating_3' => $ulasan->where('rating', 3)->count(),
            'rating_4' => $ulasan->where('rating', 4)->count(),
            'rating_5' => $ulasan->where('rating', 5)->count(),

            'positif' => $ulasan->where(
                'sentimen',
                self::SENTIMEN_POSITIF
            )->count(),

            'netral' => $ulasan->where(
                'sentimen',
                self::SENTIMEN_NETRAL
            )->count(),

            'negatif' => $ulasan->where(
                'sentimen',
                self::SENTIMEN_NEGATIF
            )->count(),
        ];
    }

    // =====================================================
    // KETERKAITAN DAN PENGHAPUSAN DATA
    // =====================================================

    public function getKeterkaitanData(): array
    {
        return [
            'memiliki_percakapan' => $this->percakapan()
                ->withTrashed()
                ->exists(),

            'memiliki_media' => $this->media()->exists(),
        ];
    }

    public function hardDelete()
    {
        return $this->forceDelete();
    }

    public function softDelete()
    {
        return $this->delete();
    }
}
