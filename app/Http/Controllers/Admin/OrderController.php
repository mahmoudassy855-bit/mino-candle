<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items')->latest()->get();

        return view('admin.orders', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items');

        return view('admin.order', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $status = (string) $request->input('status');
        if (array_key_exists($status, Order::STATUSES)) {
            $order->update(['status' => $status]);
        }

        return back()->with('success', 'اتحدثت حالة الطلب');
    }
}
