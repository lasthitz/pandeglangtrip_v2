<?php

namespace Modules\Payments\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\Payments\Services\PaymentService;

class PaymentController extends Controller
{
    private function owned(Request $request, Booking $booking): Booking
    {
        abort_unless($booking->user_id === $request->user()->id, 404);

        return $booking->load(['bookable', 'schedule', 'payment', 'coupon']);
    }

    public function show(Request $request, Booking $booking)
    {
        $booking = $this->owned($request, $booking);

        return view('payments::show', compact('booking'));
    }

    public function confirm(Request $request, Booking $booking, PaymentService $service)
    {
        $this->owned($request, $booking);
        $data = $request->validate(['payment_method' => ['required', Rule::in(Payment::METHODS)]]);
        $service->confirm($request->user(), $booking, $data['payment_method']);

        return redirect()->route('payments.success', $booking)->with('status', 'Simulasi pembayaran berhasil. Kuota perjalanan Anda telah dikonfirmasi.');
    }

    public function success(Request $request, Booking $booking)
    {
        $booking = $this->owned($request, $booking);
        abort_unless($booking->status === 'PAID', 404);

        return view('payments::success', compact('booking'));
    }
}
