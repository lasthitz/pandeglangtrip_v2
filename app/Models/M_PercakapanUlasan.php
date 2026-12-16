<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class M_PercakapanUlasan extends Model
{
    use SoftDeletes;

    protected $table = 'percakapan_ulasan';

    protected $primaryKey = 'id_pesan';

    protected $fillable = [
        'id_ulasan',
        'id_pesan_induk',
        'id_wisatawan',
        'id_pengelola',
        'teks_pesan',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    // =====================================================
    // RELASI DATABASE
    // =====================================================

    public function ulasan()
    {
        return $this->belongsTo(
            M_UlasanWisata::class,
            'id_ulasan',
            'id_ulasan'
        )->withTrashed();
    }

    public function wisatawan()
    {
        return $this->belongsTo(
            User::class,
            'id_wisatawan',
            'id'
        );
    }

    public function pengelola()
    {
        return $this->belongsTo(
            M_Pengelola::class,
            'id_pengelola',
            'id_pengelola'
        );
    }

    public function pesanInduk()
    {
        return $this->belongsTo(
            self::class,
            'id_pesan_induk',
            'id_pesan'
        )->withTrashed();
    }

    public function balasan()
    {
        return $this->hasMany(
            self::class,
            'id_pesan_induk',
            'id_pesan'
        );
    }

    // =====================================================
    // PENGELOLAAN PERCAKAPAN
    // =====================================================

    public static function getPercakapan($idUlasan)
    {
        return static::withTrashed()
            ->where('id_ulasan', $idUlasan)
            ->with(['wisatawan', 'pengelola'])
            ->orderBy('created_at')
            ->orderBy('id_pesan')
            ->get();
    }

    public static function getById($idPesan)
    {
        return static::findOrFail($idPesan);
    }

    public static function getHistori($idUlasan)
    {
        return static::getPercakapan($idUlasan);
    }

    public static function adaTanggapanPengelola($idUlasan): bool
    {
        return static::where('id_ulasan', $idUlasan)
            ->whereNotNull('id_pengelola')
            ->exists();
    }

    // =====================================================
    // KETERKAITAN DAN PENGHAPUSAN DATA
    // =====================================================

    public function getKeterkaitanData(): array
    {
        return [
            'memiliki_balasan' => $this->balasan()
                ->withTrashed()
                ->exists(),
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
