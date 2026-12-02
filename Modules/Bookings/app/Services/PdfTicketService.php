<?php

namespace Modules\Bookings\Services;

use App\Models\Booking;
use App\Models\Payment;

/**
 * Generates printable/downloadable PDF 1.4 E-Ticket binaries for PAID bookings.
 */
class PdfTicketService
{
    public function generatePdfETicket(Booking $booking, ?Payment $payment = null): string
    {
        $booking->loadMissing(['user', 'bookable', 'schedule', 'payment']);
        $payment = $payment ?? $booking->payment;

        $productName = $this->sanitizeAscii((string) ($booking->bookable?->name ?? '-'));
        $productType = $booking->bookable_type === 'tour' ? 'Paket Tur Wisata' : 'Tiket Destinasi Harian';
        $location = $this->sanitizeAscii((string) ($booking->bookable?->location ?? 'Kabupaten Pandeglang, Banten'));
        $traveler = $this->sanitizeAscii((string) ($booking->user?->name ?? '-'));
        $schedule = $this->sanitizeAscii((string) ($booking->schedule?->label ?? '-'));
        if ($booking->bookable_type === 'tour' && $booking->schedule?->end_date) {
            $schedule .= ' s.d. '.$booking->schedule->end_date->format('d M Y');
        }
        $paidAt = $payment?->paid_at ? $payment->paid_at->format('d M Y H:i') : '-';
        $method = $payment ? str_replace('_', ' ', (string) $payment->payment_method) : '-';
        $total = 'Rp '.number_format((float) $booking->total_price, 0, ',', '.');

        $stream = implode("\n", [
            'q',
            '0.122 0.302 0.471 rg 50 755 495 45 re f',
            'BT /F2 16 Tf 1 1 1 rg 65 776 Td (PANDEGLANGTRIP - E-TICKET DIGITAL) Tj ET',
            '0.85 0.88 0.92 RG 1 w 50 470 495 280 re S',
            'BT /F2 12 Tf 0 0 0 rg 65 725 Td (BUKTI PEMESANAN LAYANAN WISATA) Tj ET',
            '0.75 0.78 0.82 RG 0.8 w 65 715 m 530 715 l S',
            $this->textLine(65, 692, 'F2', 10, 'Kode Pemesanan : '.$this->escapePdf($booking->booking_code)),
            $this->textLine(65, 672, 'F1', 10, 'Jenis Layanan  : '.$this->escapePdf($productType)),
            $this->textLine(65, 652, 'F2', 11, 'Objek / Paket  : '.$this->escapePdf($productName)),
            $this->textLine(65, 632, 'F1', 10, 'Lokasi         : '.$this->escapePdf($location)),
            $this->textLine(65, 612, 'F1', 10, 'Nama Wisatawan : '.$this->escapePdf($traveler)),
            $this->textLine(65, 592, 'F1', 10, 'Jadwal         : '.$this->escapePdf($schedule)),
            $this->textLine(65, 572, 'F1', 10, 'Jumlah Peserta : '.$booking->quantity.' orang'),
            $this->textLine(65, 552, 'F1', 10, 'Metode Bayar   : '.$this->escapePdf($method).' (Simulasi Internal)'),
            $this->textLine(65, 532, 'F2', 10, 'Status Tiket   : TERBAYAR ('.$this->escapePdf($paidAt).')'),
            '0.75 0.78 0.82 RG 0.8 w 65 516 m 530 516 l S',
            'BT /F2 12 Tf 0.08 0.45 0.28 rg 65 494 Td (Total Dibayar  : '.$this->escapePdf($total).') Tj ET',
            $this->textLine(50, 445, 'F1', 9, 'Tunjukkan dokumen E-Ticket ini saat check-in di lokasi wisata Kabupaten Pandeglang.'),
            $this->textLine(50, 430, 'F1', 9, 'Diterbitkan otomatis oleh sistem PandeglangTrip setelah konfirmasi pembayaran.'),
            'Q',
        ]);

        $objects = [
            1 => "<< /Type /Catalog /Pages 2 0 R >>",
            2 => "<< /Type /Pages /Kids [3 0 R] /Count 1 >>",
            3 => "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R /F2 6 0 R >> >> >>",
            4 => "<< /Length ".strlen($stream)." >>\nstream\n".$stream."\nendstream",
            5 => "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>",
            6 => "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }
        $xrefPos = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefPos}\n%%EOF\n";

        return $pdf;
    }

    private function textLine(int $x, int $y, string $font, int $size, string $text): string
    {
        return "BT /{$font} {$size} Tf 0.1 0.1 0.1 rg {$x} {$y} Td ({$text}) Tj ET";
    }

    private function sanitizeAscii(string $value): string
    {
        $clean = preg_replace('/[^\x20-\x7E]/', ' ', $value) ?? '';

        return trim(preg_replace('/\s+/', ' ', $clean) ?? '');
    }

    private function escapePdf(string $value): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $value);
    }
}
