<?php

namespace App\Helpers;

use App\Models\Booking;

class WhatsAppHelper
{
    /**
     * Normalisasi nomor HP ke format internasional Indonesia (628xxxx).
     */
    public static function normalizePhone(?string $phone): ?string
    {
        if (!$phone) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $phone);
        if ($digits === '' || $digits === '0') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }

    /**
     * URL WhatsApp untuk Konfirmasi Booking.
     */
    public static function confirmBookingUrl(Booking $booking, ?object $setting = null): ?string
    {
        $phone = self::normalizePhone($booking->customer_phone ?? $booking->user?->phone);
        if (!$phone) {
            return null;
        }

        $bengkel = $setting->workshop_name ?? 'Garuda Sakti Motor';
        $customer = $booking->customer_name ?? ($booking->user?->name ?? 'Kak');
        $vehicle = $booking->vehicle_name ?? 'Kendaraan';
        $plate = $booking->nopol ?? '-';
        $service = $booking->service_package ?? 'Servis Bengkel';
        $code = $booking->booking_code ?? ('#' . $booking->id);

        $message = "Halo {$customer}, booking servis Anda di *{$bengkel}* sudah dikonfirmasi.\n"
            . "Kode Booking: {$code}\n"
            . "Layanan: {$service}\n"
            . "Kendaraan: {$vehicle} ({$plate})\n"
            . "Jadwal: {$booking->booking_date} pukul {$booking->booking_time}\n\n"
            . "Mohon datang 10-15 menit sebelum jadwal. Terima kasih.";

        return 'https://wa.me/' . $phone . '?text=' . rawurlencode($message);
    }

    /**
     * URL WhatsApp untuk Notifikasi Pengerjaan Selesai.
     */
    public static function serviceDoneUrl(Booking $booking, ?object $setting = null): ?string
    {
        $phone = self::normalizePhone($booking->customer_phone ?? $booking->user?->phone);
        if (!$phone) {
            return null;
        }

        $bengkel = $setting->workshop_name ?? 'Garuda Sakti Motor';
        $customer = $booking->customer_name ?? ($booking->user?->name ?? 'Kak');
        $vehicle = $booking->vehicle_name ?? 'Kendaraan';
        $plate = $booking->nopol ?? '-';
        $code = $booking->booking_code ?? ('#' . $booking->id);
        $total = 'Rp ' . number_format((float) ($booking->total_price ?? 0), 0, ',', '.');

        $message = "Halo {$customer}, pengerjaan servis *{$vehicle}* ({$plate}) di *{$bengkel}* sudah selesai.\n"
            . "Kode Booking: {$code}\n"
            . "Total tagihan: {$total}\n"
            . "Silakan konfirmasi ke kasir untuk penyelesaian pembayaran & pengambilan unit.";

        return 'https://wa.me/' . $phone . '?text=' . rawurlencode($message);
    }

    /**
     * URL WhatsApp untuk Kirim Struk Lunas.
     */
    public static function paidReceiptUrl(Booking $booking, ?object $setting = null): ?string
    {
        $phone = self::normalizePhone($booking->customer_phone ?? $booking->user?->phone);
        if (!$phone) {
            return null;
        }

        $bengkel = $setting->workshop_name ?? 'Garuda Sakti Motor';
        $customer = $booking->customer_name ?? ($booking->user?->name ?? 'Kak');
        $code = $booking->booking_code ?? ('#' . $booking->id);
        $total = 'Rp ' . number_format((float) ($booking->total_price ?? 0), 0, ',', '.');

        $message = "Terima kasih {$customer}, pembayaran servis di *{$bengkel}* telah *LUNAS*.\n"
            . "Kode Booking: {$code}\n"
            . "Total Bayar: {$total}";

        return 'https://wa.me/' . $phone . '?text=' . rawurlencode($message);
    }
}