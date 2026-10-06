<?php

namespace App\Models;

use App\Models\Concerns\HasTravelImage;
use Illuminate\Database\Eloquent\Model;

class TourPackage extends Model
{
    use HasTravelImage;

    protected $fillable = ['owner_id', 'name', 'description', 'price', 'duration', 'guide_name', 'itinerary', 'image_path', 'is_active'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2', 'is_active' => 'boolean'];
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function schedules()
    {
        return $this->hasMany(TourSchedule::class, 'tour_package_id');
    }

    public function bookings()
    {
        return $this->morphMany(Booking::class, 'bookable');
    }

    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOwnedBy($query, int $ownerId)
    {
        return $query->where('owner_id', $ownerId);
    }
}
