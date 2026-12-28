<?php

namespace Modules\Public\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\DestinationTicket;
use App\Models\M_UlasanWisata;
use App\Models\TourPackage;
use App\Models\User;

class HomeController extends Controller
{
    public function __invoke()
    {
        $ratingAktif = M_UlasanWisata::query()
            ->join('bookings', 'bookings.id', '=', 'ulasan_wisata.id_pemesanan')
            ->where('bookings.bookable_type', 'destination')
            ->whereColumn('bookings.bookable_id', 'destination_tickets.id')
            ->selectRaw('AVG(ulasan_wisata.rating)');

        return view('public::index', [
            'destinations' => DestinationTicket::active()
                ->addSelect(['reviews_avg_rating' => $ratingAktif])
                ->withSum(['schedules as available_quota' => fn ($q) => $q->available()], 'remaining_quota')
                ->latest()
                ->take(3)
                ->get(),
            'tours' => TourPackage::active()
                ->withSum(['schedules as available_quota' => fn ($q) => $q->available()], 'remaining_quota')
                ->withAvg('reviews', 'rating')
                ->latest()
                ->take(3)
                ->get(),
            'coupons' => Coupon::activeCatalog()
                ->orderByRaw('CASE WHEN quota > claimed_count THEN 0 ELSE 1 END')
                ->orderBy('valid_until')
                ->take(6)
                ->get(),
            'activeUser' => auth()->check() ? User::with('claimedCoupon')->find(auth()->id()) : null,
        ]);
    }
}
