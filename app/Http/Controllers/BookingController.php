<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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

        // Generate nomor antrean harian 1..100 (reset otomatis tiap ganti hari)
        $booking = DB::transaction(function () use ($request, $code) {
            $queueDate = $request->booking_date;
            $lastQueue = Booking::where('queue_date', $queueDate)
                ->lockForUpdate()
                ->max('queue_number');

            $nextQueue = ($lastQueue ?? 0) + 1;

            if ($nextQueue > 100) {
                throw new \RuntimeException('Kuota nomor antrean harian (1-100) untuk tanggal ini sudah penuh.');
            }

            return Booking::create([
                'booking_code'    => $code,
                'user_id'         => Auth::id(),
                'customer_name'   => $request->customer_name,
                'customer_phone'  => $request->customer_phone ?? (Auth::user()->phone ?? '-'),
                'vehicle_name'    => $request->vehicle_name ?? 'Kendaraan Pelanggan',
                'nopol'           => strtoupper($request->nopol),
                'service_package' => $request->service_package,
                'booking_date'    => $request->booking_date,
                'queue_date'      => $queueDate,
                'queue_number'    => $nextQueue,
                'booking_time'    => $request->booking_time,
                'status'          => 'menunggu',
            ]);
        });

        return response()->json([
            'status'  => 'success',
            'message' => "Booking berhasil ($code, No. Antre #" . str_pad((string) $booking->queue_number, 2, '0', STR_PAD_LEFT) . ") untuk {$request->booking_date} pukul {$request->booking_time}!",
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

        // Batasi maksimal 5 antrean aktif berstatus 'dikerjakan' secara bersamaan
        if ($request->status === 'dikerjakan' && $booking->status !== 'dikerjakan') {
            $activeWorkingCount = Booking::where('status', 'dikerjakan')->count();
            if ($activeWorkingCount >= 5) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Slot pengerjaan penuh! Maksimal 5 antrean yang dapat dikerjakan bersamaan.'
                ], 422);
            }
        }

        $booking->update(['status' => $request->status]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Status booking berhasil diperbarui menjadi ' . strtoupper($request->status)
        ]);
    }

    // Data papan antrean langsung (maks. 5 unit dikerjakan + daftar antre hari ini)
    public function liveQueue(Request $request)
    {
        $queueDate = $request->query('date', now()->toDateString());

        $working = Booking::where('status', 'dikerjakan')
            ->orderBy('queue_date')
            ->orderBy('queue_number')
            ->orderBy('updated_at')
            ->limit(5)
            ->get()
            ->map(function ($b) {
                $num = $b->queue_number ? str_pad((string) $b->queue_number, 2, '0', STR_PAD_LEFT) : '--';
                return [
                    'id'              => $b->id,
                    'queue_number'    => $b->queue_number,
                    'queue_label'     => '#' . $num,
                    'booking_code'    => $b->booking_code,
                    'vehicle_name'    => $b->vehicle_name ?? 'Kendaraan',
                    'nopol_masked'    => self::maskPlate($b->nopol),
                    'service_package' => $b->service_package,
                    'status'          => $b->status,
                ];
            })
            ->values();

        $waiting = Booking::where('queue_date', $queueDate)
            ->where('status', 'antre')
            ->orderBy('queue_number')
            ->limit(10)
            ->get()
            ->map(function ($b) {
                $num = $b->queue_number ? str_pad((string) $b->queue_number, 2, '0', STR_PAD_LEFT) : '--';
                return [
                    'id'           => $b->id,
                    'queue_number' => $b->queue_number,
                    'queue_label'  => '#' . $num,
                    'nopol_masked' => self::maskPlate($b->nopol),
                    'status'       => $b->status,
                ];
            })
            ->values();

        return response()->json([
            'date'           => $queueDate,
            'max_slots'      => 5,
            'working_count'  => $working->count(),
            'waiting_count'  => Booking::where('queue_date', $queueDate)->where('status', 'antre')->count(),
            'working_queues' => $working,
            'waiting_queues' => $waiting,
        ]);
    }

    private static function maskPlate(?string $nopol): string
    {
        if (!$nopol) {
            return '-';
        }
        $parts = preg_split('/\s+/', strtoupper(trim($nopol)));
        if (count($parts) >= 2) {
            return $parts[0] . ' •••• ' . ($parts[count($parts) - 1] ?? '');
        }
        return substr($nopol, 0, 2) . '•••';
    }

    // Simpan Biaya Servis & Tandai Lunas oleh Admin
    public function updatePayment(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Akses ditolak!'], 403);
        }

        $request->validate([
            'total_price'              => 'required|numeric|min:0',
            'payment_method'           => 'nullable|string|max:50',
            'invoice_items'            => 'nullable|array',
            'invoice_items.*.name'     => 'required_with:invoice_items|string|max:255',
            'invoice_items.*.type'     => 'nullable|in:jasa,part',
            'invoice_items.*.qty'      => 'required_with:invoice_items|integer|min:1',
            'invoice_items.*.price'    => 'required_with:invoice_items|numeric|min:0',
            'invoice_items.*.subtotal' => 'nullable|numeric|min:0',
        ]);

        $booking = Booking::findOrFail($id);

        if ($booking->payment_status === 'lunas') {
            return response()->json([
                'status'  => 'error',
                'message' => 'Transaksi ini sudah LUNAS dan terkunci.'
            ], 409);
        }

        $items = $request->invoice_items;
        if (!empty($items)) {
            $items = array_values(array_map(function ($it) {
                $qty = (int) ($it['qty'] ?? 1);
                $price = (float) ($it['price'] ?? 0);
                return [
                    'name'     => $it['name'],
                    'type'     => $it['type'] ?? 'jasa',
                    'qty'      => $qty,
                    'price'    => $price,
                    'subtotal' => (float) ($it['subtotal'] ?? ($qty * $price)),
                ];
            }, $items));
        }

        $booking->update([
            'total_price'    => $request->total_price,
            'payment_status' => 'lunas',
            'payment_method' => $request->payment_method ?? 'Tunai',
            'invoice_items'  => $items,
            'paid_at'        => now(),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Pembayaran berhasil disimpan, dikunci Lunas, & rincian invoice tersimpan!'
        ]);
    }
}