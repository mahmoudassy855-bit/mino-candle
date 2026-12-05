<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('sort')->get();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.form');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request, true);
        $data['slug'] = 'p' . time();
        $data['sort'] = $data['sort'] ?? ((Product::max('sort') ?? 0) + 1);
        $data['is_active'] = $request->boolean('is_active');
        $data['image'] = $this->storeImage($request);

        Product::create($data);

        return redirect()->route('admin.products')->with('success', 'اتضاف المنتج "' . $data['name'] . '"');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateData($request, false);
        unset($data['image']);
        $data['sort'] = $data['sort'] ?? $product->sort;
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $this->deleteImage($product);
            $data['image'] = $this->storeImage($request);
        }

        $product->update($data);

        return redirect()->route('admin.products')->with('success', 'اتعدل المنتج "' . $product->name . '"');
    }

    public function toggle(Product $product)
    {
        $product->update(['is_active' => ! $product->is_active]);

        return back()->with('success', $product->is_active ? 'المنتج ظاهر في المتجر' : 'المنتج اتخفى من المتجر');
    }

    public function destroy(Product $product)
    {
        $this->deleteImage($product);
        $product->delete();

        return back()->with('success', 'اتحذف المنتج');
    }

    private function validateData(Request $request, bool $imageRequired): array
    {
        return $request->validate([
            'name' => 'required|string|max:120',
            'scent' => 'nullable|string|max:120',
            'description' => 'nullable|string|max:1000',
            'burn_time' => 'nullable|string|max:60',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'badge' => 'nullable|string|max:60',
            'sort' => 'nullable|integer|min:0',
            'image' => ($imageRequired ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [
            'name.required' => 'اكتب اسم المنتج',
            'price.required' => 'اكتب السعر',
            'price.numeric' => 'السعر لازم يكون رقم',
            'image.required' => 'اختار صورة للمنتج',
            'image.image' => 'الملف لازم يكون صورة',
            'image.mimes' => 'الصورة لازم تكون jpg أو png أو webp',
            'image.max' => 'الصورة أكبر من ٤ ميجا',
        ]);
    }

    private function storeImage(Request $request): string
    {
        $file = $request->file('image');
        $name = time() . '-' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
        $file->move(public_path('images/products'), $name);

        return 'images/products/' . $name;
    }

    private function deleteImage(Product $product): void
    {
        if ($product->image && str_starts_with($product->image, 'images/products/')) {
            $path = public_path($product->image);
            if (file_exists($path)) {
                @unlink($path);
            }
        }
    }
}
