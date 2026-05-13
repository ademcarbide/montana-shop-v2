<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

 public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|integer',
        'rating' => 'nullable|integer|min:1|max:5',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')->store('products', 'public');
    }

    $validated['colors'] = $request->colors ? implode(',', $request->colors) : null;
    $validated['sizes']  = $request->sizes  ? implode(',', $request->sizes)  : null;

    // Build stock JSON: { "S": true, "M": false, ... }
    $stock = [];
    if ($request->sizes) {
        foreach ($request->sizes as $size) {
            $outOfStock = $request->out_of_stock ?? [];
            $stock[$size] = !in_array($size, $outOfStock);
        }
    }
    $validated['stock'] = !empty($stock) ? json_encode($stock) : null;

    $product = Product::create($validated);

    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
            $path = $image->store('products', 'public');
            $product->images()->create(['image' => $path]);
        }
    }

    return redirect()->route('products.index')->with('success', 'Product created successfully!');
}

public function update(Request $request, $id)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|integer',
        'rating' => 'nullable|integer|min:1|max:5',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $product = Product::findOrFail($id);

    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')->store('products', 'public');
    }

    $validated['colors'] = $request->colors ? implode(',', $request->colors) : null;
    $validated['sizes']  = $request->sizes  ? implode(',', $request->sizes)  : null;

    $stock = [];
    if ($request->sizes) {
        foreach ($request->sizes as $size) {
            $outOfStock = $request->out_of_stock ?? [];
            $stock[$size] = !in_array($size, $outOfStock);
        }
    }
    $validated['stock'] = !empty($stock) ? json_encode($stock) : null;

    $product->update($validated);

    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
            $path = $image->store('products', 'public');
            $product->images()->create(['image' => $path]);
        }
    }

    return redirect()->route('products.index')->with('success', 'Product updated successfully!');
}

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
    }
}