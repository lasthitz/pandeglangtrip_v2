<?php

namespace Modules\Public\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DestinationTicket;
use App\Models\TourPackage;
use App\Models\M_UlasanWisata;

class HomeController extends Controller
{
    public function __invoke()
    {
        // =================================================
        // UC-05 — RATING AKTIF DESTINASI WISATA
        // =================================================

        $ratingAktif = M_UlasanWisata::query()
            ->join(
                'bookings',
                'bookings.id',
                '=',
                'ulasan_wisata.id_pemesanan'
            )
            ->where('bookings.bookable_type', 'destination')
            ->whereColumn(
                'bookings.bookable_id',
                'destination_tickets.id'
            )
            ->selectRaw('AVG(ulasan_wisata.rating)');

        return view('public::index', [

            'destinations' => DestinationTicket::active()
                ->addSelect([
                    'reviews_avg_rating' => $ratingAktif
                ])
                ->withSum([
                    'schedules as available_quota' =>
                        fn ($q) => $q->available()
                ], 'remaining_quota')
                ->latest()
                ->take(3)
                ->get(),

            // Paket wisata bawaan kelompok tetap dipertahankan.
            'tours' => TourPackage::active()->withSum(['schedules as available_quota' => fn ($q) => $q->available()], 'remaining_quota')->withAvg('reviews', 'rating')->latest()->take(3)->get(),

        ]);
    }
}
