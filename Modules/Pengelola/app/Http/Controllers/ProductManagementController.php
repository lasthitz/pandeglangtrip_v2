<?php

namespace Modules\Pengelola\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

abstract class ProductManagementController extends Controller
{
    protected string $model;

    protected string $kind;

    protected function owned(Request $request, int $id, bool $lock = false)
    {
        return $this->model::ownedBy($request->user()->id)->when($lock, fn ($q) => $q->lockForUpdate())->findOrFail($id);
    }

    protected function data(Request $request): array
    {
        $rules = ['name' => 'required|string|max:255', 'description' => 'required|string|max:10000', 'price' => 'required|numeric|min:0.01|max:10000000', 'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096', 'is_active' => 'required|boolean'];
        $rules += $this->kind === 'destinations'
            ? ['location' => 'required|string|max:255', 'category' => 'required|string|max:100', 'features' => 'nullable|string|max:2000']
            : ['duration' => 'required|string|max:255', 'guide_name' => 'required|string|max:255', 'itinerary' => 'required|string|max:20000'];
        $data = $request->validate($rules);
        unset($data['image']);

        return $data;
    }

    public function index(Request $request)
    {
        $data = $request->validate(['q' => 'nullable|string|max:100', 'active' => 'nullable|in:0,1']);
        $products = $this->model::ownedBy($request->user()->id)->withCount('schedules')
            ->when($data['q'] ?? null, fn ($q, $v) => $q->where('name', 'like', '%'.$v.'%'))
            ->when(isset($data['active']), fn ($q) => $q->where('is_active', $data['active']))->latest()->paginate(10)->withQueryString();

        return view('pengelola::products.index', compact('products') + ['kind' => $this->kind]);
    }

    public function create()
    {
        return view('pengelola::products.form', ['product' => new $this->model, 'kind' => $this->kind]);
    }

    public function store(Request $request)
    {
        $data = $this->data($request);
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }
        $this->model::create($data + ['owner_id' => $request->user()->id]);

        return redirect()->route('pengelola.'.$this->kind.'.index')->with('status', 'Produk berhasil ditambahkan.');
    }

    public function edit(Request $request, int $product)
    {
        return view('pengelola::products.form', ['product' => $this->owned($request, $product), 'kind' => $this->kind]);
    }

    public function update(Request $request, int $product)
    {
        $this->owned($request, $product);
        $data = $this->data($request);
        $oldImage = null;
        DB::transaction(function () use ($request, $product, $data, &$oldImage) {
            $item = $this->owned($request, $product, true);
            if ($request->hasFile('image')) {
                $oldImage = $item->image_path;
                $data['image_path'] = $request->file('image')->store('products', 'public');
            }
            $item->update($data);
        });
        if ($oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('pengelola.'.$this->kind.'.index')->with('status', 'Produk berhasil diperbarui.');
    }

    public function destroy(Request $request, int $product)
    {
        $image = DB::transaction(function () use ($request, $product) {
            $item = $this->owned($request, $product, true);
            if ($item->bookings()->exists()) {
                throw ValidationException::withMessages(['product' => 'Produk memiliki pemesanan. Nonaktifkan produk untuk menjaga riwayat transaksi.']);
            }
            $image = $item->image_path;
            $item->reviews()->delete();
            $item->delete();

            return $image;
        });
        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return back()->with('status', 'Produk berhasil dihapus.');
    }
}
