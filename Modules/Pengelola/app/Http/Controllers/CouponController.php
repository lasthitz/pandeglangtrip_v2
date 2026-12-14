<?php

namespace Modules\Pengelola\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CouponController extends Controller
{
    private function owned(Request $request, int $id): Coupon
    {
        return Coupon::ownedBy($request->user()->id)->findOrFail($id);
    }

    private function validatedData(Request $request, ?Coupon $coupon = null): array
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code', ''))),
            'payment_method' => $request->filled('payment_method') ? strtoupper(trim((string) $request->input('payment_method'))) : null,
            'max_discount' => $request->filled('max_discount') ? $request->input('max_discount') : null,
            'min_transaction' => $request->filled('min_transaction') ? $request->input('min_transaction') : 0,
        ]);

        $data = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Z0-9_-]+$/',
                Rule::unique('coupons', 'code')->ignore($coupon?->id),
            ],
            'title' => 'required|string|max:255',
            'terms' => 'nullable|string|max:2000',
            'discount_type' => ['required', Rule::in(Coupon::DISCOUNT_TYPES)],
            'discount_value' => [
                'required',
                'numeric',
                'min:1',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->input('discount_type') === 'PERCENT' && (float) $value > 100) {
                        $fail('Persentase diskon maksimal 100%.');
                    }
                },
            ],
            'max_discount' => 'nullable|numeric|min:0',
            'min_transaction' => 'required|numeric|min:0',
            'payment_method' => ['nullable', Rule::in(Payment::METHODS)],
            'applies_to' => ['required', Rule::in(Coupon::APPLIES_TO)],
            'quota' => [
                'required',
                'integer',
                'min:'.($coupon ? max(1, (int) $coupon->claimed_count) : 1),
                'max:100000',
            ],
            'valid_from' => 'required|date',
            'valid_until' => 'required|date|after:valid_from',
            'is_active' => 'required|boolean',
        ]);

        return $data;
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:100',
            'active' => 'nullable|in:0,1',
        ]);

        $ownerId = $request->user()->id;

        $coupons = Coupon::ownedBy($ownerId)
            ->when($filters['q'] ?? null, function ($query, $keyword) {
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('code', 'like', '%'.$keyword.'%')
                        ->orWhere('title', 'like', '%'.$keyword.'%');
                });
            })
            ->when(isset($filters['active']), fn ($query) => $query->where('is_active', $filters['active']))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalCoupons = Coupon::ownedBy($ownerId)->count();
        $activeCoupons = Coupon::ownedBy($ownerId)->activeCatalog()->count();
        $totalClaimed = (int) Coupon::ownedBy($ownerId)->sum('claimed_count');

        return view('pengelola::coupons.index', compact(
            'coupons',
            'totalCoupons',
            'activeCoupons',
            'totalClaimed'
        ));
    }

    public function create()
    {
        return view('pengelola::coupons.form', [
            'coupon' => new Coupon([
                'discount_type' => 'FIXED',
                'applies_to' => 'ALL',
                'min_transaction' => 0,
                'quota' => 50,
                'valid_from' => now()->format('Y-m-d\TH:i'),
                'valid_until' => now()->addDays(30)->format('Y-m-d\TH:i'),
                'is_active' => true,
            ]),
            'paymentMethods' => Payment::METHODS,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        Coupon::create($data + [
            'owner_id' => $request->user()->id,
            'claimed_count' => 0,
        ]);

        return redirect()
            ->route('pengelola.coupons.index')
            ->with('status', 'Kupon deals berhasil ditambahkan.');
    }

    public function edit(Request $request, int $coupon)
    {
        return view('pengelola::coupons.form', [
            'coupon' => $this->owned($request, $coupon),
            'paymentMethods' => Payment::METHODS,
        ]);
    }

    public function update(Request $request, int $coupon)
    {
        $item = $this->owned($request, $coupon);
        $data = $this->validatedData($request, $item);
        $item->update($data);

        return redirect()
            ->route('pengelola.coupons.index')
            ->with('status', 'Kupon deals berhasil diperbarui.');
    }

    public function toggle(Request $request, int $coupon)
    {
        $item = $this->owned($request, $coupon);
        $item->update(['is_active' => ! $item->is_active]);

        return back()->with(
            'status',
            $item->is_active ? 'Kupon deals diaktifkan.' : 'Kupon deals dinonaktifkan.'
        );
    }

    public function destroy(Request $request, int $coupon)
    {
        $item = $this->owned($request, $coupon);
        if ($item->claimed_count > 0 || $item->bookings()->exists()) {
            throw ValidationException::withMessages([
                'coupon' => 'Kupon sudah pernah diklaim atau digunakan pada transaksi. Nonaktifkan kupon untuk menjaga riwayat transaksi.',
            ]);
        }

        $item->delete();

        return back()->with('status', 'Kupon deals berhasil dihapus.');
    }
}
