<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('q')->trim()->toString();
        $selectedCategory = $request->string('kategori')->toString();

        $products = Product::with('category')
            ->withSum('variants', 'stock')
            ->where('is_active', true)
            ->when($search !== '', fn ($query) => $query->where('name','like',"%{$search}%"))
            ->when($selectedCategory !== '', fn ($query) => $query->whereRelation('category','slug',$selectedCategory))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

            $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products','categories','search','selectedCategory'));
    }
    public function show(Product $product)
    {   
        abort_unless($product->is_active, 404);
        
        $product->load('category', 'variants');
        
        $sizeOrder = ['S','M','L','XL'];
        $sizes = $product->variants->pluck('size')->unique()
          ->sortBy(fn ($size)=>array_search($size, $sizeOrder));
        $variantsByColor = $product->variants->groupBy('color');
        $totalStock = $product->variants->sum('stock');
        return view('products.show', compact('product','sizes','variantsByColor','totalStock'));
    }
}
