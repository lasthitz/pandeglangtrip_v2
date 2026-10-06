<?php
namespace App\Models\Concerns;
use Illuminate\Support\Facades\Storage;
trait HasTravelImage {
    public function getImageUrlAttribute(): string {
        if ($this->image_path && Storage::disk('public')->exists($this->image_path)) return Storage::disk('public')->url($this->image_path);
        return asset('images/placeholders/'.($this instanceof \App\Models\TourPackage ? 'tour' : 'destination').'.svg');
    }
}