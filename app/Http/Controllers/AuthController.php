<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Murid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Login guru pakai NIP + password → Sanctum token
    public function loginGuru(Request $request)
    {
        $request->validate([
            'nip' => 'required',
            'password' => 'required',
        ]);

        $guru = Guru::where('nip', $request->nip)->first();

        if (! $guru || ! Hash::check($request->password, $guru->password)) {
            return response()->json([
                'message' => 'NIP atau password salah.',
            ], 401);
        }

        $token = $guru->createToken('guru-token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'guru' => $guru,
        ]);
    }

    // Login murid pakai NIS + password → Sanctum token
    public function loginMurid(Request $request)
    {
        $request->validate([
            'nis' => 'required',
            'password' => 'required',
        ]);

        $murid = Murid::where('nis', $request->nis)->first();

        if (! $murid || ! Hash::check($request->password, $murid->password)) {
            return response()->json([
                'message' => 'NIS atau password salah.',
            ], 401);
        }

        $token = $murid->createToken('murid-token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'murid' => $murid,
        ]);
    }

    // Logout — revoke token Sanctum yang sedang dipakai
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil.',
        ]);
    }
}