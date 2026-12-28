<?php

namespace App\Models;

use App\Models\Concerns\HasTravelImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DestinationTicket extends Model
{
   use HasTravelImage {
    getImageUrlAttribute as private getLegacyImageUrlAttribute;
}

use SoftDeletes;

    // Status publikasi destinasi
    public const STATUS_DRAFT = 'Draft';
    public const STATUS_DIPUBLIKASIKAN = 'Dipublikasikan';
    public const STATUS_NONAKTIF = 'Nonaktif';

    protected $fillable = [
        'owner_id',
        'name',
        'kategori',
        'description',
        'location',
        'category',
        'features',
        'fasilitas',
        'ketentuan_umum',
        'price',
        'ketentuan_tiket',
        'image_path',
        'video_path',
        'is_active',
        'status_publikasi',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
            'deleted_at' => 'datetime',
        ];
    }

    // Relasi pemilik destinasi
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    // Relasi jadwal tiket
    public function schedules()
    
    {
        return $this->hasMany(
            DestinationTicketSchedule::class,
            'destination_ticket_id'
        );
    }

        // Relasi jadwal operasional mingguan UC-04
    public function jadwalTiket()
    {
        return $this->hasMany(
            M_JadwalTiket::class,
            'id_tiket_destinasi',
            'id'
        );
    }

    // Relasi pemesanan
    public function bookings()
    {
        return $this->morphMany(
            Booking::class,
            'bookable'
        );
    }

    // Relasi ulasan
    public function reviews()
    {
        return $this->morphMany(
            Review::class,
            'reviewable'
        );
    }

    // Menyaring tiket aktif
    public function scopeActive($query)
    {
    return $query
        ->where('is_active', true)
        ->where(
            'status_publikasi',
            self::STATUS_DIPUBLIKASIKAN
        );
    }

    // Menyaring destinasi berdasarkan pemilik
    public function scopeOwnedBy($query, int $ownerId)
    {
        return $query->where('owner_id', $ownerId);
    }

    // Menyaring destinasi berstatus Draft
    public function scopeDraft($query)
    {
        return $query->where(
            'status_publikasi',
            self::STATUS_DRAFT
        );
    }

    // Menyaring destinasi yang dipublikasikan
    public function scopePublished($query)
    {
        return $query->where(
            'status_publikasi',
            self::STATUS_DIPUBLIKASIKAN
        );
    }

    // Menyaring destinasi berstatus Nonaktif
    public function scopeInactive($query)
    {
        return $query->where(
            'status_publikasi',
            self::STATUS_NONAKTIF
        );
    }

    // Memeriksa status Draft
    public function isDraft(): bool
    {
        return $this->status_publikasi === self::STATUS_DRAFT;
    }

    // Memeriksa status publikasi
    public function isPublished(): bool
    {
        return $this->status_publikasi === self::STATUS_DIPUBLIKASIKAN;
    }

    // Memeriksa status Nonaktif
    public function isInactive(): bool
    {
        return $this->status_publikasi === self::STATUS_NONAKTIF;
    }

    public function isAvailableToPublic(): bool
{
    return !$this->trashed()
        && $this->is_active
        && $this->isPublished();
}
    // Menghasilkan URL foto destinasi
    public function getImageUrlAttribute(): string
    {
        if (
            filled($this->image_path)
            && str_starts_with(
                $this->image_path,
                'uc03-media/foto/'
            )
        ) {
            return route('tiket-destinasi.media', [
                'idTiket' => $this->id,
                'jenis' => 'foto',
            ]);
        }

        return $this->getLegacyImageUrlAttribute();
    }

    // Menghasilkan URL video destinasi
    public function getVideoUrlAttribute(): ?string
    {
        if (blank($this->video_path)) {
            return null;
        }

        if (
            str_starts_with(
                $this->video_path,
                'uc03-media/video/'
            )
        ) {
            return route('tiket-destinasi.media', [
                'idTiket' => $this->id,
                'jenis' => 'video',
            ]);
        }

        return asset('storage/' . $this->video_path);
    }
}