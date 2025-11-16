<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        // Tampilkan isi keranjang user
        // return response()->json(['cart' => []]);
    }

    public function add(Request $request)
    {
        // Tambah produk ke keranjang
        // return response()->json(['message' => 'Product added to cart']);
    }

    public function remove($id)
    {
        // Hapus item dari keranjang
        // return response()->json(['message' => 'Product removed']);
    }

    public function clear()
    {
        // Kosongkan seluruh keranjang
        // return response()->json(['message' => 'Cart cleared']);
    }
}
