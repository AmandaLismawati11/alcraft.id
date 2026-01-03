<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductOption;
use App\Models\ProductOptionValue;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Laravel\Facades\Image;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Product::with('category')->withSum('variants', 'stock');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('slug', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->latest()->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product->load(['category', 'options.values', 'variants.optionValues']);
        return view('admin.products.show', compact('product'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
            'is_hero_featured' => 'boolean',
            'options' => 'nullable|array',
            'options.*.name' => 'required_with:options|string',
            'options.*.values' => 'required_with:options|array',
            'variants' => 'nullable|array',
            'variants.*.name' => 'required_with:variants|string',
            'variants.*.price' => 'required_with:variants|numeric|min:0',
            'variants.*.stock' => 'required_with:variants|integer|min:0',
            'variants.*.weight' => 'nullable|integer|min:0',
            'variants.*.options' => 'required_with:variants|array',
            'variants.*.image' => 'nullable|image|max:2048',
        ]);

        try {
            DB::beginTransaction();

            $data = [
                'name' => $request->name,
                'slug' => $request->slug ?? Str::slug($request->name),
                'category_id' => $request->category_id,
                'description' => $request->description,
                'price' => $request->price,
                'is_active' => $request->boolean('is_active'),
                'is_hero_featured' => $request->boolean('is_hero_featured'),
            ];

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $filename = Str::random(40) . '.webp';
                $path = 'products/' . $filename;

                $imageManager = Image::read($image);
                $imageManager->scale(width: 1200);

                // Encode to webp and save to storage
                Storage::disk('public')->put($path, (string) $imageManager->toWebp(quality: 80));

                $data['image'] = $path;
            }

            $product = Product::create($data);

            // Handle Options & Variants
            if ($request->has('options') && $request->has('variants')) {
                $optionMap = []; // Map Option Name -> ProductOption Model
                $valueMap = []; // Map Option Name + Value Name -> ProductOptionValue Model

                // 1. Save Options and Values
                foreach ($request->options as $optData) {
                    $option = $product->options()->create(['name' => $optData['name']]);
                    $optionMap[$optData['name']] = $option;

                    foreach ($optData['values'] as $valName) {
                        $value = $option->values()->create(['name' => $valName]);
                        $valueMap[$optData['name'] . '::' . $valName] = $value;
                    }
                }

                // 2. Save Variants
                foreach ($request->variants as $index => $varData) {
                    $variantData = [
                        'name' => $varData['name'],
                        'price' => $varData['price'],
                        'stock' => $varData['stock'],
                        'weight' => $varData['weight'] ?? 0,
                    ];

                    // Handle Variant Image Upload
                    if ($request->hasFile("variants.{$index}.image")) {
                        $variantImage = $request->file("variants.{$index}.image");
                        $filename = Str::random(40) . '.webp';
                        $path = 'products/variants/' . $filename;

                        $imgManager = Image::read($variantImage);
                        $imgManager->scale(width: 800);

                        Storage::disk('public')->put($path, (string) $imgManager->toWebp(quality: 80));
                        $variantData['image'] = $path;
                    }

                    $variant = $product->variants()->create($variantData);

                    // 3. Attach Pivot (Variant <-> Option Value)
                    $pivotIds = [];
                    foreach ($varData['options'] as $optName => $valName) {
                        if (isset($valueMap[$optName . '::' . $valName])) {
                            $pivotIds[] = $valueMap[$optName . '::' . $valName]->id;
                        }
                    }

                    if (!empty($pivotIds)) {
                        $variant->optionValues()->attach($pivotIds);
                    }
                }
            }

            DB::commit();

            return redirect()->route('admin.products.index')->with('success', 'Product created successfully with variants.');
        } catch (\Exception $e) {
            DB::rollBack();
            // Delete uploaded image if exists
            if (isset($data['image']) && Storage::disk('public')->exists($data['image'])) {
                Storage::disk('public')->delete($data['image']);
            }

            return back()->withErrors(['error' => 'Failed to create product: ' . $e->getMessage()])->withInput();
        }
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->get();

        // Eager load necessary relationships
        $product->load(['options.values', 'variants.optionValues.option']);

        // Prepare options for AlpineJS
        $optionsData = $product->options->map(function ($option) {
            return [
                'name' => $option->name,
                'values' => $option->values->pluck('name')->toArray(),
                'newValue' => ''
            ];
        });

        // Prepare variants for AlpineJS
        $variantsData = $product->variants->map(function ($variant) {
            $options = [];
            foreach ($variant->optionValues as $val) {
                // Ensure the value has an associated option
                if ($val->option) {
                    $options[$val->option->name] = $val->name;
                }
            }

            return [
                'name' => $variant->name,
                'price' => $variant->price,
                'stock' => $variant->stock,
                'weight' => $variant->weight,
                'image' => $variant->image,
                'options' => $options
            ];
        });

        return view('admin.products.edit', compact('product', 'categories', 'optionsData', 'variantsData'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
            'is_hero_featured' => 'boolean',
            'options' => 'nullable|array',
            'options.*.name' => 'required_with:options|string',
            'options.*.values' => 'required_with:options|array',
            'variants' => 'nullable|array',
            'variants.*.name' => 'required_with:variants|string',
            'variants.*.price' => 'required_with:variants|numeric|min:0',
            'variants.*.stock' => 'required_with:variants|integer|min:0',
            'variants.*.weight' => 'nullable|integer|min:0',
            'variants.*.options' => 'required_with:variants|array',
            'variants.*.image' => 'nullable|image|max:2048',
            'variants.*.existing_image' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $data = [
                'name' => $request->name,
                'slug' => $request->slug ?? Str::slug($request->name),
                'category_id' => $request->category_id,
                'description' => $request->description,
                'price' => $request->price,
                'is_active' => $request->boolean('is_active'),
                'is_hero_featured' => $request->boolean('is_hero_featured'),
            ];

            if ($request->hasFile('image')) {
                if ($product->image && Storage::disk('public')->exists($product->image)) {
                    Storage::disk('public')->delete($product->image);
                }

                $image = $request->file('image');
                $filename = Str::random(40) . '.webp';
                $path = 'products/' . $filename;

                $imageManager = Image::read($image);
                $imageManager->scale(width: 1200);

                // Encode to webp and save to storage
                Storage::disk('public')->put($path, (string) $imageManager->toWebp(quality: 80));

                $data['image'] = $path;
            }

            $product->update($data);

            // Handle Options & Variants: Delete and Recreate Strategy
            if ($request->has('options') || $request->has('variants')) {
                // Delete existing variants and options
                // Note: Detach usage prevents foreign key constraint errors if not set to cascade
                foreach ($product->variants as $variant) {
                    $variant->optionValues()->detach();
                    $variant->delete();
                }
                foreach ($product->options as $option) {
                    $option->values()->delete();
                    $option->delete();
                }

                // Re-create Options and Values
                $optionMap = [];
                $valueMap = [];

                if ($request->has('options')) {
                    foreach ($request->options as $optData) {
                        $option = $product->options()->create(['name' => $optData['name']]);
                        $optionMap[$optData['name']] = $option;

                        foreach ($optData['values'] as $valName) {
                            $value = $option->values()->create(['name' => $valName]);
                            $valueMap[$optData['name'] . '::' . $valName] = $value;
                        }
                    }
                }

                // Re-create Variants
                if ($request->has('variants')) {
                    foreach ($request->variants as $index => $varData) {
                        $variantData = [
                            'name' => $varData['name'],
                            'price' => $varData['price'],
                            'stock' => $varData['stock'],
                            'weight' => $varData['weight'] ?? 0,
                            'image' => $varData['existing_image'] ?? null, // Default to existing image
                        ];

                        // Handle New Variant Image Upload
                        if ($request->hasFile("variants.{$index}.image")) {
                            // If there was an existing image, we *could* delete it, but since we are recreating, 
                            // we might want to check if any other variant uses it? 
                            // Usually variant images are unique. Let's delete the old one if it's being replaced.
                            if (isset($varData['existing_image']) && Storage::disk('public')->exists($varData['existing_image'])) {
                                Storage::disk('public')->delete($varData['existing_image']);
                            }

                            $variantImage = $request->file("variants.{$index}.image");
                            $filename = Str::random(40) . '.webp';
                            $path = 'products/variants/' . $filename;

                            $imgManager = Image::read($variantImage);
                            $imgManager->scale(width: 800);

                            Storage::disk('public')->put($path, (string) $imgManager->toWebp(quality: 80));
                            $variantData['image'] = $path;
                        }

                        $variant = $product->variants()->create($variantData);

                        // Attach Pivot
                        $pivotIds = [];
                        if (isset($varData['options'])) {
                            foreach ($varData['options'] as $optName => $valName) {
                                if (isset($valueMap[$optName . '::' . $valName])) {
                                    $pivotIds[] = $valueMap[$optName . '::' . $valName]->id;
                                }
                            }
                        }

                        if (!empty($pivotIds)) {
                            $variant->optionValues()->attach($pivotIds);
                        }
                    }
                }
            }

            DB::commit();

            return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to update product: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }
}
