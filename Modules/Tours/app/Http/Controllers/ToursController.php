<?php

namespace Modules\Tours\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\TourPackage;
use Illuminate\Http\Request;

class ToursController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate(['q' => 'nullable|string|max:100']);
        $products = TourPackage::active()->when($data['q'] ?? null, fn ($q, $search) => $q->where(function ($q) use ($search) {
            $q->where('name', 'like', '%'.$search.'%')->orWhere('description', 'like', '%'.$search.'%');
        }))
            ->withAvg('reviews', 'rating')->withSum(['schedules as available_quota' => fn ($q) => $q->available()], 'remaining_quota')->latest()->paginate(9)->withQueryString();

        return view('public::catalog', compact('products') + ['kind' => 'tours']);
    }

    public function show(TourPackage $product)
    {
        abort_unless($product->is_active, 404);
        $product->load('owner.pengelolaProfile');
        $schedules = $product->schedules()->available()->orderBy('start_date')->get();
        $reviews = $product->reviews()->with('user')->latest()->paginate(5);

        return view('public::detail', compact('product', 'schedules', 'reviews') + ['kind' => 'tours']);
    }
}
