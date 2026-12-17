<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    // Simpan / Perbarui Pengaturan Bengkel oleh Admin
    public function update(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Akses ditolak!'], 403);
        }

        $request->validate([
            'workshop_name'     => 'required|string|max:150',
            'address'           => 'nullable|string|max:500',
            'operational_hours' => 'required|string|max:150',
            'phone'             => 'required|string|max:30',
            'email'             => 'required|email|max:150',
            'instagram'         => 'nullable|string|max:100',
        ]);

        $setting = Setting::first();
        if (!$setting) {
            $setting = Setting::create($request->only([
                'workshop_name',
                'address',
                'operational_hours',
                'phone',
                'email',
                'instagram',
            ]));
        } else {
            $setting->update($request->only([
                'workshop_name',
                'address',
                'operational_hours',
                'phone',
                'email',
                'instagram',
            ]));
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Pengaturan bengkel berhasil disimpan ke database!',
            'setting' => $setting
        ]);
    }
}