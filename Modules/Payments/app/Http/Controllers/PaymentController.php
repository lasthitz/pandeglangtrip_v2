<?php
namespace Modules\Payments\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
class PaymentController extends Controller {
    public function show(Request $request,Booking $booking) {
        abort_unless($booking->user_id===$request->user()->id,404);
        $booking->load(['bookable','schedule','payment']);
        return view('payments::show',compact('booking'));
    }
}