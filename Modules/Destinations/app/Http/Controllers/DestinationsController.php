<?php

namespace Modules\Destinations\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DestinationTicket;
use App\Models\M_UlasanWisata;
use App\Services\ContentBasedRecommender;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class DestinationsController extends Controller
{
    public function index(Request $request, ContentBasedRecommender $recommender)
    {
        $data = $request->validate([
            'q' => 'nullable|string|max:100',
            'interests' => 'nullable|array|max:9',
            'interests.*' => 'string|in:Pantai,Alam,Petualangan,Budaya,Sejarah,Snorkeling,Keluarga,Trekking,Kuliner',
        ]);
        $selectedInterests = $data['interests'] ?? [];
        $hasPreferences = filled($data['q'] ?? null) || $selectedInterests !== [];

        $ratingAktif = M_UlasanWisata::query()
            ->join('bookings', 'bookings.id', '=', 'ulasan_wisata.id_pemesanan')
            ->where('bookings.bookable_type', 'destination')
            ->whereColumn('bookings.bookable_id', 'destination_tickets.id')
            ->selectRaw('AVG(ulasan_wisata.rating)');

        $destinations = DestinationTicket::active()
            ->addSelect(['reviews_avg_rating' => $ratingAktif])
            ->withSum(['schedules as available_quota' => fn ($query) => $query->available()], 'remaining_quota')
            ->when(! $hasPreferences, fn ($query) => $query->latest())
            ->get();

        if ($hasPreferences) {
            $ranked = $recommender->rank($destinations, $data['q'] ?? '', $selectedInterests);
        } else {
            $ranked = $destinations;
        }

        $page = LengthAwarePaginator::resolveCurrentPage();
        $products = new LengthAwarePaginator(
            $ranked->forPage($page, 9)->values(),
            $ranked->count(),
            9,
            $page,
            ['path' => LengthAwarePaginator::resolveCurrentPath(), 'query' => $request->query()],
        );

        return view('public::catalog', compact('products') + [
            'kind' => 'destinations',
            'hasPreferences' => $hasPreferences,
            'selectedInterests' => $selectedInterests,
        ]);
    }

    public function show(DestinationTicket $product)
    {
        abort_unless($product->isAvailableToPublic(), 404);
        $product->load('owner.pengelolaProfile');
        $schedules = $product->schedules()->available()->orderBy('visit_date')->get();
        $reviews = $product->reviews()->with('user')->latest()->paginate(5);

        $daftarUlasan = M_UlasanWisata::whereHas('pemesanan', function ($query) use ($product) {
            $query->where('bookable_type', $product->getMorphClass())
                ->where('bookable_id', $product->id);
        })
            ->with('pemesanan.user')
            ->latest()
            ->orderByDesc('id_ulasan')
            ->limit(3)
            ->get();

        $statistikRating = M_UlasanWisata::getStatistikAktif($product->id);

        return view('public::detail', compact(
            'product',
            'schedules',
            'reviews',
            'daftarUlasan',
            'statistikRating'
        ) + ['kind' => 'destinations']);
    }
}
