<?php

namespace Modules\Public\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Payment;
use App\Models\User;
use App\Services\CouponService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DealsController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:100',
            'applies_to' => ['nullable', Rule::in(['ALL', 'DESTINATION', 'TOUR'])],
            'payment_method' => ['nullable', Rule::in(Payment::METHODS)],
        ]);

        $coupons = Coupon::activeCatalog()
            ->when($filters['applies_to'] ?? null, function ($query, $appliesTo) {
                if ($appliesTo === 'ALL') {
                    $query->where('applies_to', 'ALL');
                } else {
                    $query->whereIn('applies_to', ['ALL', $appliesTo]);
                }
            })
            ->when($filters['payment_method'] ?? null, fn ($query, $method) => $query->where('payment_method', $method))
            ->when($filters['q'] ?? null, function ($query, $keyword) {
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('code', 'like', '%'.$keyword.'%')
                        ->orWhere('title', 'like', '%'.$keyword.'%');
                });
            })
            ->orderByRaw('CASE WHEN quota > claimed_count THEN 0 ELSE 1 END')
            ->orderBy('valid_until')
            ->paginate(12)
            ->withQueryString();

        $activeUser = $request->user()
            ? User::with('claimedCoupon')->find($request->user()->id)
            : null;

        return view('public::deals', compact('coupons', 'activeUser'));
    }

    public function claim(Request $request, Coupon $coupon, CouponService $service): RedirectResponse
    {
        $updated = $service->claim($request->user(), $coupon);

        return redirect()
            ->back()
            ->with('status', "Kupon {$updated->code} berhasil diklaim dan siap dipakai saat pemesanan.");
    }
}
