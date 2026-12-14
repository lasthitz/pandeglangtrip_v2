<?php

namespace Database\Seeders;

use App\Models\DestinationTicket;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'wisatawan@example.com'], ['name' => 'Sari Wisatawan', 'password' => 'password', 'role' => 'wisatawan', 'phone' => '081234567890']);
        $owner = User::updateOrCreate(['email' => 'pengelola@example.com'], ['name' => 'Raka Pengelola', 'password' => 'password', 'role' => 'pengelola', 'phone' => '081298765432']);
        $owner->pengelolaProfile()->updateOrCreate(['user_id' => $owner->id], ['business_name' => 'Pandeglang Local Adventures', 'phone' => '081298765432', 'address' => 'Pandeglang, Banten', 'description' => 'Pengalaman alam dan budaya bersama masyarakat lokal.']);
        foreach ([
            ['name' => 'Pantai Carita', 'location' => 'Carita, Pandeglang', 'category' => 'Pantai', 'features' => 'berenang snorkeling keluarga pasir pantai matahari terbenam', 'price' => 25000, 'description' => 'Nikmati pasir hangat, angin laut, dan panorama Selat Sunda. Tempat sempurna untuk bersantai bersama keluarga.'],
            ['name' => 'Curug Putri', 'location' => 'Mandalawangi, Pandeglang', 'category' => 'Alam', 'features' => 'air terjun trekking fotografi petualangan alam', 'price' => 35000, 'description' => 'Jelajahi jalur hijau menuju air terjun dan tebing alami yang memukau. Rasakan segarnya alam Pandeglang.'],
        ] as $data) {
            $product = DestinationTicket::updateOrCreate(['owner_id' => $owner->id, 'name' => $data['name']], $data + ['is_active' => true]);
            foreach ([1, 3, 7, 14] as $days) {
                $product->schedules()->updateOrCreate(['visit_date' => today()->addDays($days)->toDateString()], ['open_time' => '08:00', 'close_time' => '17:00', 'quota' => 100, 'remaining_quota' => 100, 'is_active' => true]);
            }
        }
        foreach ([
            ['name' => 'Ujung Kulon Explorer', 'description' => 'Petualangan menyusuri pesisir dan hutan bersama pemandu lokal. Perjalanan untuk pecinta alam dan suasana tenang.', 'price' => 750000, 'duration' => '2 hari 1 malam', 'guide_name' => 'Asep', 'itinerary' => "Hari 1: keberangkatan, perjalanan pesisir, makan siang, dan bermalam.\nHari 2: jelajah alam bersama pemandu, makan siang, lalu kembali."],
            ['name' => 'Pesona Pandeglang', 'description' => 'Sehari penuh menemukan pantai, kuliner, dan cerita masyarakat Pandeglang. Cocok untuk perjalanan singkat yang berkesan.', 'price' => 325000, 'duration' => '1 hari', 'guide_name' => 'Dewi', 'itinerary' => "08.00: bertemu pemandu.\n09.00: jelajah pantai.\n12.00: makan siang lokal.\n14.00: wisata budaya.\n17.00: kembali."],
        ] as $data) {
            $product = TourPackage::updateOrCreate(['owner_id' => $owner->id, 'name' => $data['name']], $data + ['is_active' => true]);
            foreach ([2, 5, 10, 20] as $days) {
                $product->schedules()->updateOrCreate(['start_date' => today()->addDays($days)->toDateString()], ['end_date' => today()->addDays($days + ($data['price'] == 750000 ? 1 : 0))->toDateString(), 'departure_time' => '07:00', 'quota' => 20, 'remaining_quota' => 20, 'is_active' => true]);
            }
        }

        $this->call([
            TravelImageSeeder::class,
            CouponSeeder::class,
        ]);
    }
}
