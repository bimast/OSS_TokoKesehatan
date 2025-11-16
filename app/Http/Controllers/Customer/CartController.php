<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
        $items = $cart->items()->with('product')->get();

        return view('customer.cart.index', compact('cart', 'items'));
    }

    public function add(Product $product)
    {
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

        $item = $cart->items()->where('product_id', $product->id)->first();
        if ($item) {
            $item->increment('quantity');
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => 1,
                'price' => $product->price,
            ]);
        }

        return back();
    }
    
    public function remove(CartItem $item)
    {
        $item->delete();
        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function updateQuantity(Request $request, CartItem $item)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        if ($request->quantity > $item->product->stock) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        $item->update(['quantity' => $request->quantity]);

        return back();
    }

    public function clear()
    {
        $cart = Cart::where('user_id', Auth::id())->first();
        if ($cart) {
            $cart->items()->delete();
        }

        return back()->with('success', 'Keranjang berhasil dikosongkan.');
    }
}
