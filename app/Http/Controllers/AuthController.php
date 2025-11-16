<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // Validasi & simpan user baru
        // return response()->json(['message' => 'User registered']);
    }

    public function login(Request $request)
    {
        // Autentikasi user
        // return response()->json(['token' => 'JWT_TOKEN']);
    }

    public function logout()
    {
        // Hapus token sesi
        // return response()->json(['message' => 'User logged out']);
    }

    public function profile()
    {
        // Tampilkan profil user yang login
        // return response()->json(Auth::user());
    }
}
