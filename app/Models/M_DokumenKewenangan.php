<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_DokumenKewenangan extends Model
{
    protected $table = 'dokumen_kewenangan';

    protected $primaryKey = 'id_dokumen';

    public $timestamps = false;

    protected $fillable = [
        'id_pengelola',
        'foto_ktp',
        'surat_kewenangan',
        'diunggah_pada',
    ];

    protected $casts = [
        'diunggah_pada' => 'datetime',
    ];

    // Menyimpan dokumen kewenangan
    public static function simpanDokumen(array $data): self
    {
        return self::create($data);
    }

    // Relasi dengan pengelola
    public function pengelola()
    {
        return $this->belongsTo(
            M_Pengelola::class,
            'id_pengelola',
            'id_pengelola'
        );
    }
}
