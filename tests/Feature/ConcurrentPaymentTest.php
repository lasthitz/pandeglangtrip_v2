<?php

namespace Tests\Feature;

use App\Models\DestinationTicket;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Str;
use Modules\Bookings\Services\BookingService;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class ConcurrentPaymentTest extends TestCase
{
    public function test_two_processes_competing_for_last_seats_commit_only_one_payment(): void
    {
        $suffix = (string) Str::ulid();
        $owner = User::create(['name' => 'Concurrency Owner', 'email' => 'owner-'.$suffix.'@example.com', 'password' => 'password', 'role' => 'pengelola']);
        $traveler = User::create(['name' => 'Concurrency Traveler', 'email' => 'traveler-'.$suffix.'@example.com', 'password' => 'password', 'role' => 'wisatawan']);
        $product = DestinationTicket::create(['owner_id' => $owner->id, 'name' => 'Concurrent Test', 'description' => 'Concurrency fixture', 'location' => 'Test', 'price' => 10000, 'is_active' => true]);
        $schedule = $product->schedules()->create(['visit_date' => today()->addDay(), 'open_time' => '08:00', 'close_time' => '17:00', 'quota' => 2, 'remaining_quota' => 2, 'is_active' => true]);
        $gate = storage_path('framework/testing/payment-gate-'.$suffix);
        $processes = [];
        try {
            $first = app(BookingService::class)->create($traveler, $product, $schedule->id, 2);
            $second = app(BookingService::class)->create($traveler, $product, $schedule->id, 2);
            foreach ([$first, $second] as $booking) {
                $process = new Process([PHP_BINARY, base_path('tests/Support/confirm_payment.php'), (string) $booking->id, $gate], base_path(), timeout: 15);
                $process->start();
                $processes[] = $process;
            }
            $deadline = microtime(true) + 10;
            do {
                $ready = count(array_filter($processes, fn ($p) => str_contains($p->getOutput(), 'READY')));
                if ($ready === 2) {
                    break;
                }
                if (microtime(true) > $deadline) {
                    $this->fail('Both payment workers did not become ready: '.implode("\n", array_map(fn ($p) => $p->getErrorOutput(), $processes)));
                }
                usleep(10000);
            } while (true);
            touch($gate);
            foreach ($processes as $process) {
                $process->wait();
                $this->assertTrue($process->isSuccessful(), $process->getErrorOutput());
            }
            $output = implode("\n", array_map(fn ($p) => $p->getOutput(), $processes));
            $this->assertEquals(1, substr_count($output, "PAID\n"));
            $this->assertEquals(1, substr_count($output, "REJECTED\n"));
            $this->assertEquals(0, $schedule->fresh()->remaining_quota);
            $this->assertEquals(1, $product->bookings()->where('status', 'PAID')->count());
            $this->assertEquals(1, $product->bookings()->where('status', 'PENDING')->count());
            $this->assertEquals(1, Payment::whereIn('booking_id', [$first->id, $second->id])->where('status', 'PAID')->whereNotNull('paid_at')->count());
        } finally {
            foreach ($processes as $process) {
                if ($process->isRunning()) {
                    $process->stop();
                }
            }
            if (file_exists($gate)) {
                unlink($gate);
            }
            $product->bookings()->delete();
            $product->delete();
            $traveler->delete();
            $owner->delete();
        }
    }
}
