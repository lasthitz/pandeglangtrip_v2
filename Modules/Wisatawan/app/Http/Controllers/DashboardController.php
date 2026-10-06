<?php

namespace Modules\Wisatawan\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $bookings = $request->user()->bookings();

        return view('wisatawan::dashboard', [
            'total' => (clone $bookings)->count(), 'paid' => (clone $bookings)->where('status', 'PAID')->count(),
            'pending' => (clone $bookings)->where('status', 'PENDING')->count(),
            'recent' => (clone $bookings)->with(['bookable', 'schedule', 'payment'])->latest()->take(4)->get(),
        ]);
    }
}
