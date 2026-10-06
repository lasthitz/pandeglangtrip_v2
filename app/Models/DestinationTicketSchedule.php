<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DestinationTicketSchedule extends Model
{
    protected $fillable = ['destination_ticket_id', 'visit_date', 'open_time', 'close_time', 'quota', 'remaining_quota', 'is_active'];

    protected function casts(): array
    {
        return ['visit_date' => 'date', 'quota' => 'integer', 'remaining_quota' => 'integer', 'is_active' => 'boolean'];
    }

    public function product()
    {
        return $this->belongsTo(DestinationTicket::class, 'destination_ticket_id');
    }

    public function destinationTicket()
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
            $q->whereDate('visit_date', '>', today())->orWhere(function ($q) {
                $q->whereDate('visit_date', today())->where('close_time', '>', now()->format('H:i:s'));
            });
        });
    }

    public function getLabelAttribute(): string
    {
        return $this->visit_date->format('d M Y').' · '.substr($this->open_time, 0, 5).'–'.substr($this->close_time, 0, 5);
    }

    public function isBookable(): bool
    {
        return static::available()->whereKey($this->id)->exists();
    }
}
