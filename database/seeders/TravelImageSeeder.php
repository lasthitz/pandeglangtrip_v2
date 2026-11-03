<?php

namespace Database\Seeders;

use App\Models\DestinationTicket;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Database\Seeder;

class TravelImageSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::where('email', 'pengelola@example.com')->where('role', 'pengelola')->first();
        if (! $owner) {
            return;
        }

        $products = [
            [DestinationTicket::class, 'Pantai Carita', 'pantai-carita.webp'],
            [DestinationTicket::class, 'Curug Putri', 'curug-putri.webp'],
            [TourPackage::class, 'Ujung Kulon Explorer', 'ujung-kulon.webp'],
            [TourPackage::class, 'Pesona Pandeglang', 'pesona-pandeglang.webp'],
        ];

        foreach ($products as [$model, $name, $file]) {
            $model::ownedBy($owner->id)->where('name', $name)
                ->where(function ($query) {
                    $query->whereNull('image_path')->orWhere('image_path', 'like', 'images/photos/%');
                })
                ->update(['image_path' => 'images/photos/'.$file]);
        }
    }
}
