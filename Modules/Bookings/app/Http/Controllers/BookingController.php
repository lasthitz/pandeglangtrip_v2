<?php

namespace Modules\Bookings\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DestinationTicket;
use App\Models\TourPackage;
use Illuminate\Http\Request;
use Modules\Bookings\Services\BookingService;

class BookingController extends Controller
{
    private function store(Request $request, DestinationTicket|TourPackage $product, BookingService $service)
    {
        $data = $request->validate([
            'schedule_id' => 'required|integer|min:1',
            'quantity' => 'required|integer|min:1|max:10000',
            'coupon_id' => 'nullable|integer|exists:coupons,id',
        ]);
        $booking = $service->create(
            $request->user(),
            $product,
            (int) $data['schedule_id'],
            (int) $data['quantity'],
            isset($data['coupon_id']) ? (int) $data['coupon_id'] : null,
        );

        return redirect()->route('payments.show', $booking)->with('status', 'Pemesanan dibuat. Selesaikan simulasi pembayaran untuk mengonfirmasi kuota.');
    }

    public function destination(Request $request, DestinationTicket $product, BookingService $service)
    {
        return $this->store($request, $product, $service);
    }

    public function tour(Request $request, TourPackage $product, BookingService $service)
    {
        return $this->store($request, $product, $service);
    }
}
