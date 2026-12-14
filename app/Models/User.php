<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'coupon_id',
        'coupon_status',
        'coupon_claimed_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'coupon_claimed_at' => 'datetime',
        ];
    }

    public function destinationTickets()
    {
        return $this->hasMany(DestinationTicket::class, 'owner_id');
    }

    public function tourPackages()
    {
        return $this->hasMany(TourPackage::class, 'owner_id');
    }

    public function pengelolaProfile()
    {
        return $this->hasOne(PengelolaProfile::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function claimedCoupon()
    {
        return $this->belongsTo(Coupon::class, 'coupon_id');
    }

    public function coupons()
    {
        return $this->hasMany(Coupon::class, 'owner_id');
    }

    public function isWisatawan(): bool
    {
        return $this->role === 'wisatawan';
    }

    public function isPengelola(): bool
    {
        return $this->role === 'pengelola';
    }
}
