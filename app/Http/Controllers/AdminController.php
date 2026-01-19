<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $products = Product::paginate(5); // show 10 records per page
        return view('admin.dashboard', compact('products'));
    }

    public function ordersList()
    {
        $orders = Order::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.orders', compact('orders'));
    }
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:shipping,delivered',
        ]);

        // Update only based on button clicked
        if ($request->status === 'shipping') {
            $order->update([
                'status' => 'shipping',
                // payment_status remains unchanged
            ]);
        } elseif ($request->status === 'delivered') {
            $order->update([
                'status' => 'delivered',
                'payment_status' => 'paid',
            ]);
        }

        return back()->with('success', 'Order status updated successfully!');
    }
    public function markPaid(Order $order)
    {
        // Update only payment_status
        $order->update([
            'payment_status' => 'paid',
        ]);

        return back()->with('success', 'Payment marked as paid!');
    }
}
