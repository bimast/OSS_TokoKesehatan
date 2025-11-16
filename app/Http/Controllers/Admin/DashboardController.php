<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;
use App\Models\Shop;
use App\Models\Cart;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $totalUsers = User::count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalVendors = User::where('role', 'vendor')->count();
        $totalAdmins = User::where('role', 'admin')->count();

        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalShops = Shop::count();
        $totalOrders = Order::count();

        // Produk dengan stok rendah (< 10)
        $lowStockProducts = Product::where('stock', '<', 10)
            ->with(['category', 'shop'])
            ->orderBy('stock', 'asc')
            ->limit(5)
            ->get();

        // User terbaru
        $recentUsers = User::latest()
            ->limit(5)
            ->get();

        // Produk terbaru
        $recentProducts = Product::with(['category', 'shop'])
            ->latest()
            ->limit(5)
            ->get();

        // Statistik per kategori
        $categoryStats = Category::withCount('products')
            ->orderBy('products_count', 'desc')
            ->get();

        // Total revenue (menggunakan total_amount)
        $totalRevenue = Order::sum('total_amount') ?? 0;

        // Orders by status
        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'paid')->count();
        $completedOrders = Order::where('status', 'shipped')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalCustomers',
            'totalVendors',
            'totalAdmins',
            'totalProducts',
            'totalCategories',
            'totalShops',
            'totalOrders',
            'lowStockProducts',
            'recentUsers',
            'recentProducts',
            'categoryStats',
            'totalRevenue',
            'pendingOrders',
            'processingOrders',
            'completedOrders',
            'cancelledOrders'
        ));
    }
}
