<?php

namespace Modules\Pengelola\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\DestinationTicket;
use App\Models\TourPackage;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $owner = $request->user()->id;
        $bookings = Booking::forOwner($owner);

        return view('pengelola::dashboard', [
            'destinationCount' => DestinationTicket::ownedBy($owner)->count(), 'tourCount' => TourPackage::ownedBy($owner)->count(),
            'bookingCount' => (clone $bookings)->count(), 'revenue' => (clone $bookings)->where('status', 'PAID')->sum('total_price'),
            'recent' => (clone $bookings)->with(['user', 'bookable', 'payment'])->latest()->take(5)->get(),
        ]);
    }
}
