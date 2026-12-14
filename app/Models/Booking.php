<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
    'booking_code',
    'user_id',
    'bookable_type',
    'bookable_id',
    'schedule_type',
    'schedule_id',
    'quantity',

    // Integrasi UC-04
    'jumlah_dewasa',
    'jumlah_anak',

    'total_price',
    'status',
];

  protected function casts(): array
{
    return [
        'total_price' => 'decimal:2',
        'quantity' => 'integer',

        // Integrasi UC-04
        'jumlah_dewasa' => 'integer',
        'jumlah_anak' => 'integer',
    ];
}

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bookable()
    {
        return $this->morphTo();
    }

    public function schedule()
    {
        return $this->morphTo();
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function scopeForOwner(Builder $query, int $ownerId): Builder
    {
        return $query->whereHasMorph('bookable', [DestinationTicket::class, TourPackage::class], fn (Builder $product) => $product->where('owner_id', $ownerId));
    }
}
