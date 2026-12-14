<?php

namespace Modules\Destinations\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DestinationTicket;
use Illuminate\Http\Request;

class DestinationsController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate(['q' => 'nullable|string|max:100']);
        $products = DestinationTicket::active()->when($data['q'] ?? null, fn ($q, $search) => $q->where(function ($q) use ($search) {
            $q->where('name', 'like', '%'.$search.'%')->orWhere('description', 'like', '%'.$search.'%');
        }))
            ->withAvg('reviews', 'rating')->withSum(['schedules as available_quota' => fn ($q) => $q->available()], 'remaining_quota')->latest()->paginate(9)->withQueryString();

        return view('public::catalog', compact('products') + ['kind' => 'destinations']);
    }

    public function show(DestinationTicket $product)
    {
        abort_unless($product->isAvailableToPublic(), 404);
        $product->load('owner.pengelolaProfile');
        $schedules = $product->schedules()->available()->orderBy('visit_date')->get();
        $reviews = $product->reviews()->with('user')->latest()->paginate(5);

        return view('public::detail', compact('product', 'schedules', 'reviews') + ['kind' => 'destinations']);
    }
}
