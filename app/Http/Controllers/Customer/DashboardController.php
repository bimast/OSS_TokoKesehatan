<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Get all categories with product count for filter
        $categories = Category::withCount('products')->get();

        // Build query with relationships
        $query = Product::with(['category', 'shop']);

        // Filter by category if provided
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        // Get products with pagination
        $products = $query->latest()->paginate(8);

        // Get cart count for navbar (only if user is logged in)
        $cartCount = 0;
        if (Auth::check()) {
            $cart = Cart::where('user_id', Auth::id())->first();
            $cartCount = $cart ? $cart->items()->sum('quantity') : 0;
        }

        // Get selected category for UI
        $selectedCategory = $request->category;

        return view('customer.home', compact('products', 'cartCount', 'categories', 'selectedCategory'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'total_amount' => 'required|numeric|min:1',
        ]);

        Order::create([
            'user_id' => Auth::id(),
            'product_name' => $request->product_name,
            'total_amount' => $request->total_amount,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('customer.dashboard')
            ->with('success', 'Pesanan berhasil dibuat!');
    }
}
