<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public const FREE_SHIPPING_FROM = 500;
    public const SHIPPING_COST = 50;

    // بيرجع المنتجات الموجودة في السلة مع الكميات والمجموع
    public static function cartItems(): array
    {
        $cart = session('cart', []);
        $items = [];
        $subtotal = 0;

        if ($cart) {
            $products = Product::active()->whereIn('id', array_keys($cart))->get()->keyBy('id');
            foreach ($cart as $id => $qty) {
                if (! isset($products[$id])) {
                    continue;
                }
                $p = $products[$id];
                $items[] = ['product' => $p, 'qty' => $qty];
                $subtotal += $p->price * $qty;
            }
        }

        $shipping = ($subtotal === 0 || $subtotal >= self::FREE_SHIPPING_FROM) ? 0 : self::SHIPPING_COST;

        return [$items, $subtotal, $shipping, $subtotal + $shipping];
    }

    public function index()
    {
        [$items, $subtotal, $shipping, $total] = self::cartItems();

        return view('cart', compact('items', 'subtotal', 'shipping', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $qty = max(1, min(10, (int) $request->input('qty', 1)));
        $cart = session('cart', []);
        $cart[$product->id] = min(10, ($cart[$product->id] ?? 0) + $qty);
        session(['cart' => $cart]);

        return back()->with('success', 'اتضافت "' . $product->name . '" للسلة');
    }

    public function update(Request $request, Product $product)
    {
        $qty = (int) $request->input('qty', 1);
        $cart = session('cart', []);

        if ($qty <= 0) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = min(10, $qty);
        }
        session(['cart' => $cart]);

        return back();
    }

    public function remove(Product $product)
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return back()->with('success', 'اتحذفت من السلة');
    }
}
