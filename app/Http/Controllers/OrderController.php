<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        // Tampilkan semua pesanan user
        // return response()->json(['orders' => []]);
    }

    public function store(Request $request)
    {
        // Buat pesanan baru dari cart
        // return response()->json(['message' => 'Order placed']);
    }

    public function show($id)
    {
        // Detail pesanan berdasarkan ID
        // return response()->json(['order' => ['id' => $id]]);
    }

    public function updateStatus(Request $request, $id)
    {
        // Update status pesanan (admin atau penjual)
        // return response()->json(['message' => 'Order status updated']);
    }
}
