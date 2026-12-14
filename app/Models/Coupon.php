<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    public const DISCOUNT_TYPES = ['PERCENT', 'FIXED'];
    public const APPLIES_TO = ['ALL', 'DESTINATION', 'TOUR'];

    protected $fillable = [
        'owner_id',
        'code',
        'title',
        'terms',
        'discount_type',
        'discount_value',
        'max_discount',
        'min_transaction',
        'payment_method',
        'applies_to',
        'quota',
        'claimed_count',
        'valid_from',
        'valid_until',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'decimal:2',
            'max_discount' => 'decimal:2',
            'min_transaction' => 'decimal:2',
            'quota' => 'integer',
            'claimed_count' => 'integer',
            'valid_from' => 'datetime',
            'valid_until' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'coupon_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'coupon_id');
    }

    public function scopeOwnedBy(Builder $query, int $ownerId): Builder
    {
        return $query->where('owner_id', $ownerId);
    }

    public function scopeActiveCatalog(Builder $query): Builder
    {
        $now = now();

        return $query->where('is_active', true)
            ->where('valid_from', '<=', $now)
            ->where('valid_until', '>=', $now);
    }

    public function remainingQuota(): int
    {
        return max(0, (int) $this->quota - (int) $this->claimed_count);
    }

    public function isClaimable(): bool
    {
        $now = now();

        return (bool) $this->is_active
            && $this->valid_from !== null
            && $this->valid_until !== null
            && $this->valid_from->lte($now)
            && $this->valid_until->gte($now)
            && $this->remainingQuota() > 0;
    }

    public function isNearlyOut(): bool
    {
        $remaining = $this->remainingQuota();

        return $remaining > 0 && ($remaining / max((int) $this->quota, 1)) <= 0.2;
    }
}
