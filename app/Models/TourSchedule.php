<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourSchedule extends Model
{
    protected $fillable = ['tour_package_id', 'start_date', 'end_date', 'departure_time', 'quota', 'remaining_quota', 'is_active'];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'quota' => 'integer', 'remaining_quota' => 'integer', 'is_active' => 'boolean', 'end_date' => 'date'];
    }

    public function product()
    {
        return $this->belongsTo(TourPackage::class, 'tour_package_id');
    }

    public function tourPackage()
    {
        return $this->product();
    }

    public function bookings()
    {
        return $this->morphMany(Booking::class, 'schedule');
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_active', true)->where('remaining_quota', '>', 0)->where(function ($q) {
            $q->whereDate('start_date', '>', today())->orWhere(function ($q) {
                $q->whereDate('start_date', today())->where('departure_time', '>', now()->format('H:i:s'));
            });
        });
    }

    public function getLabelAttribute(): string
    {
        return $this->start_date->format('d M Y').' · '.substr($this->departure_time, 0, 5);
    }

    public function isBookable(): bool
    {
        return static::available()->whereKey($this->id)->exists();
    }
}
