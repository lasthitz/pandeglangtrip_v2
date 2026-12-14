<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Payment;
use App\Models\User;
use App\Services\CouponService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CouponApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'applies_to' => ['nullable', Rule::in(['ALL', 'DESTINATION', 'TOUR'])],
            'payment_method' => ['nullable', Rule::in(Payment::METHODS)],
            'q' => 'nullable|string|max:100',
        ]);

        $authUser = auth('sanctum')->user();
        $user = $authUser ? User::find($authUser->id) : null;

        $coupons = Coupon::query()
            ->where('is_active', true)
            ->where('valid_until', '>=', now())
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
            ->get();

        return response()->json([
            'data' => $coupons->map(fn (Coupon $coupon) => $this->serializeCoupon($coupon, $user))->values(),
        ]);
    }

    public function claim(Request $request, Coupon $coupon, CouponService $service): JsonResponse
    {
        $updated = $service->claim($request->user(), $coupon);
        $user = $request->user()->fresh();

        return response()->json([
            'message' => "Kupon {$updated->code} berhasil diklaim dan siap dipakai saat checkout.",
            'data' => $this->serializeCoupon($updated, $user),
        ]);
    }

    public function myCoupon(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = User::with('claimedCoupon')->findOrFail($request->user()->id);
        $coupon = $user->claimedCoupon;

        return response()->json([
            'data' => $coupon ? $this->serializeCoupon($coupon, $user) : null,
            'coupon_status' => $user->coupon_status,
            'coupon_claimed_at' => $user->coupon_claimed_at?->toIso8601String(),
        ]);
    }

    public function validateCoupon(Request $request, CouponService $service): JsonResponse
    {
        $data = $request->validate([
            'coupon_id' => 'required|integer|exists:coupons,id',
            'product_type' => 'required|in:destination,tour',
            'subtotal' => 'required|numeric|min:0',
            'payment_method' => ['nullable', Rule::in(Payment::METHODS)],
        ]);

        $freshUser = User::findOrFail($request->user()->id);
        $coupon = Coupon::findOrFail($data['coupon_id']);
        $result = $service->validateAndCalculate(
            $freshUser,
            $coupon,
            $data['product_type'],
            (float) $data['subtotal'],
            $data['payment_method'] ?? null,
        );

        return response()->json([
            'message' => 'Kupon memenuhi syarat dan siap diterapkan.',
            'data' => [
                'subtotal_price' => $result['subtotal_price'],
                'discount_amount' => $result['discount_amount'],
                'total_price' => $result['total_price'],
                'coupon' => $this->serializeCoupon($result['coupon'], $freshUser),
            ],
        ]);
    }

    private function serializeCoupon(Coupon $c, ?User $user): array
    {
        $isClaimedByUser = $user !== null
            && (int) $user->coupon_id === (int) $c->id
            && in_array($user->coupon_status, ['CLAIMED', 'USED'], true);

        return [
            'id' => $c->id,
            'code' => $c->code,
            'title' => $c->title,
            'terms' => $c->terms,
            'discount_type' => $c->discount_type,
            'discount_value' => (float) $c->discount_value,
            'max_discount' => $c->max_discount !== null ? (float) $c->max_discount : null,
            'min_transaction' => (float) $c->min_transaction,
            'payment_method' => $c->payment_method,
            'applies_to' => $c->applies_to,
            'quota' => (int) $c->quota,
            'claimed_count' => (int) $c->claimed_count,
            'remaining_quota' => $c->remainingQuota(),
            'valid_from' => $c->valid_from?->toIso8601String(),
            'valid_until' => $c->valid_until?->toIso8601String(),
            'is_active' => (bool) $c->is_active,
            'is_claimable' => $c->isClaimable(),
            'is_nearly_out' => $c->isNearlyOut(),
            'is_claimed_by_user' => $isClaimedByUser,
            'user_coupon_status' => $isClaimedByUser ? $user->coupon_status : null,
        ];
    }
}
