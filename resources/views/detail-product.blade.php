<x-app-layout>

    <!-- Main Content Layout -->
    @php
    // Collect all images: Main image first, then variants with images
    $allImages = [asset('storage/' . $product->image)];
    foreach($product->variants as $variant) {
    if($variant->image) {
    $allImages[] = asset('storage/' . $variant->image);
    }
    }
    // Remove duplicates just in case
    $allImages = array_unique($allImages);
    $allImages = array_values($allImages); // Re-index
    @endphp

    <div id="product-detail-container" class="flex flex-col lg:px-40 py-5 w-full max-w-[1440px] mx-auto"
        x-data="productDetail({{ json_encode($variants_json) }}, {{ $product->price }}, '{{ asset('storage/' . $product->image) }}', {{ $product->options->count() > 0 ? 'true' : 'false' }}, {{ json_encode($allImages) }})">
        <!-- Breadcrumbs -->
        <div class="px-4 py-2">
            <div class="flex flex-wrap items-center gap-2">
                <a class="text-text-muted dark:text-slate-400 text-sm font-medium leading-normal hover:text-primary"
                    href="{{ url('/') }}">Home</a>
                <span
                    class="material-symbols-outlined text-text-muted dark:text-slate-400 text-[16px]">chevron_right</span>
                <a class="text-text-muted dark:text-slate-400 text-sm font-medium leading-normal hover:text-primary"
                    href="{{ route('products.index') }}">Products</a>
                <span
                    class="material-symbols-outlined text-text-muted dark:text-slate-400 text-[16px]">chevron_right</span>
                <span class="text-text-main dark:text-white text-sm font-medium leading-normal">{{ $product->name
                    }}</span>
            </div>
        </div>
        @if(session('success'))
        <div class="w-full px-4 mb-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        </div>
        @endif
        <div class="flex flex-col lg:flex-row gap-12 px-4 py-6">
            <!-- Left Column: Image Gallery -->
            <div class="flex flex-col gap-4 w-full lg:w-3/5">
                <!-- Main Image -->
                <div
                    class="w-full aspect-[4/3] bg-slate-100 dark:bg-slate-800 rounded-xl overflow-hidden relative group">
                    <div class="absolute top-4 left-4 z-10 flex gap-2">
                        @if($product->created_at->diffInDays(now()) < 7) <span
                            class="bg-primary text-white text-xs font-bold px-2 py-1 rounded">New</span>
                            @endif
                            @if($product->is_hero_featured)
                            <span class="bg-indigo-500 text-white text-xs font-bold px-2 py-1 rounded">Featured</span>
                            @endif
                    </div>
                    <!-- Added click handler for lightbox -->
                    <div id="main-image"
                        class="w-full h-full bg-center bg-cover bg-no-repeat transition-transform duration-500 hover:scale-105 cursor-zoom-in"
                        :style="`background-image: url('${currentImage}');`" @click="openModal()">
                    </div>
                    <!-- Zoom Hint -->
                    <div
                        class="absolute bottom-4 right-4 bg-black/50 text-white px-2 py-1 rounded text-xs backdrop-blur-sm opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
                        Click to zoom
                    </div>
                </div>
                <!-- Thumbnails -->
                <div class="flex gap-4 overflow-x-auto pb-2 hide-scrollbar">
                    <button @click="updateMainImage('{{ asset('storage/' . $product->image) }}', $el)"
                        class="thumbnail-btn min-w-20 w-24 aspect-square rounded-lg border-2 border-primary overflow-hidden p-1 bg-white dark:bg-slate-800 transition-all">
                        <div class="w-full h-full bg-center bg-cover rounded-md"
                            style="background-image: url('{{ asset('storage/' . $product->image) }}');"></div>
                    </button>
                    <!-- Variant Images -->
                    @foreach($product->variants as $variant)
                    @if($variant->image)
                    <button @click="updateMainImage('{{ asset('storage/' . $variant->image) }}', $el)"
                        class="thumbnail-btn min-w-20 w-24 aspect-square rounded-lg border border-slate-200 dark:border-slate-700 overflow-hidden p-1 bg-white dark:bg-slate-800 hover:border-primary transition-all">
                        <div class="w-full h-full bg-center bg-cover rounded-md"
                            style="background-image: url('{{ asset('storage/' . $variant->image) }}');"></div>
                    </button>
                    @endif
                    @endforeach
                </div>
            </div>
            <!-- Right Column: Product Details (Sticky) -->
            <div class="w-full lg:w-2/5 flex flex-col gap-6 lg:sticky lg:top-24 h-fit">
                <!-- Title & Rating -->
                <div class="flex flex-col gap-2">
                    <div class="flex items-center justify-between">
                        <h1 class="text-text-main dark:text-white text-3xl md:text-4xl font-bold leading-tight">{{
                            $product->name }}</h1>
                        <button class="text-text-muted hover:text-red-500 transition-colors p-2">
                            <span class="material-symbols-outlined filled">favorite</span>
                        </button>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="flex text-yellow-400">
                            <span class="material-symbols-outlined text-[20px] fill-current">star</span>
                            <span class="material-symbols-outlined text-[20px] fill-current">star</span>
                            <span class="material-symbols-outlined text-[20px] fill-current">star</span>
                            <span class="material-symbols-outlined text-[20px] fill-current">star</span>
                            <span class="material-symbols-outlined text-[20px] fill-current">star</span>
                        </div>
                        <span class="text-sm font-medium text-text-muted dark:text-slate-400">(5.0)</span>
                    </div>
                    <p class="text-text-muted dark:text-slate-400 text-base leading-relaxed mt-2">
                        {{ $product->description }}
                    </p>
                </div>
                <!-- Price -->
                <div class="flex flex-col gap-1 py-4 border-y border-slate-100 dark:border-slate-800">
                    <div class="flex items-end gap-3">
                        <span class="text-primary text-3xl font-bold tracking-tight"
                            x-text="formatPrice(currentPrice)">Rp {{
                            number_format($product->price, 0, ',', '.') }}</span>
                    </div>
                    <span class="text-green-600 text-sm font-bold">In Stock &amp; Ready to Ship</span>
                </div>
                <!-- Selectors -->
                <div class="flex flex-col gap-6">
                    @if($product->options && $product->options->count() > 0)
                    @foreach($product->options as $option)
                    <div>
                        <span class="text-sm font-bold text-text-main dark:text-white block mb-3">{{ $option->name
                            }}</span>
                        <div class="flex flex-wrap gap-3">
                            @foreach($option->values as $value)
                            <button @click="selectOption({{ $option->id }}, {{ $value->id }})" :class="{
                                    'border-primary text-primary bg-primary/5': selectedOptions[{{ $option->id }}] == {{ $value->id }},
                                    'border-slate-200 dark:border-slate-600': selectedOptions[{{ $option->id }}] != {{ $value->id }}
                                }"
                                class="px-4 py-2 rounded-lg border hover:border-primary hover:text-primary transition-colors text-sm font-medium">
                                {{ $value->name }}
                            </button>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                    @endif

                    <!-- Add to Cart Form -->
                    <form action="{{ route('cart.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="product_variant_id" x-model="currentVariantId">

                        <div class="flex flex-col sm:flex-row gap-4 pt-2">
                            <div
                                class="flex items-center border border-slate-200 dark:border-slate-700 rounded-xl bg-slate-50 dark:bg-slate-800 w-fit">
                                <button type="button" @click="decrementQuantity"
                                    class="w-10 h-12 flex items-center justify-center text-text-main dark:text-white hover:bg-slate-200 dark:hover:bg-slate-700 rounded-l-xl transition-colors">
                                    <span class="material-symbols-outlined text-[18px]">remove</span>
                                </button>
                                <input
                                    class="w-12 h-12 text-center bg-transparent border-none focus:ring-0 text-text-main dark:text-white font-bold"
                                    readonly="" type="text" x-model="quantity" name="quantity" />
                                <button type="button" @click="incrementQuantity"
                                    class="w-10 h-12 flex items-center justify-center text-text-main dark:text-white hover:bg-slate-200 dark:hover:bg-slate-700 rounded-r-xl transition-colors">
                                    <span class="material-symbols-outlined text-[18px]">add</span>
                                </button>
                            </div>
                            <button type="submit" :disabled="hasOptions && !currentVariantId"
                                :class="{ 'opacity-50 cursor-not-allowed hover:bg-primary': hasOptions && !currentVariantId, 'hover:bg-blue-600 shadow-lg shadow-blue-500/30': !hasOptions || currentVariantId }"
                                class="flex-1 bg-primary text-white font-bold h-12 rounded-xl flex items-center justify-center gap-2 transition-colors">
                                <span class="material-symbols-outlined"
                                    x-show="!hasOptions || currentVariantId">shopping_cart</span>
                                <span x-text="hasOptions && !currentVariantId ? 'Select Options' : 'Add to Cart'">Add to
                                    Cart</span>
                            </button>
                        </div>
                    </form>
                    <!-- Trust Signals -->
                    <div class="grid grid-cols-2 gap-4 pt-4">
                        <div class="flex items-center gap-3 p-3 rounded-lg bg-slate-50 dark:bg-slate-800/50">
                            <div class="p-2 bg-white dark:bg-slate-700 rounded-full shadow-sm text-primary">
                                <span class="material-symbols-outlined text-[20px]">local_shipping</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-xs font-bold text-text-main dark:text-white">Free Shipping</span>
                                <span class="text-[10px] text-text-muted">On all orders</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 p-3 rounded-lg bg-slate-50 dark:bg-slate-800/50">
                            <div class="p-2 bg-white dark:bg-slate-700 rounded-full shadow-sm text-primary">
                                <span class="material-symbols-outlined text-[20px]">verified_user</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-xs font-bold text-text-main dark:text-white">Secure Payment</span>
                                <span class="text-[10px] text-text-muted">100% Secure</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Tabs & Content -->
        <div class="mt-12 px-4">
            <div class="border-b border-slate-200 dark:border-slate-800">
                <div class="flex gap-8 overflow-x-auto">
                    <button
                        class="pb-4 border-b-2 border-primary text-primary font-bold text-base px-2">Description</button>
                    <button
                        class="pb-4 border-b-2 border-transparent text-text-muted hover:text-text-main dark:hover:text-white font-medium text-base px-2 transition-colors">Specifications</button>
                    <button
                        class="pb-4 border-b-2 border-transparent text-text-muted hover:text-text-main dark:hover:text-white font-medium text-base px-2 transition-colors">Reviews
                        (1,240)</button>
                </div>
            </div>
            <div class="py-8 grid grid-cols-1 lg:grid-cols-3 gap-12">
                <div class="lg:col-span-2 space-y-6 text-text-main dark:text-slate-300 leading-relaxed">
                    <h3 class="text-xl font-bold text-text-main dark:text-white">Product Description</h3>
                    <p>
                        {{ $product->description }}
                    </p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 my-8">
                        <div class="h-48 rounded-xl bg-cover bg-center"
                            style="background-image: url('{{ asset('storage/' . $product->image) }}');"></div>
                        <div class="h-48 rounded-xl bg-cover bg-center"
                            style="background-image: url('https://placehold.co/600x400?text=Detail+Shot');"></div>
                    </div>
                </div>
                <!-- Specs Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-slate-50 dark:bg-slate-800 rounded-xl p-6">
                        <h4 class="font-bold text-lg mb-4 text-text-main dark:text-white">Tech Specs</h4>
                        <div class="space-y-3">
                            <div class="flex justify-between pb-3 border-b border-slate-200 dark:border-slate-700">
                                <span class="text-text-muted text-sm">Material</span>
                                <span class="font-medium text-sm text-text-main dark:text-white">Premium Finish</span>
                            </div>
                            <div class="flex justify-between pb-3 border-b border-slate-200 dark:border-slate-700">
                                <span class="text-text-muted text-sm">Weight</span>
                                <span class="font-medium text-sm text-text-main dark:text-white">250g</span>
                            </div>
                            <div class="flex justify-between pb-3 border-b border-slate-200 dark:border-slate-700">
                                <span class="text-text-muted text-sm">Warranty</span>
                                <span class="font-medium text-sm text-text-main dark:text-white">1 Year</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reviews Section -->
        <div class="mt-8 px-4 py-8 bg-slate-50 dark:bg-slate-800/30 rounded-2xl">
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-2xl font-bold text-text-main dark:text-white">Customer Reviews</h3>
                <button class="text-primary font-bold hover:underline">View All</button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Review 1 -->
                <div
                    class="bg-white dark:bg-slate-800 p-6 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-full bg-slate-200 bg-cover bg-center"
                            style="background-image: url('https://placehold.co/50x50?text=U');"></div>
                        <div>
                            <p class="font-bold text-sm text-text-main dark:text-white">Alex Johnson</p>
                            <div class="flex text-yellow-400 text-xs">
                                <span class="material-symbols-outlined text-[16px] fill-current">star</span>
                                <span class="material-symbols-outlined text-[16px] fill-current">star</span>
                                <span class="material-symbols-outlined text-[16px] fill-current">star</span>
                                <span class="material-symbols-outlined text-[16px] fill-current">star</span>
                                <span class="material-symbols-outlined text-[16px] fill-current">star</span>
                            </div>
                        </div>
                        <span class="ml-auto text-xs text-text-muted">2 days ago</span>
                    </div>
                    <p class="text-text-muted dark:text-slate-300 text-sm leading-relaxed">
                        The quality is absolutely unreal. I use these every day and it works perfectly.
                    </p>
                </div>
                <!-- Review 2 -->
                <div
                    class="bg-white dark:bg-slate-800 p-6 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-full bg-slate-200 bg-cover bg-center"
                            style="background-image: url('https://placehold.co/50x50?text=S');"></div>
                        <div>
                            <p class="font-bold text-sm text-text-main dark:text-white">Sarah Miller</p>
                            <div class="flex text-yellow-400 text-xs">
                                <span class="material-symbols-outlined text-[16px] fill-current">star</span>
                                <span class="material-symbols-outlined text-[16px] fill-current">star</span>
                                <span class="material-symbols-outlined text-[16px] fill-current">star</span>
                                <span class="material-symbols-outlined text-[16px] fill-current">star</span>
                                <span class="material-symbols-outlined text-[16px] fill-current">star_border</span>
                            </div>
                        </div>
                        <span class="ml-auto text-xs text-text-muted">1 week ago</span>
                    </div>
                    <p class="text-text-muted dark:text-slate-300 text-sm leading-relaxed">
                        Great quality, but the size is a bit small for me. They are very comfortable though.
                    </p>
                </div>
                <!-- Review 3 -->
                <div
                    class="bg-white dark:bg-slate-800 p-6 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-full bg-slate-200 bg-cover bg-center"
                            style="background-image: url('https://placehold.co/50x50?text=M');"></div>
                        <div>
                            <p class="font-bold text-sm text-text-main dark:text-white">Michael Chen</p>
                            <div class="flex text-yellow-400 text-xs">
                                <span class="material-symbols-outlined text-[16px] fill-current">star</span>
                                <span class="material-symbols-outlined text-[16px] fill-current">star</span>
                                <span class="material-symbols-outlined text-[16px] fill-current">star</span>
                                <span class="material-symbols-outlined text-[16px] fill-current">star</span>
                                <span class="material-symbols-outlined text-[16px] fill-current">star</span>
                            </div>
                        </div>
                        <span class="ml-auto text-xs text-text-muted">2 weeks ago</span>
                    </div>
                    <p class="text-text-muted dark:text-slate-300 text-sm leading-relaxed">
                        Durability is fantastic. I dropped them and they are still fine.
                    </p>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
        <div class="mt-16 px-4 mb-20">
            <h3 class="text-2xl font-bold text-text-main dark:text-white mb-6">You Might Also Like</h3>
            <div class="flex overflow-x-auto gap-6 pb-8 hide-scrollbar snap-x">
                @foreach($relatedProducts as $related)
                <div
                    class="min-w-[260px] md:min-w-[280px] bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden hover:shadow-lg transition-shadow snap-start">
                    <div class="w-full h-48 bg-slate-100 dark:bg-slate-700 bg-center bg-cover relative"
                        style="background-image: url('{{ asset('storage/' . $related->image) }}');">
                    </div>
                    <div class="p-4 flex flex-col gap-2">
                        <p class="text-xs font-bold text-primary uppercase tracking-wider">{{
                            $related->category->name
                            ??
                            'Category' }}</p>
                        <h4 class="font-bold text-text-main dark:text-white text-lg leading-tight truncate">
                            <a href="{{ route('products.show', $related) }}">{{ $related->name }}</a>
                        </h4>
                        <div class="flex items-center gap-1 mt-1">
                            <span class="material-symbols-outlined text-[16px] text-yellow-400 fill-current">star</span>
                            <span class="text-xs font-medium text-text-muted">5.0</span>
                        </div>
                        <div class="flex items-center justify-between mt-2">
                            <span class="text-lg font-bold text-text-main dark:text-white">Rp {{
                                number_format($related->price, 0, ',', '.') }}</span>
                            <button
                                class="bg-primary/10 hover:bg-primary hover:text-white text-primary rounded-lg p-2 transition-colors">
                                <span class="material-symbols-outlined text-[20px]">add_shopping_cart</span>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif


        <!-- Image Lightbox Modal -->
        <div x-show="isModalOpen" style="display: none;" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 backdrop-blur-sm p-4">

            <!-- Close Button -->
            <button @click="closeModal()" class="absolute top-6 right-6 text-white hover:text-gray-300 z-50 p-2">
                <span class="material-symbols-outlined text-4xl">close</span>
            </button>

            <!-- Navigation Buttons -->
            <button @click="prevImage()"
                class="absolute left-4 lg:left-8 text-white hover:text-gray-300 z-50 p-4 bg-black/20 hover:bg-black/40 rounded-full transition-colors hidden md:block">
                <span class="material-symbols-outlined text-4xl">chevron_left</span>
            </button>

            <button @click="nextImage()"
                class="absolute right-4 lg:right-8 text-white hover:text-gray-300 z-50 p-4 bg-black/20 hover:bg-black/40 rounded-full transition-colors hidden md:block">
                <span class="material-symbols-outlined text-4xl">chevron_right</span>
            </button>

            <!-- Main Image -->
            <div class="relative w-full h-full flex items-center justify-center" @click.outside="closeModal()">
                <img :src="images[currentModalIndex]"
                    class="max-h-full max-w-full object-contain rounded-lg shadow-2xl transition-transform duration-300"
                    alt="Product Full Image" x-transition:enter="transition ease-out duration-300 transform"
                    x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
            </div>

            <!-- Thumbnail Navigation (Bottom) -->
            <div
                class="absolute bottom-6 left-1/2 transform -translate-x-1/2 flex gap-2 overflow-x-auto max-w-[90vw] p-2 hide-scrollbar">
                <template x-for="(img, index) in images" :key="index">
                    <button @click="currentModalIndex = index"
                        class="w-16 h-16 rounded-lg overflow-hidden border-2 transition-all flex-shrink-0"
                        :class="currentModalIndex === index ? 'border-primary opacity-100' : 'border-transparent opacity-50 hover:opacity-100'">
                        <img :src="img" class="w-full h-full object-cover">
                    </button>
                </template>
            </div>
        </div>

    </div>
    <script>
        function productDetail(variants, initialPrice, initialImage, hasOptions, allImages) {
            return {
                variants: variants,
                hasOptions: hasOptions,
                selectedOptions: {},
                currentPrice: initialPrice,
                currentImage: initialImage,
                currentVariantId: null,
                quantity: 1,
                
                // Lightbox properties
                images: allImages,
                isModalOpen: false,
                currentModalIndex: 0,
                
                init() {
                    // Initialize selectedOptions with empty values for each option if needed
                },

                // Lightbox methods
                openModal() {
                    // Find the index of the currently displayed image
                    const cleanCurrentImage = this.currentImage.split('?')[0]; // Handle potential query strings if any
                    const index = this.images.findIndex(img => img.includes(cleanCurrentImage) || cleanCurrentImage.includes(img));
                    
                    this.currentModalIndex = index !== -1 ? index : 0;
                    this.isModalOpen = true;
                    document.body.style.overflow = 'hidden'; // Prevent scrolling
                },

                closeModal() {
                    this.isModalOpen = false;
                    document.body.style.overflow = 'auto'; // Restore scrolling
                },

                nextImage() {
                    this.currentModalIndex = (this.currentModalIndex + 1) % this.images.length;
                },

                prevImage() {
                    this.currentModalIndex = (this.currentModalIndex - 1 + this.images.length) % this.images.length;
                },

                incrementQuantity() {
                    this.quantity++;
                },

                decrementQuantity() {
                    if (this.quantity > 1) {
                        this.quantity--;
                    }
                },

                selectOption(optionId, valueId) {
                    this.selectedOptions[optionId] = valueId;
                    this.updateVariant();
                },

                updateVariant() {
                    let matchingVariant = this.variants.find(variant => {
                         return Object.values(this.selectedOptions).every(valId => variant.option_values.includes(valId)) 
                                && variant.option_values.length === Object.keys(this.selectedOptions).length;
                    });

                    if (matchingVariant) {
                        this.currentPrice = matchingVariant.price;
                        this.currentVariantId = matchingVariant.id;
                        if (matchingVariant.image) {
                            this.currentImage = "{{ asset('storage') }}/" + matchingVariant.image;
                        }
                    }
                },

                formatPrice(price) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(price);
                },
                
                updateMainImage(imageUrl, buttonElement) {
                     this.currentImage = imageUrl;
                     
                    // Reset all thumbnails
                    const thumbnails = document.querySelectorAll('.thumbnail-btn');
                    thumbnails.forEach(btn => {
                        btn.classList.remove('border-2', 'border-primary');
                        btn.classList.add('border', 'border-slate-200', 'dark:border-slate-700');
                    });

                    // Set active state on clicked button
                    if(buttonElement) {
                        buttonElement.classList.remove('border', 'border-slate-200', 'dark:border-slate-700');
                        buttonElement.classList.add('border-2', 'border-primary');
                    }
                }
            }
        }
    </script>

</x-app-layout>