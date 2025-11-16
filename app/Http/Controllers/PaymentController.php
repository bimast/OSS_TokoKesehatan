<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function createPayment(Request $request)
    {
        // Inisiasi pembayaran (misalnya Midtrans/Stripe)
        // return response()->json(['payment_url' => 'https://example.com/pay']);
    }

    public function callback(Request $request)
    {
        // Callback dari gateway pembayaran
        // return response()->json(['message' => 'Payment verified']);
    }

    public function history()
    {
        // Riwayat pembayaran user
        // return response()->json(['payments' => []]);
    }
}
