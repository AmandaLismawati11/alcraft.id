<x-app-layout>
    <div class="flex flex-col lg:px-40 py-5 w-full max-w-[1440px] mx-auto">
        <!-- Breadcrumbs -->
        <div class="flex flex-wrap items-center gap-2 pb-6 text-sm px-4">
            <a class="text-[#4c739a] dark:text-gray-400 font-medium hover:text-primary transition-colors"
                href="{{ route('home') }}">Home</a>
            <span class="text-[#4c739a] dark:text-gray-500 font-medium">/</span>
            <span class="text-[#0d141b] dark:text-white font-medium">My Cart</span>
        </div>

        <!-- Page Heading -->
        <div class="mb-8 px-4">
            <h1
                class="text-[#0d141b] dark:text-white text-3xl md:text-4xl font-extrabold leading-tight tracking-[-0.033em]">
                My Cart ({{ $cart ? $cart->items->count() : 0 }} Items)
            </h1>
        </div>

        @if(session('success'))
        <div class="mb-4 px-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        </div>
        @endif

        @if(!$cart || $cart->items->count() == 0)
        <div class="px-4 py-12 text-center">
            <span class="material-symbols-outlined text-6xl text-gray-300 mb-4">shopping_cart_off</span>
            <h2 class="text-xl font-bold text-gray-600 dark:text-gray-300">Your cart is empty</h2>
            <a href="{{ route('products.index') }}"
                class="mt-4 inline-block bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-600 transition-colors">
                Start Shopping
            </a>
        </div>
        @else
        <div class="flex flex-col lg:flex-row gap-8 px-4">
            <!-- Left Column: Cart Items -->
            <div class="flex-1 flex flex-col gap-4">
                <!-- Header Row for Desktop -->
                <div
                    class="hidden md:grid grid-cols-12 gap-4 px-4 py-3 text-sm font-semibold text-[#4c739a] dark:text-gray-400 border-b border-[#e7edf3] dark:border-gray-700">
                    <div class="col-span-6">Product</div>
                    <div class="col-span-2 text-center">Price</div>
                    <div class="col-span-2 text-center">Quantity</div>
                    <div class="col-span-2 text-right">Total</div>
                </div>

                @foreach($cart->items as $item)
                @php
                $price = $item->variant ? $item->variant->price : $item->product->price;
                $image = $item->variant && $item->variant->image ? asset('storage/' . $item->variant->image) :
                asset('storage/' . $item->product->image);
                $total = $price * $item->quantity;
                @endphp
                <div x-data="{ 
                            quantity: {{ $item->quantity }}, 
                            itemTotal: {{ $total }},
                            loading: false,
                            updateQuantity(qty) {
                                if (qty < 1) return;
                                this.loading = true;
                                this.quantity = qty; // Optimistic UI update
                                
                                fetch('{{ route('cart.update', $item) }}', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                        'Accept': 'application/json'
                                    },
                                    body: JSON.stringify({
                                        _method: 'PATCH',
                                        quantity: qty
                                    })
                                })
                                .then(response => response.json())
                                .then(data => {
                                    this.itemTotal = data.item_total;
                                    // Emit event or update global cart stores if complex, 
                                    // for now we will assume the order summary needs to be updated too.
                                    // Since Order Summary is outside this scope, let's use a global event.
                                    window.dispatchEvent(new CustomEvent('cart-updated', { detail: data }));
                                    this.loading = false;
                                })
                                .catch(error => {
                                    console.error('Error:', error);
                                    this.loading = false;
                                    // Revert on error if needed
                                });
                            },
                            formatPrice(price) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(price);
                            }
                        }"
                    class="group flex flex-col md:grid md:grid-cols-12 gap-4 items-center bg-white dark:bg-[#1a2632] p-4 rounded-2xl shadow-sm border border-[#e7edf3] dark:border-gray-800 transition-all hover:shadow-md">
                    <!-- Product Info -->
                    <div class="col-span-6 flex items-start gap-4 w-full">
                        <div class="relative shrink-0 overflow-hidden rounded-xl size-24 bg-gray-100">
                            <div class="w-full h-full bg-center bg-no-repeat bg-cover"
                                style='background-image: url("{{ $image }}");'></div>
                        </div>
                        <div class="flex flex-col gap-1 w-full">
                            <h3 class="text-[#0d141b] dark:text-white text-base md:text-lg font-bold leading-tight">
                                <a href="{{ route('products.show', $item->product) }}"
                                    class="hover:text-primary transition-colors">
                                    {{ $item->product->name }}
                                </a>
                            </h3>
                            @if($item->variant)
                            <p class="text-[#4c739a] dark:text-gray-400 text-sm font-medium">
                                Variant: {{ $item->variant->name }}
                            </p>
                            @endif

                            <form action="{{ route('cart.destroy', $item) }}" method="POST" class="mt-2 md:hidden">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="text-red-500 text-sm font-medium flex items-center gap-1 hover:text-red-600">
                                    <span class="material-symbols-outlined text-[18px]">delete</span> Remove
                                </button>
                            </form>
                        </div>
                    </div>
                    <!-- Price -->
                    <div
                        class="col-span-2 text-center w-full flex justify-between md:justify-center items-center md:items-center">
                        <span class="md:hidden text-sm text-gray-500 font-medium">Price:</span>
                        <span class="text-[#0d141b] dark:text-white font-bold text-base">Rp {{ number_format($price, 0,
                            ',', '.') }}</span>
                    </div>
                    <!-- Quantity -->
                    <div class="col-span-2 flex justify-center w-full md:w-auto mt-2 md:mt-0">
                        <div
                            class="flex items-center rounded-lg border border-[#e7edf3] dark:border-gray-600 bg-[#f6f7f8] dark:bg-[#253240] p-1">

                            <button @click="updateQuantity(quantity - 1)" :disabled="quantity <= 1 || loading"
                                class="flex size-8 items-center justify-center rounded-md bg-white dark:bg-[#1a2632] text-[#0d141b] dark:text-white shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors disabled:opacity-50">
                                <span class="material-symbols-outlined text-[16px]">remove</span>
                            </button>

                            <input
                                class="w-10 bg-transparent text-center text-sm font-bold text-[#0d141b] dark:text-white outline-none border-none p-0 focus:ring-0"
                                readonly="" type="text" x-model="quantity" />

                            <button @click="updateQuantity(quantity + 1)" :disabled="loading"
                                class="flex size-8 items-center justify-center rounded-md bg-white dark:bg-[#1a2632] text-[#0d141b] dark:text-white shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors disabled:opacity-50">
                                <span class="material-symbols-outlined text-[16px]">add</span>
                            </button>
                        </div>
                    </div>
                    <!-- Total & Action -->
                    <div
                        class="col-span-2 w-full flex justify-between md:flex-col md:items-end md:justify-center gap-2 mt-2 md:mt-0">
                        <span class="md:hidden text-sm text-gray-500 font-medium">Total:</span>
                        <span class="text-primary font-extrabold text-lg" x-text="formatPrice(itemTotal)">Rp {{
                            number_format($total, 0, ',', '.')
                            }}</span>

                        <form action="{{ route('cart.destroy', $item) }}" method="POST" class="hidden md:flex">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-[#4c739a] dark:text-gray-500 hover:text-red-500 transition-colors p-2 rounded-full hover:bg-red-50 dark:hover:bg-red-900/20"
                                title="Remove item">
                                <span class="material-symbols-outlined text-[20px]">delete</span>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach

                <div class="mt-4 flex justify-between items-center">
                    <a class="flex items-center gap-2 text-sm font-bold text-primary hover:text-primary/80 transition-colors"
                        href="{{ route('products.index') }}">
                        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                        Continue Shopping
                    </a>
                </div>
            </div>

            <!-- Right Column: Order Summary (Sticky) -->
            <div class="w-full lg:w-[380px] shrink-0">
                @php
                $subtotal = $cart->items->sum(function($item) {
                return ($item->variant ? $item->variant->price : $item->product->price) * $item->quantity;
                });
                $tax = $subtotal * 0.1;
                $total = $subtotal + $tax;
                @endphp
                <div x-data="{
                        subtotal: {{ $subtotal }},
                        tax: {{ $tax }},
                        total: {{ $total }},
                        updateSummary(detail) {
                            this.subtotal = detail.subtotal;
                            this.tax = detail.tax;
                            this.total = detail.total;
                        },
                        formatPrice(price) {
                             return 'Rp ' + new Intl.NumberFormat('id-ID').format(price);
                        }
                    }" @cart-updated.window="updateSummary($event.detail)"
                    class="sticky top-24 rounded-2xl bg-white dark:bg-[#1a2632] border border-[#e7edf3] dark:border-gray-800 p-6 shadow-lg">
                    <h2 class="text-xl font-extrabold text-[#0d141b] dark:text-white mb-6">Order Summary</h2>
                    <!-- Cost Breakdown -->
                    <div class="flex flex-col gap-3 pb-6 border-b border-[#e7edf3] dark:border-gray-700">
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-[#4c739a] dark:text-gray-400 font-medium">Subtotal</span>
                            <span class="text-[#0d141b] dark:text-white font-bold" x-text="formatPrice(subtotal)">Rp {{
                                number_format($subtotal, 0,
                                ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-[#4c739a] dark:text-gray-400 font-medium">Tax (10%)</span>
                            <span class="text-[#0d141b] dark:text-white font-bold" x-text="formatPrice(tax)">Rp {{
                                number_format($tax, 0, ',',
                                '.') }}</span>
                        </div>
                    </div>

                    <!-- Total -->
                    <div class="py-6">
                        <div class="flex justify-between items-end mb-1">
                            <span class="text-base font-bold text-[#0d141b] dark:text-white">Total</span>
                            <span class="text-2xl font-black text-[#0d141b] dark:text-white"
                                x-text="formatPrice(total)">Rp {{ number_format($total,
                                0, ',', '.') }}</span>
                        </div>
                        <p class="text-right text-xs text-[#4c739a] dark:text-gray-500 mb-6">Including Tax</p>
                        <a href="{{ route('checkout.index') }}"
                            class="w-full rounded-xl bg-primary py-4 text-base font-bold text-white shadow-lg hover:bg-blue-600 active:scale-[0.98] transition-all flex items-center justify-center gap-2 group">
                            Proceed to Checkout
                            <span
                                class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</x-app-layout>