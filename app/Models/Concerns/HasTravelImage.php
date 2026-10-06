<?php

namespace App\Models\Concerns;

use App\Models\TourPackage;
use Illuminate\Support\Facades\Storage;

trait HasTravelImage
{
    public function getImageUrlAttribute(): string
    {
        if ($this->image_path && Storage::disk('public')->exists($this->image_path)) {
            return asset('storage/'.$this->image_path);
        }

        return asset('images/placeholders/'.($this instanceof TourPackage ? 'tour' : 'destination').'.svg');
    }
}
