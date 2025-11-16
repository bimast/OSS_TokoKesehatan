<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with(['items.product', 'payment'])
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        // Check if order belongs to current user
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $order->load(['items.product', 'payment', 'shop']);

        return view('customer.orders.show', compact('order'));
    }

    public function downloadInvoice(Order $order)
    {
        // Check if order belongs to current user
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $order->load(['items.product', 'payment', 'shop', 'user']);

        // Generate PDF
        $pdf = Pdf::loadView('customer.orders.invoice', compact('order'));

        // Set paper size and orientation
        $pdf->setPaper('a4', 'portrait');

        // Download PDF with filename
        $filename = 'Invoice-' . $order->id . '-' . date('Ymd') . '.pdf';

        return $pdf->download($filename);
    }
}
