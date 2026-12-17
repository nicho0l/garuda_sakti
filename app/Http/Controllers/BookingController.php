<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // Tampilkan halaman booking khusus beserta kalender & ketersediaan slot jam
    public function create(Request $request)
    {
        $selectedPackage = $request->query('paket', 'Servis Umum');
        $services = Service::latest()->get();
        $promos = Promo::latest()->get();

        $user = Auth::user();
        $vehicles = $user ? $user->vehicles()->orderByDesc('is_default')->get() : collect();
        $defaultVehicle = $vehicles->first();

        return view('booking', compact('selectedPackage', 'services', 'promos', 'user', 'vehicles', 'defaultVehicle'));
    }

    // Ambil daftar jam yang sudah terpakai (bukan status 'ditolak') pada tanggal tertentu
    public function bookedSlots(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
        ]);

        $takenTimes = Booking::where('booking_date', $request->date)
            ->where('status', '!=', 'ditolak')
            ->pluck('booking_time')
            ->filter()
            ->values();

        return response()->json([
            'date'        => $request->date,
            'taken_slots' => $takenTimes,
        ]);
    }

    // Simpan Booking Baru dari Halaman Booking ke Database
    public function store(Request $request)
    {
        $request->validate([
            'customer_name'   => 'required|string|max:255',
            'nopol'           => 'required|string|max:20',
            'service_package' => 'required|string|max:255',
            'booking_date'    => 'required|date',
            'booking_time'    => 'required|string|max:30',
            'vehicle_name'    => 'nullable|string|max:100',
            'customer_phone'  => 'nullable|string|max:20',
        ]);

        // Cegah booking pada slot jam yang sudah terpakai di tanggal yang sama
        $alreadyBooked = Booking::where('booking_date', $request->booking_date)
            ->where('booking_time', $request->booking_time)
            ->where('status', '!=', 'ditolak')
            ->exists();

        if ($alreadyBooked) {
            return response()->json([
                'status'  => 'error',
                'message' => "Slot jam {$request->booking_time} pada tanggal {$request->booking_date} sudah penuh! Silakan pilih jam lain."
            ], 422);
        }

        // Generate Kode Booking Unik (contoh: #GSM-4921)
        $code = '#GSM-' . rand(1000, 9999);

        $booking = Booking::create([
            'booking_code'    => $code,
            'user_id'         => Auth::id(),
            'customer_name'   => $request->customer_name,
            'customer_phone'  => $request->customer_phone ?? (Auth::user()->phone ?? '-'),
            'vehicle_name'    => $request->vehicle_name ?? 'Kendaraan Pelanggan',
            'nopol'           => strtoupper($request->nopol),
            'service_package' => $request->service_package,
            'booking_date'    => $request->booking_date,
            'booking_time'    => $request->booking_time,
            'status'          => 'menunggu',
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => "Booking berhasil ($code) untuk {$request->booking_date} pukul {$request->booking_time}!",
            'booking' => $booking
        ]);
    }

    // Update Status Booking oleh Admin (Konfirmasi / Tolak / Selesai)
    public function updateStatus(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Akses ditolak!'], 403);
        }

        $request->validate([
            'status' => 'required|in:menunggu,antre,dikerjakan,selesai,ditolak'
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update(['status' => $request->status]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Status booking berhasil diperbarui menjadi ' . strtoupper($request->status)
        ]);
    }

    // Simpan Biaya Servis & Tandai Lunas oleh Admin
    public function updatePayment(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Akses ditolak!'], 403);
        }

        $request->validate([
            'total_price' => 'required|numeric|min:0',
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update([
            'total_price'    => $request->total_price,
            'payment_status' => 'lunas',
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Pembayaran berhasil disimpan & ditandai Lunas!'
        ]);
    }
}