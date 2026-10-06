<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengelolaProfile extends Model
{
    protected $fillable = ['user_id', 'business_name', 'phone', 'address', 'description'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
