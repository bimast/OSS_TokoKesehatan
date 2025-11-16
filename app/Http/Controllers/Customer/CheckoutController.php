<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Mail\OrderInvoiceEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $cart = Cart::where('user_id', $user->id)->with('items.product')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()
                ->route('customer.cart.index')
                ->with('error', 'Keranjang Anda kosong!');
        }

        return view('customer.checkout.index', compact('cart'));
    }

    public function process(Request $request)
    {
        // DUMMY PAYMENT MODE - Semua field opsional kecuali payment_method
        $validated = $request->validate([
            'payment_method' => 'required|in:onsite,mbanking,paypal',
            'bank_name' => 'nullable|string',
            'payment_proof' => 'nullable|image|mimes:jpeg,jpg,png,pdf|max:2048',
            'notes' => 'nullable|string',
            'shipping_address' => 'required|string',
            'phone' => 'required|string',
        ]);

        $user = Auth::user();
        $cart = Cart::where('user_id', $user->id)->with('items.product')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()
                ->route('customer.cart.index')
                ->with('error', 'Keranjang Anda kosong!');
        }

        DB::beginTransaction();
        try {
            // Create Order - LANGSUNG PAID (dummy payment)
            $order = Order::create([
                'user_id' => $user->id,
                'shop_id' => $cart->items->first()->product->shop_id,
                'total_amount' => $cart->total_price,
                'shipping_address' => $validated['shipping_address'],
                'phone' => $validated['phone'],
                'status' => 'paid', // LANGSUNG PAID
            ]);

            // Create Order Items
            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'qty' => $item->quantity, // Sesuai dengan migration: qty bukan quantity
                    'price' => $item->price,
                ]);

                // Update product stock
                $product = $item->product;
                $product->stock -= $item->quantity;
                $product->save();
            }

            // Handle payment proof upload (opsional)
            $paymentProofPath = null;
            if ($request->hasFile('payment_proof')) {
                $file = $request->file('payment_proof');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $paymentProofPath = $file->storeAs('payment_proofs', $fileName, 'public');
            }

            // Create Payment - LANGSUNG SUCCESS (dummy payment)
            $transactionRef = null;
            if ($validated['payment_method'] === 'onsite') {
                $transactionRef = 'ONSITE-' . strtoupper(uniqid());
            } elseif ($validated['payment_method'] === 'mbanking') {
                $transactionRef = 'MBANK-' . strtoupper(uniqid());
            } elseif ($validated['payment_method'] === 'paypal') {
                $transactionRef = 'PAYPAL-' . strtoupper(uniqid());
            }

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $validated['payment_method'],
                'bank_name' => $validated['bank_name'] ?? null,
                'payment_proof' => $paymentProofPath,
                'status' => 'success', // LANGSUNG SUCCESS
                'transaction_ref' => $transactionRef,
                'paid_at' => now(), // Set paid time
                'notes' => $validated['notes'] ?? null,
            ]);

            // Clear cart
            $cart->items()->delete();
            $cart->delete();

            DB::commit();

            // Send email with invoice PDF
            try {
                Mail::to($user->email)->send(new OrderInvoiceEmail($order));
            } catch (\Exception $e) {
                // Log error tapi jangan gagalkan transaksi
                \Log::error('Failed to send invoice email: ' . $e->getMessage());
            }

            // Redirect ke halaman order detail dengan pesan sukses
            return redirect()
                ->route('customer.orders.show', $order)
                ->with('success', 'Pembelian berhasil! Invoice telah dikirim ke email Anda (' . $user->email . ')');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }
}
