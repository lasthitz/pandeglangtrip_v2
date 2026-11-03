<?php

namespace App\Models\Concerns;

use App\Models\TourPackage;
use Illuminate\Support\Facades\Storage;

trait HasTravelImage
{
    public function getImageUrlAttribute(): string
    {
        if ($this->image_path && preg_match('/\Aimages\/photos\/[a-z0-9-]+\.webp\z/', $this->image_path)
            && is_file(public_path($this->image_path))) {
            return asset($this->image_path);
        }

        if ($this->image_path && Storage::disk('public')->exists($this->image_path)) {
            return asset('storage/'.$this->image_path);
        }

        return asset('images/placeholders/'.($this instanceof TourPackage ? 'tour' : 'destination').'.svg');
    }
}
