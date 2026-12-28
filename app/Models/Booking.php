<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'user_id',
        'coupon_id',
        'bookable_type',
        'bookable_id',
        'schedule_type',
        'schedule_id',
        'quantity',
        'jumlah_dewasa',
        'jumlah_anak',
        'subtotal_price',
        'discount_amount',
        'total_price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'subtotal_price' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_price' => 'decimal:2',
            'quantity' => 'integer',
            'jumlah_dewasa' => 'integer',
            'jumlah_anak' => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class, 'coupon_id');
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

    public function canBeCancelled(): bool
    {
        return $this->status === 'PENDING';
    }

    public function scopeForOwner(Builder $query, int $ownerId): Builder
    {
        return $query->whereHasMorph('bookable', [DestinationTicket::class, TourPackage::class], fn (Builder $product) => $product->where('owner_id', $ownerId));
    }
}
