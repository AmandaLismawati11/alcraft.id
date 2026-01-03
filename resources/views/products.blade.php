<x-app-layout>
    <!-- Main Content -->
    <div class="flex-grow w-full max-w-[1440px] mx-auto px-4 lg:px-8 py-8">
        <!-- Breadcrumbs & Heading -->
        <div class="mb-8">
            <nav aria-label="Breadcrumb" class="flex text-sm text-slate-500 dark:text-slate-400 mb-4">
                <ol class="flex items-center space-x-2">
                    <li><a class="hover:text-primary" href="{{ url('/') }}">Home</a></li>
                    <li>
                        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                    </li>
                    <li aria-current="page" class="text-slate-900 dark:text-white font-medium">
                        Products
                    </li>
                </ol>
            </nav>
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-2">
                        All Products
                    </h1>
                    <p class="text-slate-600 dark:text-slate-400 max-w-2xl">
                        Temukan berbagai produk kerajinan tangan unik dan berkualitas tinggi.
                    </p>
                </div>
            </div>
        </div>
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar Filters -->
            <!-- Sidebar Filters -->
            <div x-data="{ mobileFiltersOpen: false }" class="lg:w-64 flex-shrink-0">
                <!-- Mobile Filter Toggle Button -->
                <button @click="mobileFiltersOpen = true" type="button"
                    class="lg:hidden w-full flex items-center justify-between px-4 py-3 bg-white dark:bg-[#1a2632] border border-slate-200 dark:border-slate-800 rounded-xl font-bold text-slate-900 dark:text-white mb-6 shadow-sm">
                    <span class="flex items-center gap-2">
                        <span class="material-symbols-outlined">filter_list</span>
                        Filters
                    </span>
                    <span class="material-symbols-outlined">chevron_right</span>
                </button>

                <!-- Sidebar Container (Desktop Sticky + Mobile Drawer) -->
                <aside :class="{'translate-x-0': mobileFiltersOpen, '-translate-x-full': !mobileFiltersOpen}"
                    class="fixed inset-y-0 left-0 z-50 w-[280px] bg-white dark:bg-[#1a2632] shadow-2xl transition-transform duration-300 ease-in-out lg:w-full lg:shadow-none lg:bg-transparent lg:translate-x-0 lg:z-auto lg:sticky lg:top-24 self-start overflow-y-auto lg:overflow-visible">

                    <!-- Mobile Header -->
                    <div
                        class="flex items-center justify-between p-4 border-b border-slate-200 dark:border-slate-700 lg:hidden">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Filters</h2>
                        <button @click="mobileFiltersOpen = false"
                            class="p-2 -mr-2 text-slate-500 hover:text-slate-700 dark:hover:text-slate-300">
                            <span class="material-symbols-outlined">close</span>
                        </button>
                    </div>

                    <form id="filterForm" method="GET" action="{{ route('products.index') }}"
                        class="p-4 lg:p-0 space-y-6">

                        <!-- Reset Button -->
                        @if(request()->anyFilled(['categories', 'min_price', 'max_price', 'sort']))
                        <div class="flex justify-end">
                            <a href="{{ route('products.index') }}"
                                class="text-xs font-medium text-red-500 hover:text-red-600 flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]">restart_alt</span>
                                Reset Filters
                            </a>
                        </div>
                        @endif

                        <!-- Categories Section -->
                        <div x-data="{ expanded: true }"
                            class="border-b border-slate-200 dark:border-slate-800 pb-6 last:border-0 last:pb-0">
                            <button type="button" @click="expanded = !expanded"
                                class="flex items-center justify-between w-full group">
                                <h3
                                    class="font-bold text-slate-900 dark:text-white group-hover:text-primary transition-colors">
                                    Categories</h3>
                                <span class="material-symbols-outlined text-slate-400 transition-transform duration-200"
                                    :class="{'rotate-180': expanded}">expand_more</span>
                            </button>

                            <div x-show="expanded" x-collapse class="mt-4 space-y-3">
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <div class="relative flex items-center">
                                        <input @change="if($el.checked) { 
                                            document.querySelectorAll('input[name=\'categories[]\']').forEach(el => {
                                                if(el.value !== 'all') el.checked = false;
                                            });
                                        } $el.form.submit()"
                                            class="peer appearance-none h-5 w-5 border-2 border-slate-300 dark:border-slate-600 rounded bg-white dark:bg-slate-800 checked:bg-primary checked:border-primary transition-colors focus:ring-primary focus:ring-offset-0 focus:ring-2"
                                            type="checkbox" name="categories[]" value="all" {{
                                            !request()->has('categories') || in_array('all',
                                        request()->input('categories', [])) ? 'checked' : '' }} />
                                        <span
                                            class="material-symbols-outlined absolute text-white text-[16px] opacity-0 peer-checked:opacity-100 pointer-events-none left-[2px]">check</span>
                                    </div>
                                    <span
                                        class="text-sm text-slate-600 dark:text-slate-400 group-hover:text-primary transition-colors">All
                                        Categories</span>
                                </label>

                                @foreach ($categories as $category)
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <div class="relative flex items-center">
                                        <input @change="if($el.checked) {
                                            const allCk = document.querySelector('input[value=\'all\']');
                                            if(allCk) allCk.checked = false;
                                        } $el.form.submit()"
                                            class="peer appearance-none h-5 w-5 border-2 border-slate-300 dark:border-slate-600 rounded bg-white dark:bg-slate-800 checked:bg-primary checked:border-primary transition-colors focus:ring-primary focus:ring-offset-0 focus:ring-2"
                                            type="checkbox" name="categories[]" value="{{ $category->id }}" {{
                                            in_array($category->id, request()->input('categories', [])) ? 'checked' : ''
                                        }} />
                                        <span
                                            class="material-symbols-outlined absolute text-white text-[16px] opacity-0 peer-checked:opacity-100 pointer-events-none left-[2px]">check</span>
                                    </div>
                                    <span
                                        class="text-sm text-slate-600 dark:text-slate-400 group-hover:text-primary transition-colors">{{
                                        $category->name }}</span>
                                    <span
                                        class="ml-auto text-xs bg-slate-100 dark:bg-slate-800 px-2 py-0.5 rounded-full text-slate-500">{{
                                        $category->products_count ?? 0 }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Price Range Section -->
                        <div x-data="{ expanded: true }"
                            class="border-b border-slate-200 dark:border-slate-800 pb-6 last:border-0 last:pb-0">
                            <button type="button" @click="expanded = !expanded"
                                class="flex items-center justify-between w-full group">
                                <h3
                                    class="font-bold text-slate-900 dark:text-white group-hover:text-primary transition-colors">
                                    Price Range</h3>
                                <span class="material-symbols-outlined text-slate-400 transition-transform duration-200"
                                    :class="{'rotate-180': expanded}">expand_more</span>
                            </button>

                            <div x-show="expanded" x-collapse class="mt-4 space-y-4">
                                <div class="flex items-center gap-2">
                                    <div class="relative flex-1 group">
                                        <span
                                            class="absolute left-3 top-2.5 text-slate-400 text-xs font-medium group-focus-within:text-primary transition-colors">Rp</span>
                                        <input
                                            class="w-full pl-8 pr-2 py-2 text-sm border border-slate-200 dark:border-slate-700 rounded-lg bg-slate-50/50 dark:bg-slate-800/50 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all shadow-sm"
                                            type="number" name="min_price" placeholder="Min"
                                            value="{{ request('min_price') }}" onchange="this.form.submit()" />
                                    </div>
                                    <span class="text-slate-400">-</span>
                                    <div class="relative flex-1 group">
                                        <span
                                            class="absolute left-3 top-2.5 text-slate-400 text-xs font-medium group-focus-within:text-primary transition-colors">Rp</span>
                                        <input
                                            class="w-full pl-8 pr-2 py-2 text-sm border border-slate-200 dark:border-slate-700 rounded-lg bg-slate-50/50 dark:bg-slate-800/50 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all shadow-sm"
                                            type="number" name="max_price" placeholder="Max"
                                            value="{{ request('max_price') }}" onchange="this.form.submit()" />
                                    </div>
                                </div>
                            </div>
                        </div>

                    </form>
                </aside>

                <!-- Backdrop for mobile -->
                <div x-show="mobileFiltersOpen" x-transition:enter="transition-opacity ease-linear duration-300"
                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                    x-transition:leave="transition-opacity ease-linear duration-300"
                    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                    @click="mobileFiltersOpen = false" class="fixed inset-0 bg-black/50 z-40 lg:hidden glass"
                    style="display: none;"></div>
            </div>
            <!-- Product Grid Area -->
            <div class="flex-1 min-w-0">
                <!-- Toolbar -->
                <div
                    class="flex flex-wrap items-center justify-between gap-4 mb-6 bg-white dark:bg-[#1a2632] p-4 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm">
                    <p class="text-slate-600 dark:text-slate-400 font-medium">
                        Showing
                        <span class="text-slate-900 dark:text-white font-bold">{{ $products->count() }}</span>
                        products (Total {{ $products->total() }})
                    </p>
                    <div class="flex items-center gap-4">
                        <div class="flex items-center gap-2">
                            <label class="text-sm font-medium text-slate-600 dark:text-slate-400 hidden sm:block"
                                for="sort">Sort by:</label>
                            <select
                                class="form-select pl-3 pr-10 py-1.5 text-sm border-slate-300 dark:border-slate-600 rounded-lg bg-slate-50 dark:bg-slate-700 text-slate-700 dark:text-white focus:ring-primary focus:border-primary cursor-pointer"
                                id="sort" name="sort" form="filterForm" onchange="this.form.submit()">
                                <option value="newest" {{ request('sort')=='newest' ? 'selected' : '' }}>Newest Arrivals
                                </option>
                                <option value="popular" {{ request('sort')=='popular' ? 'selected' : '' }}>Most Popular
                                </option>
                                <option value="price_asc" {{ request('sort')=='price_asc' ? 'selected' : '' }}>Price:
                                    Low to High</option>
                                <option value="price_desc" {{ request('sort')=='price_desc' ? 'selected' : '' }}>Price:
                                    High to Low</option>
                            </select>
                        </div>
                    </div>
                </div>
                <!-- Products Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3 gap-6">
                    @foreach ($products as $product)
                    <!-- Product Card -->
                    <div
                        class="group bg-white dark:bg-[#1a2632] rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 relative flex flex-col">
                        <div class="absolute top-3 left-3 z-10 flex gap-2">
                            @if($product->created_at->diffInDays(now()) < 7) <span
                                class="bg-primary text-white text-xs font-bold px-2.5 py-1 rounded-lg shadow-sm">
                                New</span>
                                @endif
                                @if($product->is_hero_featured)
                                <span
                                    class="bg-indigo-500 text-white text-xs font-bold px-2.5 py-1 rounded-lg shadow-sm">Featured</span>
                                @endif
                        </div>
                        <!-- Favorite Button (Static for now) -->
                        <button
                            class="absolute top-3 right-3 z-10 p-2 rounded-full bg-white/80 dark:bg-black/50 hover:bg-white text-slate-500 hover:text-red-500 transition-colors opacity-0 group-hover:opacity-100 shadow-sm backdrop-blur-sm">
                            <span class="material-symbols-outlined text-[20px] block">favorite</span>
                        </button>
                        <div class="relative aspect-[4/3] bg-slate-100 dark:bg-slate-800 overflow-hidden">
                            <a href="{{ route('products.show', $product) }}">
                                <img alt="{{ $product->name }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                    src="{{ asset('storage/' . $product->image) }}"
                                    onerror="this.src='https://placehold.co/400x300?text=No+Image'" />
                            </a>
                        </div>
                        <div class="p-4 flex flex-col flex-1">
                            <div class="flex items-center gap-1 mb-2">
                                <span
                                    class="material-symbols-outlined text-[16px] text-yellow-400 fill-current">star</span>
                                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">5.0</span>
                            </div>
                            <h3
                                class="text-lg font-bold text-slate-900 dark:text-white leading-tight mb-1 group-hover:text-primary transition-colors">
                                <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                            </h3>
                            <p class="text-sm text-slate-500 dark:text-slate-400 line-clamp-2 mb-4">
                                {{ Str::limit($product->description, 100) }}
                            </p>
                            <div class="mt-auto flex items-center justify-between">
                                <div class="flex flex-col">
                                    <span class="text-xl font-bold text-primary">Rp
                                        {{ number_format($product->price, 0, ',', '.') }}</span>
                                </div>
                                <button
                                    class="bg-primary/10 hover:bg-primary text-primary hover:text-white p-2.5 rounded-lg transition-colors">
                                    <span class="material-symbols-outlined text-[20px] block">add_shopping_cart</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <!-- Pagination -->
                <div class="mt-12 flex items-center justify-center gap-2">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>