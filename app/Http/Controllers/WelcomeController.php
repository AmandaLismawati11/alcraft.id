<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index()
    {
        $heroProducts = Product::where('is_hero_featured', true)
            ->take(5)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'title' => $product->name,
                    'price' => 'Rp ' . number_format($product->price, 0, ',', '.'),
                    // Assuming image path is stored relative to public/storage or as a URL.
                    // Adjust asset() usage if needed based on how images are stored.
                    'image' => $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/400x520',
                    'rating' => '5.0/5.0' // Fallback/Placeholder
                ];
            });

        // Fallback: If no featured products, take the latest 3
        if ($heroProducts->isEmpty()) {
            $heroProducts = Product::latest()
                ->take(3)
                ->get()
                ->map(function ($product) {
                    return [
                        'id' => $product->id,
                        'title' => $product->name,
                        'price' => 'Rp ' . number_format($product->price, 0, ',', '.'),
                        'image' => $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/400x520',
                        'rating' => '4.5/5.0'
                    ];
                });
        }

        // Final Fallback: Hardcoded data if DB is completely empty
        if ($heroProducts->isEmpty()) {
            $heroProducts = collect([
                [
                    'id' => 1,
                    'title' => 'Contoh Buket',
                    'price' => 'Rp 150.000',
                    'image' => 'https://images.unsplash.com/photo-1563241527-3af16fa16866?q=80&w=1000&auto=format&fit=crop',
                    'rating' => '5.0/5.0'
                ],
                [
                    'id' => 2,
                    'title' => 'Contoh Mahar',
                    'price' => 'Rp 850.000',
                    'image' => 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?q=80&w=1000&auto=format&fit=crop',
                    'rating' => '4.8/5.0'
                ],
                [
                    'id' => 3,
                    'title' => 'Contoh Hantaran',
                    'price' => 'Rp 450.000',
                    'image' => 'https://images.unsplash.com/photo-1513201099705-a9746e1e201f?q=80&w=1000&auto=format&fit=crop',
                    'rating' => '4.9/5.0'
                ]
            ]);
        }

        $categories = \App\Models\Category::where('is_active', true)->take(6)->get();

        $newArrivals = Product::with('category')->latest()->take(5)->get();
        $featuredProducts = Product::with('category')->where('is_active', true)->inRandomOrder()->take(4)->get();

        return view('welcome', compact('heroProducts', 'categories', 'newArrivals', 'featuredProducts'));
    }
}
