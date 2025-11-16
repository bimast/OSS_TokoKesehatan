<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // Menampilkan semua produk
        // return response()->json(['products' => []]);
    }

    public function show($id)
    {
        // Detail produk berdasarkan ID
        // return response()->json(['product' => ['id' => $id]]);
    }

    public function store(Request $request)
    {
        // Tambah produk baru
        // return response()->json(['message' => 'Product added']);
    }

    public function update(Request $request, $id)
    {
        // Update produk
        // return response()->json(['message' => 'Product updated']);
    }

    public function destroy($id)
    {
        // Hapus produk
        // return response()->json(['message' => 'Product deleted']);
    }
}
