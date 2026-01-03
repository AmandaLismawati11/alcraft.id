<x-admin-layout>
    <div class="flex flex-col gap-6">
        <!-- Breadcrumbs -->
        <div class="flex flex-wrap items-center gap-2 text-sm">
            <a class="text-text-sub dark:text-slate-400 hover:text-primary transition-colors font-medium"
                href="{{ route('admin.products.index') }}">Products</a>
            <span class="text-slate-300 dark:text-slate-600 font-medium">/</span>
            <span class="text-text-main dark:text-white font-medium">Details</span>
        </div>

        <!-- Page Heading -->
        <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
            <div class="flex flex-col gap-2">
                <div class="flex items-center gap-3">
                    <h1
                        class="text-3xl md:text-4xl font-black leading-tight tracking-tight text-text-main dark:text-white">
                        {{ $product->name }}</h1>
                    <span
                        class="{{ $product->is_active ? 'bg-green-500/20 text-green-600 dark:text-green-400 border-green-500/30' : 'bg-slate-200 text-slate-600 border-slate-300' }} border px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                        {{ $product->is_active ? 'Published' : 'Draft' }}
                    </span>
                </div>
                <p class="text-text-sub dark:text-slate-400 text-base font-normal">Slug: {{ $product->slug }}</p>
            </div>
            <a href="{{ route('admin.products.edit', $product) }}"
                class="flex items-center gap-2 bg-primary hover:bg-sky-600 text-white font-bold py-2.5 px-6 rounded-lg transition-all shadow-lg shadow-primary/20">
                <span class="material-symbols-outlined text-[20px]">edit</span>
                <span>Edit Product</span>
            </a>
        </div>

        <!-- Top Grid: Gallery & Info -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Image Gallery (Left Column) -->
            <div class="lg:col-span-5 flex flex-col gap-4">
                <div
                    class="aspect-[4/3] w-full bg-slate-100 dark:bg-[#1e293b] rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700 relative group">
                    <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-105"
                        style="background-image: url('{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/800?text=No+Image' }}');">
                    </div>
                </div>

                <!-- Variant Images Grid -->
                <!-- Show unique images from variants -->
                @php
                $variantImages = $product->variants->whereNotNull('image')->pluck('image')->unique()->take(4);
                @endphp
                @if($variantImages->count() > 0)
                <div class="grid grid-cols-4 gap-3">
                    @foreach($variantImages as $img)
                    <div
                        class="aspect-square rounded-lg bg-slate-100 dark:bg-[#1e293b] border border-slate-200 dark:border-slate-700 overflow-hidden cursor-pointer transition-colors opacity-70 hover:opacity-100">
                        <div class="w-full h-full bg-cover bg-center"
                            style="background-image: url('{{ asset('storage/' . $img) }}');"></div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Product Info (Right Column) -->
            <div class="lg:col-span-7 flex flex-col gap-6">
                <!-- Key Stats -->
                <div class="grid grid-cols-3 gap-4">
                    <div
                        class="bg-white dark:bg-[#1e293b] border border-slate-200 dark:border-slate-700 p-4 rounded-xl flex flex-col gap-1 shadow-sm">
                        <p class="text-text-sub dark:text-slate-400 text-xs font-semibold uppercase tracking-wider">
                            Total
                            Stock</p>
                        <div class="flex items-end gap-2">
                            <span class="text-text-main dark:text-white text-2xl font-bold">{{
                                $product->variants->sum('stock') }}</span>
                            <span class="text-text-sub dark:text-slate-400 text-sm mb-1">units</span>
                        </div>
                    </div>
                    <div
                        class="bg-white dark:bg-[#1e293b] border border-slate-200 dark:border-slate-700 p-4 rounded-xl flex flex-col gap-1 shadow-sm">
                        <p class="text-text-sub dark:text-slate-400 text-xs font-semibold uppercase tracking-wider">
                            Total
                            Sold</p>
                        <div class="flex items-end gap-2">
                            <span class="text-text-main dark:text-white text-2xl font-bold">0</span>
                            <span class="text-text-sub dark:text-slate-400 text-sm mb-1">units</span>
                        </div>
                    </div>
                    <div
                        class="bg-white dark:bg-[#1e293b] border border-slate-200 dark:border-slate-700 p-4 rounded-xl flex flex-col gap-1 shadow-sm">
                        <p class="text-text-sub dark:text-slate-400 text-xs font-semibold uppercase tracking-wider">
                            Rating
                        </p>
                        <div class="flex items-end gap-2">
                            <span class="text-text-main dark:text-white text-2xl font-bold">-</span>
                            <div class="flex text-yellow-400 mb-1.5 text-[14px]">
                                <span class="material-symbols-outlined fill-1" style="font-size: 16px;">star</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Details Card -->
                <div
                    class="bg-white dark:bg-[#1e293b] border border-slate-200 dark:border-slate-700 rounded-xl p-6 flex-1 flex flex-col gap-6 shadow-sm">
                    <div>
                        <h3 class="text-text-main dark:text-white text-lg font-bold mb-3">Description</h3>
                        <p class="text-text-sub dark:text-slate-400 text-sm leading-relaxed whitespace-pre-line">
                            {{ $product->description ?? 'No description provided.' }}
                        </p>
                    </div>
                    <div class="h-px bg-slate-200 dark:bg-slate-700 w-full"></div>
                    <div class="grid grid-cols-2 gap-y-6 gap-x-4">
                        <div>
                            <p class="text-slate-500 dark:text-slate-400 text-xs font-bold uppercase mb-1">Base Price
                            </p>
                            <p class="text-text-main dark:text-white text-xl font-medium">Rp {{
                                number_format($product->price, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-slate-500 dark:text-slate-400 text-xs font-bold uppercase mb-1">Category
                            </p>
                            <div class="flex flex-wrap gap-2">
                                <span
                                    class="px-2 py-1 bg-slate-100 dark:bg-slate-700 text-text-sub dark:text-slate-300 text-xs rounded font-medium">
                                    {{ $product->category->name }}
                                </span>
                            </div>
                        </div>
                        <div>
                            <p class="text-slate-500 dark:text-slate-400 text-xs font-bold uppercase mb-1">Visibility
                            </p>
                            <p class="text-text-sub dark:text-slate-400 text-sm flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px]">{{ $product->is_active ? 'public' :
                                    'visibility_off' }}</span>
                                {{ $product->is_active ? 'Public Storefront' : 'Hidden (Draft)' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-slate-500 dark:text-slate-400 text-xs font-bold uppercase mb-1">Hero Featured
                            </p>
                            <p class="text-text-sub dark:text-slate-400 text-sm flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px]">{{ $product->is_hero_featured ?
                                    'star' : 'star_border' }}</span>
                                {{ $product->is_hero_featured ? 'Featured in Hero' : 'Not Featured' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Variants Section -->
        <div class="flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <h2 class="text-text-main dark:text-white text-xl font-bold">Product Variants</h2>
                <a href="{{ route('admin.products.edit', $product) }}"
                    class="text-primary text-sm font-semibold hover:text-sky-600 transition-colors">Manage
                    Inventory</a>
            </div>
            <div
                class="bg-white dark:bg-[#1e293b] border border-slate-200 dark:border-slate-700 rounded-xl overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-[#1a2329]">
                                <th
                                    class="py-4 px-6 text-slate-500 dark:text-slate-400 text-xs font-semibold uppercase tracking-wider">
                                    Variant</th>
                                <th
                                    class="py-4 px-6 text-slate-500 dark:text-slate-400 text-xs font-semibold uppercase tracking-wider">
                                    Price</th>
                                <th
                                    class="py-4 px-6 text-slate-500 dark:text-slate-400 text-xs font-semibold uppercase tracking-wider">
                                    Stock</th>
                                <th
                                    class="py-4 px-6 text-slate-500 dark:text-slate-400 text-xs font-semibold uppercase tracking-wider">
                                    Weight</th>
                                <th
                                    class="py-4 px-6 text-slate-500 dark:text-slate-400 text-xs font-semibold uppercase tracking-wider text-right">
                                    Status</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            @forelse($product->variants as $variant)
                            <tr
                                class="border-b border-slate-100 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-[#253038] transition-colors">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded bg-slate-200 dark:bg-slate-700 bg-cover bg-center flex-shrink-0 border border-slate-200 dark:border-slate-600"
                                            style="background-image: url('{{ $variant->image ? asset('storage/' . $variant->image) : asset('storage/' . $product->image) }}');">
                                        </div>
                                        <div>
                                            <p class="text-text-main dark:text-white font-medium">{{ $variant->name }}
                                            </p>
                                            <p class="text-text-sub dark:text-slate-400 text-xs">
                                                @foreach($variant->optionValues as $val)
                                                {{ $val->name }}{{ !$loop->last ? ', ' : '' }}
                                                @endforeach
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-text-main dark:text-white font-medium">Rp {{
                                    number_format($variant->price, 0, ',', '.') }}</td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-2">
                                        <span class="text-text-main dark:text-white font-medium">{{ $variant->stock
                                            }}</span>
                                        <div
                                            class="w-16 h-1.5 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
                                            @php
                                            $percentage = min(100, ($variant->stock / 50) * 100);
                                            $colorClass = $variant->stock > 10 ? 'bg-green-500' : ($variant->stock > 0 ?
                                            'bg-yellow-500' : 'bg-red-500');
                                            @endphp
                                            <div class="h-full {{ $colorClass }} rounded-full"
                                                style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-text-sub dark:text-slate-400">{{ $variant->weight }} g</td>
                                <td class="py-4 px-6 text-right">
                                    @if($variant->stock > 0)
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-500/10 dark:text-green-500 border border-green-200 dark:border-green-500/20">
                                        Active
                                    </span>
                                    @else
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800 dark:bg-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-600">
                                        Out of Stock
                                    </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-slate-500 dark:text-slate-400">
                                    No variants defined for this product.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>