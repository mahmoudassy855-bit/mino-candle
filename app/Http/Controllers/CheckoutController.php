<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function show()
    {
        [$items, $subtotal, $shipping, $total] = CartController::cartItems();
        if (! $items) {
            return redirect()->route('cart');
        }

        return view('checkout', compact('items', 'subtotal', 'shipping', 'total'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'city' => 'nullable|string|max:60',
            'address' => 'required|string|max:500',
            'notes' => 'nullable|string|max:500',
        ], [
            'name.required' => 'اكتب اسمك بالكامل',
            'phone.required' => 'اكتب رقم الموبايل',
            'address.required' => 'اكتب العنوان بالتفصيل',
        ]);

        [$items, $subtotal, $shipping, $total] = CartController::cartItems();
        if (! $items) {
            return redirect()->route('cart');
        }

        $order = Order::create([
            'customer_id' => session('customer_id'),
            'customer_name' => $data['name'],
            'phone' => $data['phone'],
            'city' => $data['city'] ?? null,
            'address' => $data['address'],
            'notes' => $data['notes'] ?? null,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $total,
            'status' => 'new',
        ]);

        foreach ($items as $item) {
            $order->items()->create([
                'product_id' => $item['product']->id,
                'name' => $item['product']->name,
                'price' => $item['product']->price,
                'qty' => $item['qty'],
            ]);
        }

        session()->forget('cart');

        return redirect()->route('order.success', $order);
    }

    public function success(Order $order)
    {
        return view('success', compact('order'));
    }
}
