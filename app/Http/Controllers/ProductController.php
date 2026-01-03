<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('is_active', true);

        // Filter by Category
        if ($request->has('categories')) {
            $categoryIds = $request->input('categories');
            if (is_array($categoryIds) && !in_array('all', $categoryIds)) {
                $query->whereIn('category_id', $categoryIds);
            }
        }

        // Filter by Price
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->input('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->input('max_price'));
        }

        // Sorting
        $sort = $request->input('sort', 'newest');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = \App\Models\Category::withCount('products')->get();

        return view('products', compact('products', 'categories'));
    }
    public function show(Product $product)
    {
        if (!$product->is_active) {
            abort(404);
        }
        $product->load(['options.values', 'variants.optionValues']);

        $variants_json = $product->variants->map(function ($variant) {
            return [
                'id' => $variant->id,
                'price' => $variant->price,
                'stock' => $variant->stock,
                'image' => $variant->image ? asset('storage/' . $variant->image) : null,
                'option_values' => $variant->optionValues->pluck('id')->toArray(),
            ];
        });

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('detail-product', compact('product', 'relatedProducts', 'variants_json'));
    }
}
