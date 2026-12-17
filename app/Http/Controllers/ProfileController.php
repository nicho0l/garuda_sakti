<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // Tampilkan halaman profil (logins.blade.php) beserta kendaraan & riwayat booking dari DB
    public function index()
    {
        $user = Auth::user()->load(['vehicles', 'bookings' => function ($q) {
            $q->latest();
        }]);
        return view('logins', compact('user'));
    }

    // Update Data Akun (Nama, Email, WhatsApp)
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Profil berhasil diperbarui!',
            'user'    => $user
        ]);
    }

    // Upload Foto Profil
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $user = Auth::user();

        // Hapus foto lama jika ada
        if ($user->avatar && Storage::disk('public')->exists(str_replace('/storage/', '', $user->avatar))) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $user->avatar));
        }

        // Simpan foto baru ke storage/app/public/avatars
        $path = $request->file('avatar')->store('avatars', 'public');
        $avatarUrl = '/storage/' . $path;

        $user->update(['avatar' => $avatarUrl]);

        return response()->json([
            'status'     => 'success',
            'message'    => 'Foto profil berhasil diperbarui!',
            'avatar_url' => $avatarUrl
        ]);
    }

    // Tambah Kendaraan Baru
    public function storeVehicle(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:100',
            'nopol' => 'required|string|max:20',
            'year'  => 'required|string|max:4',
        ]);

        $user = Auth::user();
        $isFirst = $user->vehicles()->count() === 0;

        $vehicle = $user->vehicles()->create([
            'name'       => $request->name,
            'nopol'      => strtoupper($request->nopol),
            'year'       => $request->year,
            'is_default' => $isFirst,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Kendaraan berhasil ditambahkan!',
            'vehicle' => $vehicle
        ]);
    }

    // Set Kendaraan Utama
    public function setDefaultVehicle($id)
    {
        $user = Auth::user();

        // Reset semua kendaraan user menjadi false
        $user->vehicles()->update(['is_default' => false]);

        // Set kendaraan yang dipilih menjadi true
        $vehicle = $user->vehicles()->where('id', $id)->firstOrFail();
        $vehicle->update(['is_default' => true]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Kendaraan utama berhasil diubah!'
        ]);
    }

    // Hapus Kendaraan (Melengkapi CRUD Kendaraan)
    public function destroyVehicle($id)
    {
        $user = Auth::user();
        $vehicle = $user->vehicles()->where('id', $id)->firstOrFail();
        $wasDefault = $vehicle->is_default;
        $vehicle->delete();

        // Jika yang dihapus adalah kendaraan utama, jadikan kendaraan lain yang tersisa sebagai utama
        if ($wasDefault) {
            $nextVehicle = $user->vehicles()->first();
            if ($nextVehicle) {
                $nextVehicle->update(['is_default' => true]);
            }
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Kendaraan berhasil dihapus!'
        ]);
    }
}