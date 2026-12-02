<?php

namespace Modules\Bookings\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Bookings\Services\PdfTicketService;

class HistoryController extends Controller
{
    private function owned(Request $request, Booking $booking): Booking
    {
        abort_unless($booking->user_id === $request->user()->id, 404);

        return $booking->load(['bookable', 'schedule', 'payment']);
    }

    public function index(Request $request)
    {
        $data = $request->validate(['status' => 'nullable|in:PENDING,PAID,CANCELLED']);
        $bookings = $request->user()->bookings()->with(['bookable', 'schedule', 'payment'])
            ->when($data['status'] ?? null, fn ($q, $status) => $q->where('status', $status))->latest()->paginate(8)->withQueryString();

        return view('bookings::index', compact('bookings'));
    }

    public function show(Request $request, Booking $booking)
    {
        $booking = $this->owned($request, $booking);
        $review = $booking->bookable->reviews()->where('user_id', $request->user()->id)->first();

        return view('bookings::show', compact('booking', 'review'));
    }

    public function ticket(Request $request, Booking $booking)
    {
        $booking = $this->owned($request, $booking);
        abort_unless($booking->status === 'PAID', 404);

        return view('bookings::ticket', compact('booking'));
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

    public function cancel(Request $request, Booking $booking)
    {
        $this->owned($request, $booking);
        DB::transaction(function () use ($request, $booking) {
            $item = Booking::where('user_id', $request->user()->id)->lockForUpdate()->findOrFail($booking->id);
            if (! $item->canBeCancelled()) {
                throw ValidationException::withMessages(['booking' => 'Hanya pemesanan yang belum dibayar dapat dibatalkan.']);
            }
            $payment = $item->payment()->lockForUpdate()->firstOrFail();
            $item->update(['status' => 'CANCELLED']);
            $payment->update(['status' => 'FAILED']);
        }, 3);

        return redirect()->route('bookings.show', $booking)->with('status', 'Pemesanan dibatalkan. Kuota tidak berubah.');
    }
}
