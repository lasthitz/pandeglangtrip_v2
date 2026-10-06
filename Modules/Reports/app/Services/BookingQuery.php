<?php

namespace Modules\Reports\Services;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class BookingQuery
{
    public function forRequest(Request $request): Builder
    {
        $rules = ['start_date' => 'nullable|date_format:Y-m-d', 'end_date' => 'nullable|date_format:Y-m-d', 'status' => 'nullable|in:PENDING,PAID,CANCELLED', 'type' => 'nullable|in:destination,tour'];
        if ($request->filled('start_date')) {
            $rules['end_date'] .= '|after_or_equal:start_date';
        }
        $data = $request->validate($rules);

        return Booking::forOwner($request->user()->id)
            ->when($data['start_date'] ?? null, fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
            ->when($data['end_date'] ?? null, fn ($q, $date) => $q->whereDate('created_at', '<=', $date))
            ->when($data['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($data['type'] ?? null, fn ($q, $type) => $q->where('bookable_type', $type));
    }
}
