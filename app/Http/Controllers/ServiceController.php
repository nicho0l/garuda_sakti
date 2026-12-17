<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    public function store(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Akses ditolak!'], 403);
        }

        $request->validate([
            'name'     => 'required|string|max:100',
            'duration' => 'required|string|max:50',
            'price'    => 'required|numeric|min:0',
            'icon'     => 'nullable|string|max:50',
        ]);

        $service = Service::create([
            'name'     => $request->name,
            'duration' => $request->duration,
            'price'    => $request->price,
            'icon'     => $request->icon ?? 'fa-screwdriver-wrench',
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Layanan baru berhasil ditambahkan!',
            'service' => $service
        ]);
    }

    public function destroy($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Akses ditolak!'], 403);
        }

        $service = Service::findOrFail($id);
        $service->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Layanan berhasil dihapus!'
        ]);
    }
}