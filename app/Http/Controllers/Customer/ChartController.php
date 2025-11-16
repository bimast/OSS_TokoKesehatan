<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Chart;
use App\Models\ChartItem;
use App\Models\Product;

class ChartController extends Controller
{
    public function index()
    {
        $chart = Chart::firstOrCreate(['user_id' => Auth::id()]);
        $items = $chart->items()->with('product')->get();

        return view('customer.chart.index', compact('chart', 'items'));
    }

    public function add(Product $product)
    {
        $chart = Chart::firstOrCreate(['user_id' => Auth::id()]);

        $item = $chart->items()->where('product_id', $product->id)->first();
        if ($item) {
            $item->increment('qty');
        } else {
            $chart->items()->create([
                'product_id' => $product->id,
                'qty' => 1,
                'price' => $product->price,
            ]);
        }

        return back();
    }

    public function remove(ChartItem $item)
    {
        $item->delete();
        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function updateQty(Request $request, ChartItem $item)
    {
        $request->validate(['qty' => 'required|integer|min:1']);
        $item->update(['qty' => $request->qty]);

        return back()->with('success', 'Jumlah produk diperbarui.');
    }
}
