<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class ProductVariantController extends Controller
{

    public function index(Product $product)
    {
        $variants = $product->variants;

        return view('variants.index', compact('product','variants'));
    }


    public function create(Product $product)
    {
        return view('variants.create', compact('product'));
    }


    public function store(Request $request, Product $product)
    {

        $request->validate([
            'color' => 'required',
            'stock' => 'required|integer',
        ]);

        ProductVariant::create([
            'product_id' => $product->id,
            'color' => $request->color,
            'stock' => $request->stock,
            'sku' => strtoupper(substr($product->name,0,3)).rand(100,999)
        ]);

        return redirect()
            ->route('products.variants.index',$product->id)
            ->with('success','Variant berhasil ditambahkan');

    }


    public function destroy(Product $product, ProductVariant $variant)
    {
        $variant->delete();

        return back()->with('success','Variant dihapus');
    }

}