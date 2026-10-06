<?php

namespace Modules\Pengelola\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

abstract class ScheduleManagementController extends Controller
{
    protected string $model;

    protected string $kind;

    protected function owned(Request $request, int $id, bool $lock = false)
    {
        return $this->model::ownedBy($request->user()->id)->when($lock, fn ($q) => $q->lockForUpdate())->findOrFail($id);
    }

    protected function data(Request $request, bool $creating): array
    {
        $rules = ['quota' => 'required|integer|min:1|max:1000000', 'is_active' => 'required|boolean'];
        $dateRule = 'required|date_format:Y-m-d'.($creating ? '|after_or_equal:today' : '');
        $rules += $this->kind === 'destinations' ? ['visit_date' => $dateRule, 'open_time' => 'required|date_format:H:i', 'close_time' => 'required|date_format:H:i|after:open_time'] : ['start_date' => $dateRule, 'end_date' => 'required|date_format:Y-m-d|after_or_equal:start_date', 'departure_time' => 'required|date_format:H:i'];

        return $request->validate($rules);
    }

    public function index(Request $request, int $product)
    {
        $product = $this->owned($request, $product);
        $schedules = $product->schedules()->orderByDesc($this->kind === 'destinations' ? 'visit_date' : 'start_date')->paginate(15);

        return view('pengelola::schedules.index', compact('product', 'schedules') + ['kind' => $this->kind]);
    }

    public function create(Request $request, int $product)
    {
        return view('pengelola::schedules.form', ['product' => $this->owned($request, $product), 'schedule' => null, 'kind' => $this->kind]);
    }

    public function store(Request $request, int $product)
    {
        $this->owned($request, $product);
        $data = $this->data($request, true);
        DB::transaction(fn () => $this->owned($request, $product, true)->schedules()->create($data + ['remaining_quota' => $data['quota']]));

        return redirect()->route('pengelola.'.$this->kind.'.schedules.index', $product)->with('status', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Request $request, int $product, int $schedule)
    {
        $product = $this->owned($request, $product);
        $schedule = $product->schedules()->findOrFail($schedule);

        return view('pengelola::schedules.form', compact('product', 'schedule') + ['kind' => $this->kind]);
    }

    public function update(Request $request, int $product, int $schedule)
    {
        $this->owned($request, $product)->schedules()->findOrFail($schedule);
        $data = $this->data($request, false);
        DB::transaction(function () use ($request, $product, $schedule, $data) {
            $item = $this->owned($request, $product, true)->schedules()->lockForUpdate()->findOrFail($schedule);
            $sold = $item->quota - $item->remaining_quota;
            if ($data['quota'] < $sold) {
                throw ValidationException::withMessages(['quota' => 'Kuota tidak boleh lebih kecil dari jumlah peserta yang sudah dibayar ('.$sold.').']);
            }
            if ($item->bookings()->exists()) {
                foreach ($data as $field => $value) {
                    if (in_array($field, ['quota', 'is_active'])) {
                        continue;
                    }
                    $old = $item->getRawOriginal($field);
                    if (in_array($field, ['open_time', 'close_time', 'departure_time'])) {
                        $old = substr($old, 0, 5);
                    }
                    if ($old !== $value) {
                        throw ValidationException::withMessages([$field => 'Tanggal dan waktu jadwal dengan pemesanan tidak dapat diubah.']);
                    }
                }
            }
            $item->update($data + ['remaining_quota' => $data['quota'] - $sold]);
        });

        return redirect()->route('pengelola.'.$this->kind.'.schedules.index', $product)->with('status', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Request $request, int $product, int $schedule)
    {
        DB::transaction(function () use ($request, $product, $schedule) {
            $item = $this->owned($request, $product, true)->schedules()->lockForUpdate()->findOrFail($schedule);
            if ($item->bookings()->exists()) {
                throw ValidationException::withMessages(['schedule' => 'Jadwal memiliki pemesanan. Nonaktifkan jadwal untuk menjaga riwayat transaksi.']);
            }
            $item->delete();
        });

        return back()->with('status', 'Jadwal berhasil dihapus.');
    }
}
