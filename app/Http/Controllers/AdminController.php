<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Statistik penjualan, user, produk, dsb.
        // return response()->json(['dashboard' => []]);
    }

    public function users()
    {
        // Tampilkan semua user
        // return response()->json(['users' => []]);
    }

    public function orders()
    {
        // Daftar semua pesanan
        // return response()->json(['orders' => []]);
    }

    public function products()
    {
        // Kelola produk secara global
        // return response()->json(['products' => []]);
    }
}
