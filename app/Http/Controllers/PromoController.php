<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PromoController extends Controller
{
    public function store(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Akses ditolak!'], 403);
        }

        $request->validate([
            'badge'       => 'required|string|max:50',
            'title'       => 'required|string|max:100',
            'description' => 'required|string|max:255',
        ]);

        $promo = Promo::create([
            'badge'       => strtoupper($request->badge),
            'title'       => $request->title,
            'description' => $request->description,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Promo baru berhasil ditambahkan!',
            'promo'   => $promo
        ]);
    }

    public function destroy($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Akses ditolak!'], 403);
        }

        $promo = Promo::findOrFail($id);
        $promo->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Promo berhasil dihapus!'
        ]);
    }
}