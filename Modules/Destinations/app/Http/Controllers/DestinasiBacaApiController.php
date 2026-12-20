<?php

namespace Modules\Destinations\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DestinationTicket;
use Illuminate\Http\Request;

class DestinasiBacaApiController extends Controller
{
    // Daftar destinasi wisata.
    public function index(
        Request $request,
        DestinationsController $controller
    ) {
        // Menggunakan hasil query controller website.
        $view = $controller->index($request);

        $products = $view->getData()['products'];

        return response()->json([
            'message' => 'Daftar destinasi berhasil diambil.',

            'has_preferences' => false,

            'data' => $products->getCollection()
                ->map(fn ($product) => $this->formatDestinasi($product))
                ->values(),

            'pagination' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
                'has_more_pages' => $products->hasMorePages(),
            ],
        ]);
    }

    // Detail destinasi wisata.
    public function show(
        DestinationTicket $product,
        DestinationsController $controller
    ) {
        abort_unless(
            $product->isAvailableToPublic(),
            404,
            'Destinasi tidak tersedia.'
        );

        // Mempertahankan query dan aturan website.
        $data = $controller->show($product)->getData();

        $schedules = $data['schedules'];

        $statistik = $data['statistikRating'];

        $ulasan = $data['daftarUlasan'];

        $hasil = $this->formatDestinasi($product);

        $hasil['available_quota'] = (int) $schedules
            ->sum('remaining_quota');

        $hasil['reviews_avg_rating'] =
            (float) ($statistik['rata_rata_rating'] ?? 0);

        $hasil['owner_business'] =
            $product->owner?->pengelolaProfile?->business_name;

        // Jadwal kunjungan yang tersedia.
        $hasil['schedules'] = $schedules
            ->map(fn ($jadwal) => [
                'id' => $jadwal->id,

                'visit_date' =>
                    $jadwal->visit_date?->toDateString(),

                'open_time' => $jadwal->open_time,

                'close_time' => $jadwal->close_time,

                'label' => $jadwal->label,

                'quota' => (int) $jadwal->quota,

                'remaining_quota' =>
                    (int) $jadwal->remaining_quota,
            ])
            ->values();

        // Menyesuaikan data ulasan dengan model Flutter.
        $hasil['reviews'] = $ulasan
            ->map(fn ($item) => [
                'id' => $item->id_ulasan,

                'user_name' =>
                    $item->pemesanan?->user?->name ?? 'Wisatawan',

                'rating' => (int) $item->rating,

                'comment' => $item->teks_ulasan,
            ])
            ->values();

        return response()->json([
            'message' => 'Detail destinasi berhasil diambil.',
            'data' => $hasil,
        ]);
    }

    // Mengambil foto destinasi yang dipublikasikan.
public function foto(
    Request $request,
    DestinationTicket $product,
    \Modules\Pengelola\Http\Controllers\TiketDestinasiController $controller
) {
    abort_unless(
        $product->isAvailableToPublic(),
        404,
        'Destinasi tidak tersedia.'
    );

    return $controller->tampilkanMedia(
        $request,
        $product->id,
        'foto'
    );
}

    // Format data sesuai DestinationModel Flutter.
    private function formatDestinasi(
        DestinationTicket $product
    ): array
    {
        return [
            'id' => $product->id,

            'name' => $product->name,

            'category' => $product->kategori,

            'location' => $product->location,

            'features' => $product->fasilitas,

            'description' => $product->description,

            'price' => (float) $product->price,

            'image_url' => str_starts_with(
    (string) $product->image_path,
    'uc03-media/foto/'
)
    ? route('api.integrasi.destinations.foto', [
        'product' => $product->id,
    ])
    : $product->image_url,

            'available_quota' =>
                (int) ($product->available_quota ?? 0),

            'reviews_avg_rating' =>
                $product->reviews_avg_rating !== null
                    ? (float) $product->reviews_avg_rating
                    : null,
        ];
    }
}