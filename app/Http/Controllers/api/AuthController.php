<?php

namespace App\Http\Controllers\api;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;

class AuthController extends Controller
{
    public function login(Request $request)
{
    $request->validate([
        'nis' => 'required',
        'password' => 'required'
    ]);

    $siswa = Siswa::where('nis', $request->nis)->first();

    if (!$siswa || !Hash::check($request->password, $siswa->password)) {
        return response()->json(['message' => 'Login gagal'], 401);
    }

    $token = $siswa->createToken('api-token')->plainTextToken;

    return response()->json([
        'token' => $token,
        'siswa' => $siswa
    ]);
}

public function logout(Request $request)
{
    $request->user()->currentAccessToken()->delete();
    return response()->json(['message' => 'Logout berhasil']);
}

}
