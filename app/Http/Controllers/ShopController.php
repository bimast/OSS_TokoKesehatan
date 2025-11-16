<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        // Menampilkan daftar toko atau dashboard toko
        // return response()->json(['shops' => []]);
    }

    public function show($id)
    {
        // Detail toko berdasarkan ID
        // return response()->json(['shop' => ['id' => $id]]);
    }

    public function create(Request $request)
    {
        // Tambah toko baru
        // return response()->json(['message' => 'Shop created']);
    }

    public function update(Request $request, $id)
    {
        // Update data toko
        // return response()->json(['message' => 'Shop updated']);
    }

    public function destroy($id)
    {
        // Hapus toko
        // return response()->json(['message' => 'Shop deleted']);
    }
}
