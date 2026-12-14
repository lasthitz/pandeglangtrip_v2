<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\DestinationTicket;
use App\Models\Payment;
use App\Models\TourPackage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Modules\Bookings\Services\BookingService;
use Modules\Bookings\Services\PdfTicketService;
use Modules\Payments\Services\PaymentService;

class BookingApiController extends Controller
{
    private function owned(Request $request, Booking $booking): Booking
    {
        abort_unless($booking->user_id === $request->user()->id, 404);

        return $booking->load(['user', 'coupon', 'bookable', 'schedule', 'payment']);
    }

    public function storeDestination(Request $request, DestinationTicket $product, BookingService $service): JsonResponse
    {
        return $this->store($request, $product, $service);
    }

    public function storeTour(Request $request, TourPackage $product, BookingService $service): JsonResponse
    {
        return $this->store($request, $product, $service);
    }

    private function store(Request $request, DestinationTicket|TourPackage $product, BookingService $service): JsonResponse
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
        $booking->load(['user', 'coupon', 'bookable', 'schedule', 'payment']);

        return response()->json([
            'message' => 'Pemesanan berhasil dibuat dengan status PENDING. Selesaikan simulasi pembayaran untuk mengonfirmasi kuota.',
            'data' => $this->serializeBooking($booking),
        ], 201);
    }

    public function index(Request $request): JsonResponse
    {
        $data = $request->validate([
            'status' => 'nullable|in:PENDING,PAID,CANCELLED',
        ]);

        $bookings = $request->user()
            ->bookings()
            ->with(['user', 'coupon', 'bookable', 'schedule', 'payment'])
            ->when($data['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->get();

        return response()->json([
            'data' => $bookings->map(fn (Booking $b) => $this->serializeBooking($b))->values(),
        ]);
    }

    public function show(Request $request, Booking $booking): JsonResponse
    {
        $booking = $this->owned($request, $booking);

        return response()->json([
            'data' => $this->serializeBooking($booking),
        ]);
    }

    public function confirmPayment(Request $request, Booking $booking, PaymentService $service): JsonResponse
    {
        $this->owned($request, $booking);

        $data = $request->validate([
            'payment_method' => ['required', Rule::in(Payment::METHODS)],
        ]);

        $updated = $service->confirm($request->user(), $booking, $data['payment_method']);
        $updated->loadMissing(['user', 'coupon', 'bookable', 'schedule', 'payment']);

        return response()->json([
            'message' => 'Simulasi pembayaran berhasil dikonfirmasi. Kuota perjalanan Anda telah dikunci.',
            'data' => $this->serializeBooking($updated),
        ]);
    }

    public function cancel(Request $request, Booking $booking): JsonResponse
    {
        $this->owned($request, $booking);

        $updated = DB::transaction(function () use ($request, $booking) {
            $item = Booking::where('user_id', $request->user()->id)->lockForUpdate()->findOrFail($booking->id);

            if (! $item->canBeCancelled()) {
                throw ValidationException::withMessages([
                    'booking' => ['Hanya pemesanan berstatus PENDING yang dapat dibatalkan.'],
                ]);
            }

            $payment = $item->payment()->lockForUpdate()->firstOrFail();
            $item->update(['status' => 'CANCELLED']);
            $payment->update(['status' => 'FAILED']);

            return $item->load(['user', 'coupon', 'bookable', 'schedule', 'payment']);
        }, 3);

        return response()->json([
            'message' => 'Pemesanan dibatalkan. Kuota tidak berubah dan tidak ada proses pengembalian dana.',
            'data' => $this->serializeBooking($updated),
        ]);
    }

    public function ticket(Request $request, Booking $booking): JsonResponse
    {
        $booking = $this->owned($request, $booking);
        abort_unless($booking->status === 'PAID', 404);

        return response()->json([
            'data' => $this->serializeBooking($booking),
            'pdf_url' => url("/api/bookings/{$booking->id}/ticket.pdf"),
        ]);
    }

    public function ticketPdf(Request $request, Booking $booking, PdfTicketService $pdfService)
    {
        $booking = $this->owned($request, $booking);
        abort_unless($booking->status === 'PAID', 404);

        $pdf = $pdfService->generatePdfETicket($booking, $booking->payment);
        $filename = 'ETicket-'.$booking->booking_code.'.pdf';

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    private function serializeBooking(Booking $b): array
    {
        $bookable = $b->bookable;
        $schedule = $b->schedule;
        $payment = $b->payment;
        $coupon = $b->coupon;
        $subtotal = (float) $b->subtotal_price > 0 ? (float) $b->subtotal_price : (float) $b->total_price;

        return [
            'id' => $b->id,
            'booking_code' => $b->booking_code,
            'coupon_id' => $b->coupon_id,
            'bookable_type' => $b->bookable_type,
            'bookable_id' => $b->bookable_id,
            'schedule_type' => $b->schedule_type,
            'schedule_id' => $b->schedule_id,
            'quantity' => (int) $b->quantity,
            'subtotal_price' => $subtotal,
            'discount_amount' => (float) $b->discount_amount,
            'total_price' => (float) $b->total_price,
            'status' => $b->status,
            'can_be_cancelled' => $b->canBeCancelled(),
            'created_at' => $b->created_at?->toIso8601String(),
            'user_name' => $b->user?->name,
            'coupon' => $coupon ? [
                'id' => $coupon->id,
                'code' => $coupon->code,
                'title' => $coupon->title,
                'discount_type' => $coupon->discount_type,
                'discount_value' => (float) $coupon->discount_value,
                'max_discount' => $coupon->max_discount !== null ? (float) $coupon->max_discount : null,
                'min_transaction' => (float) $coupon->min_transaction,
                'payment_method' => $coupon->payment_method,
                'applies_to' => $coupon->applies_to,
            ] : null,
            'bookable' => $bookable ? [
                'id' => $bookable->id,
                'name' => $bookable->name,
                'location' => $bookable->location ?? 'Kabupaten Pandeglang, Banten',
                'price' => (float) $bookable->price,
                'image_url' => $bookable->image_url,
                'duration' => $bookable->duration ?? null,
                'guide_name' => $bookable->guide_name ?? null,
            ] : null,
            'schedule' => $schedule ? [
                'id' => $schedule->id,
                'label' => $schedule->label,
                'visit_date' => isset($schedule->visit_date) ? $schedule->visit_date?->format('Y-m-d') : null,
                'start_date' => isset($schedule->start_date) ? $schedule->start_date?->format('Y-m-d') : null,
                'end_date' => isset($schedule->end_date) ? $schedule->end_date?->format('Y-m-d') : null,
                'remaining_quota' => (int) $schedule->remaining_quota,
            ] : null,
            'payment' => $payment ? [
                'id' => $payment->id,
                'payment_method' => $payment->payment_method,
                'amount' => (float) $payment->amount,
                'status' => $payment->status,
                'paid_at' => $payment->paid_at?->toIso8601String(),
            ] : null,
        ];
    }
}
