<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->withSum('variants', 'stock')
            ->where('is_active', true)
            ->orderBy('name')
            ->paginate(12);
        return view('products.index', compact('products'));
    }
    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);
        $product->load('category', 'variants');
        return view('products.show', compact('product'));
    }
}
