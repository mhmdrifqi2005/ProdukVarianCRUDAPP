<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class ProductVariantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $variants = ProductVariant::with('product')->get();
        return view('product_variant.index', compact('variants'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::all();
        return view('product_variant.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:product,id',
            'key' => 'required|string|max:50',
            'value' => 'required|string|max:100',
        ]);

        ProductVariant::create($validated);

        return redirect()->route('product-variant.index')->with('success', 'Varian produk berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $variant = ProductVariant::with('product')->findOrFail($id);
        return view('product_variant.show', compact('variant'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $variant = ProductVariant::findOrFail($id);
        $products = Product::all();
        return view('product_variant.edit', compact('variant', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $variant = ProductVariant::findOrFail($id);

        $validated = $request->validate([
            'product_id' => 'required|exists:product,id',
            'key' => 'required|string|max:50',
            'value' => 'required|string|max:100',
        ]);

        $variant->update($validated);

        return redirect()->route('product-variant.index')->with('success', 'Varian produk berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        ProductVariant::findOrFail($id)->delete();
        return redirect()->route('product-variant.index')->with('success', 'Varian produk berhasil dihapus');
    }
}
