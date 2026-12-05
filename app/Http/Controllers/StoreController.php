<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function home()
    {
        $best = Product::active()->whereNotNull('badge')->orderBy('sort')->take(4)->get();

        return view('home', compact('best'));
    }

    public function shop(Request $request)
    {
        $query = Product::active();

        if ($q = trim((string) $request->query('q'))) {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                    ->orWhere('scent', 'like', "%{$q}%");
            });
        }

        match ($request->query('sort')) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            default => $query->orderBy('sort'),
        };

        $products = $query->get();

        return view('shop', compact('products'));
    }

    public function product(string $slug)
    {
        $product = Product::active()->where('slug', $slug)->firstOrFail();
        $related = Product::active()->where('id', '!=', $product->id)
            ->orderBy('sort')->take(4)->get();

        return view('product', compact('product', 'related'));
    }
}
