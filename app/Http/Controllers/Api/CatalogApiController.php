<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DestinationTicket;
use App\Models\TourPackage;
use App\Services\ContentBasedRecommender;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogApiController extends Controller
{
    public const INTERESTS = [
        'Pantai',
        'Alam',
        'Petualangan',
        'Budaya',
        'Sejarah',
        'Snorkeling',
        'Keluarga',
        'Trekking',
        'Kuliner',
    ];

    public function destinations(Request $request, ContentBasedRecommender $recommender): JsonResponse
    {
        $data = $request->validate([
            'q' => 'nullable|string|max:100',
            'interests' => 'nullable|array|max:9',
            'interests.*' => 'string|in:'.implode(',', self::INTERESTS),
        ]);

        $selectedInterests = array_values(array_unique($data['interests'] ?? []));
        $query = trim((string) ($data['q'] ?? ''));
        $hasPreferences = $query !== '' || $selectedInterests !== [];

        $destinations = DestinationTicket::active()
            ->withAvg('reviews', 'rating')
            ->withSum(['schedules as available_quota' => fn ($q) => $q->available()], 'remaining_quota')
            ->when(! $hasPreferences, fn ($q) => $q->latest())
            ->get();

        $ranked = $hasPreferences
            ? $recommender->rank($destinations, $query, $selectedInterests)
            : $destinations;

        return response()->json([
            'has_preferences' => $hasPreferences,
            'query' => $query,
            'interests' => $selectedInterests,
            'available_interests' => self::INTERESTS,
            'data' => $ranked->map(fn (DestinationTicket $item) => $this->serializeDestination($item))->values(),
        ]);
    }

    public function destinationShow(DestinationTicket $product): JsonResponse
    {
        abort_unless($product->is_active, 404);

        $product->load('owner.pengelolaProfile');
        $product->loadAvg('reviews', 'rating');
        $product->loadSum(['schedules as available_quota' => fn ($q) => $q->available()], 'remaining_quota');

        $schedules = $product->schedules()->available()->orderBy('visit_date')->get();
        $reviews = $product->reviews()->with('user')->latest()->limit(10)->get();

        return response()->json([
            'data' => $this->serializeDestination($product) + [
                'owner_business' => $product->owner?->pengelolaProfile?->business_name ?? $product->owner?->name,
                'schedules' => $schedules->map(fn ($s) => [
                    'id' => $s->id,
                    'visit_date' => $s->visit_date?->format('Y-m-d'),
                    'open_time' => $s->open_time,
                    'close_time' => $s->close_time,
                    'label' => $s->label,
                    'quota' => (int) $s->quota,
                    'remaining_quota' => (int) $s->remaining_quota,
                ])->values(),
                'reviews' => $reviews->map(fn ($r) => [
                    'id' => $r->id,
                    'user_name' => $r->user?->name ?? 'Wisatawan',
                    'rating' => (int) $r->rating,
                    'comment' => $r->comment,
                    'created_at' => $r->created_at?->toIso8601String(),
                ])->values(),
            ],
        ]);
    }

    public function tours(Request $request): JsonResponse
    {
        $data = $request->validate(['q' => 'nullable|string|max:100']);
        $search = trim((string) ($data['q'] ?? ''));

        $tours = TourPackage::active()
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%')
                    ->orWhere('itinerary', 'like', '%'.$search.'%');
            }))
            ->withAvg('reviews', 'rating')
            ->withSum(['schedules as available_quota' => fn ($q) => $q->available()], 'remaining_quota')
            ->latest()
            ->get();

        return response()->json([
            'query' => $search,
            'data' => $tours->map(fn (TourPackage $item) => $this->serializeTour($item))->values(),
        ]);
    }

    public function tourShow(TourPackage $product): JsonResponse
    {
        abort_unless($product->is_active, 404);

        $product->load('owner.pengelolaProfile');
        $product->loadAvg('reviews', 'rating');
        $product->loadSum(['schedules as available_quota' => fn ($q) => $q->available()], 'remaining_quota');

        $schedules = $product->schedules()->available()->orderBy('start_date')->get();
        $reviews = $product->reviews()->with('user')->latest()->limit(10)->get();

        return response()->json([
            'data' => $this->serializeTour($product) + [
                'owner_business' => $product->owner?->pengelolaProfile?->business_name ?? $product->owner?->name,
                'schedules' => $schedules->map(fn ($s) => [
                    'id' => $s->id,
                    'start_date' => $s->start_date?->format('Y-m-d'),
                    'end_date' => $s->end_date?->format('Y-m-d'),
                    'departure_time' => $s->departure_time,
                    'label' => $s->label,
                    'quota' => (int) $s->quota,
                    'remaining_quota' => (int) $s->remaining_quota,
                ])->values(),
                'reviews' => $reviews->map(fn ($r) => [
                    'id' => $r->id,
                    'user_name' => $r->user?->name ?? 'Wisatawan',
                    'rating' => (int) $r->rating,
                    'comment' => $r->comment,
                    'created_at' => $r->created_at?->toIso8601String(),
                ])->values(),
            ],
        ]);
    }

    private function serializeDestination(DestinationTicket $item): array
    {
        $score = $item->getAttribute('recommendation_score');
        $reason = $item->getAttribute('recommendation_reason');

        return [
            'id' => $item->id,
            'name' => $item->name,
            'category' => $item->category,
            'location' => $item->location,
            'features' => $item->features,
            'description' => $item->description,
            'price' => (float) $item->price,
            'image_url' => $item->image_url,
            'available_quota' => (int) ($item->available_quota ?? 0),
            'reviews_avg_rating' => $item->reviews_avg_rating !== null ? round((float) $item->reviews_avg_rating, 1) : null,
            'recommendation_score' => $score !== null ? (int) $score : null,
            'recommendation_reason' => $reason !== null ? (string) $reason : null,
        ];
    }

    private function serializeTour(TourPackage $item): array
    {
        return [
            'id' => $item->id,
            'name' => $item->name,
            'description' => $item->description,
            'price' => (float) $item->price,
            'duration' => $item->duration,
            'guide_name' => $item->guide_name,
            'itinerary' => $item->itinerary,
            'image_url' => $item->image_url,
            'available_quota' => (int) ($item->available_quota ?? 0),
            'reviews_avg_rating' => $item->reviews_avg_rating !== null ? round((float) $item->reviews_avg_rating, 1) : null,
        ];
    }
}
