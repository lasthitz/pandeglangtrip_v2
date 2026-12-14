<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_Pengelola extends Model
{
    protected $table = 'pengelola';

    protected $primaryKey = 'id_pengelola';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'email',
        'password',
        'no_wa_utama',
        'no_kontak_alternatif',
        'alamat_domisili',
        'foto_profil',
        'persetujuan_ketentuan',
        'waktu_persetujuan',
        'status_akun',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'persetujuan_ketentuan' => 'boolean',
        'waktu_persetujuan' => 'datetime',
    ];

    // Memeriksa apakah email sudah terdaftar
    public static function periksaEmailTerdaftar(string $email): bool
    {
        return self::where('email', $email)->exists();
    }

    // Menyimpan data pengelola
    public static function simpanPengelola(array $data): self
    {
        return self::create($data);
    }

    // Mencari pengelola berdasarkan email
    public static function cariPengelolaByEmail(string $email): ?self
    {
        return self::where('email', $email)->first();
    }

    // Relasi dengan dokumen kewenangan
    public function dokumenKewenangan()
    {
        return $this->hasOne(
            M_DokumenKewenangan::class,
            'id_pengelola',
            'id_pengelola'
        );
    }

    // Relasi dengan akun autentikasi pengguna (UC-02)
    public function user()
    {
        return $this->belongsTo(
            User::class,
            'user_id',
            'id'
        );
    }
}
