<?php

namespace Modules\Destinations\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DestinationTicket;
use App\Models\M_UlasanWisata;
use Illuminate\Http\Request;

class DestinationsController extends Controller
{
    
public function index(Request $request)
{
    $data = $request->validate([
        'q' => 'nullable|string|max:100'
    ]);

    // UC-05 — Rating berdasarkan ulasan aktif destinasi.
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

    $products = DestinationTicket::active()
        ->when(
            $data['q'] ?? null,
            fn ($q, $search) => $q->where(
                function ($q) use ($search) {

                    $q->where(
                        'name',
                        'like',
                        '%'.$search.'%'
                    )->orWhere(
                        'description',
                        'like',
                        '%'.$search.'%'
                    );

                }
            )
        )
        ->addSelect([
            'reviews_avg_rating' => $ratingAktif
        ])
        ->withSum([
            'schedules as available_quota' =>
                fn ($q) => $q->available()
        ], 'remaining_quota')
        ->latest()
        ->paginate(9)
        ->withQueryString();

    return view(
        'public::catalog',
        compact('products') + [
            'kind' => 'destinations'
        ]
    );
}



public function show(DestinationTicket $product)
{
    abort_unless($product->isAvailableToPublic(), 404);

    $product->load('owner.pengelolaProfile');

    $schedules = $product->schedules()
        ->available()
        ->orderBy('visit_date')
        ->get();

    // =================================================
    // ULASAN BAWAAN KELOMPOK
    // Dipertahankan sementara selama transisi tampilan.
    // =================================================

    $reviews = $product->reviews()
        ->with('user')
        ->latest()
        ->paginate(5);

    // =================================================
    // UC-05 — DATA ULASAN AKTIF DESTINASI
    // =================================================

    $daftarUlasan = M_UlasanWisata::whereHas(
        'pemesanan',
        function ($query) use ($product) {

            $query->where(
                'bookable_type',
                $product->getMorphClass()
            )->where(
                'bookable_id',
                $product->id
            );

        }
    )
        ->with('pemesanan.user')
        ->latest()
        ->orderByDesc('id_ulasan')
        ->limit(3)
        ->get();

    // =================================================
    // UC-05 — STATISTIK RATING
    // =================================================

    $statistikRating = M_UlasanWisata::getStatistikAktif(
        $product->id
    );

    return view('public::detail', compact(
        'product',
        'schedules',
        'reviews',
        'daftarUlasan',
        'statistikRating'
    ) + [
        'kind' => 'destinations'
    ]);
}

}
