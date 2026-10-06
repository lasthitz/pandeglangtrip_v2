<?php

namespace Modules\Bookings\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Reports\Services\BookingQuery;

class TransactionController extends Controller
{
    public function index(Request $request, BookingQuery $query)
    {
        $base = $query->forRequest($request);

        return view('bookings::transactions', [
            'count' => (clone $base)->count(), 'revenue' => (clone $base)->where('status', 'PAID')->sum('total_price'),
            'bookings' => $base->with(['user', 'bookable', 'schedule', 'payment'])->latest()->paginate(15)->withQueryString(),
        ]);
    }
}
