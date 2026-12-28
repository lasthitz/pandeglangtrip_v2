<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_MediaUlasan extends Model
{
    protected $table = 'media_ulasan';

    protected $primaryKey = 'id_media';

    public $timestamps = false;

    protected $fillable = [
        'id_ulasan',
        'jenis_media',
        'lokasi_berkas',
    ];

    const JENIS_FOTO = 'foto';
    const JENIS_VIDEO = 'video';

    // =====================================================
    // RELASI DATABASE
    // =====================================================

    public function ulasan()
    {
        return $this->belongsTo(
            M_UlasanWisata::class,
            'id_ulasan',
            'id_ulasan'
        );
    }

    // =====================================================
    // PENGELOLAAN MEDIA ULASAN
    // =====================================================

    public static function getByUlasan($idUlasan)
    {
        return static::where(
            'id_ulasan',
            $idUlasan
        )
            ->orderBy('id_media')
            ->get();
    }

    public static function hapusMedia($idMedia)
    {
        $media = static::findOrFail($idMedia);

        return $media->delete();
    }
}
