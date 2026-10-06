<?php

namespace Modules\Reports\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Reports\Services\BookingQuery;

class ReportsController extends Controller
{
    public function index(Request $request, BookingQuery $query)
    {
        $base = $query->forRequest($request);
        $totals = [
            'bookings' => (clone $base)->count(), 'revenue' => (clone $base)->where('status', 'PAID')->sum('total_price'),
            'destinations' => (clone $base)->where('bookable_type', 'destination')->count(),
            'tours' => (clone $base)->where('bookable_type', 'tour')->count(),
        ];
        $best = (clone $base)->where('status', 'PAID')->selectRaw('bookable_type, bookable_id, SUM(quantity) as participants, COUNT(*) as booking_count, SUM(total_price) as revenue')
            ->groupBy('bookable_type', 'bookable_id')->orderByDesc('participants')->orderByDesc('revenue')->with('bookable')->take(5)->get();
        $bookings = $base->with(['user', 'bookable', 'schedule', 'payment'])->latest()->paginate(15)->withQueryString();

        return view('reports::index', compact('totals', 'best', 'bookings'));
    }
}
