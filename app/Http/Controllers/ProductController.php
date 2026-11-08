<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display products.
     */
    public function index()
    {
        $products = Product::with('category')
            ->latest()
            ->paginate(10);

        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Store a new product.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'price' => ['required', 'numeric', 'min:0'],
            'unit' => [
                'required',
                Rule::in(['pcs', 'box', 'set', 'meter', 'feet', 'kilo', 'pairs']),
            ],
            'category_id' => ['required', 'exists:categories,id'],
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('products', 'public');
        }

        Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product added successfully!');
    }

    public function update(Request $request, Product $product)
    {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'description' => ['nullable', 'string', 'max:2000'],
        'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        'price' => ['required', 'numeric', 'min:0'],
        'unit' => ['required', Rule::in([
            'pcs', 'box', 'set', 'meter', 'feet', 'kilo', 'pairs'
        ])],
        'category_id' => ['required', 'exists:categories,id'],
    ]);

    if ($request->hasFile('photo')) {
        if ($product->photo) {
            Storage::disk('public')->delete($product->photo);
        }

        $validated['photo'] = $request->file('photo')->store('products', 'public');
    }

    $product->update($validated);

    return redirect()
        ->route('products.index')
        ->with('success', 'Product updated successfully!');
    }

    /**
     * Delete a product.
     */
    public function destroy(Product $product)
    {
        if ($product->photo) {
    Storage::disk('public')->delete($product->photo);
    }

    $product->delete();

    return redirect()
        ->route('products.index')
        ->with('success', 'Product deleted successfully!');
    }
}