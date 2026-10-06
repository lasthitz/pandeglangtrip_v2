<?php

use App\Models\Booking;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Validation\ValidationException;
use Modules\Payments\Services\PaymentService;

// Runs in a separate PHP process to exercise independent MySQL connections.
require dirname(__DIR__, 2).'/vendor/autoload.php';
$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
$booking = Booking::findOrFail((int) $argv[1]);
$gate = $argv[2];
echo "READY\n";
flush();
$deadline = microtime(true) + 10;
while (! file_exists($gate)) {
    if (microtime(true) > $deadline) {
        fwrite(STDERR, "Gate timed out\n");
        exit(2);
    }
    usleep(10000);
    clearstatcache(true, $gate);
}
try {
    app(PaymentService::class)->confirm($booking->user, $booking, 'QRIS');
    echo "PAID\n";
} catch (ValidationException $error) {
    echo "REJECTED\n";
}
