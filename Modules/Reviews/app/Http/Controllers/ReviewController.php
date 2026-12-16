<?php

namespace Modules\Reviews\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function store(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 404);

        // UC-05 — Ulasan destinasi menggunakan controller khusus.
        abort_if(
            $booking->bookable_type === 'destination',
            403,
            'Silakan gunakan fitur Kelola Ulasan Wisata.'
        );

        abort_unless($booking->status === 'PAID', 403);
        $data = $request->validate(['rating' => 'required|integer|between:1,5', 'comment' => 'nullable|string|max:2000']);
        DB::transaction(function () use ($request, $booking, $data) {
            $paid = Booking::where('user_id', $request->user()->id)->where('status', 'PAID')->lockForUpdate()->findOrFail($booking->id);
            $paid->bookable->reviews()->updateOrCreate(['user_id' => $request->user()->id], $data);
        });

        return redirect()->route('bookings.show', $booking)->with('status', 'Terima kasih! Ulasan Anda berhasil disimpan.');
    }
}
