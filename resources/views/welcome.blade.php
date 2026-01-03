<x-app-layout>
    <!-- Hero Section -->
    <div class="relative w-full min-h-screen flex items-center pb-28 overflow-hidden bg-background-light">
        <!-- Background Elements -->
        <div class="absolute top-0 right-0 w-1/2 h-full bg-stone-200/50 skew-x-12 transform origin-top-right"></div>
        <div
            class="absolute bottom-0 left-0 w-96 h-96 bg-stone-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse">
        </div>
        <div class="absolute top-20 right-20 w-72 h-72 bg-amber-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"
            style="animation-delay: 2s"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full z-10 relative">
            <div
                class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center justify-items-center lg:justify-items-stretch">

                <!-- Text Content -->
                <div class="max-w-2xl px-4 lg:px-0 mt-8 lg:mt-0">
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white border border-stone-200 shadow-sm mb-8 animate-fade-in-up">
                        <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                        <span class="text-xs font-semibold tracking-wide uppercase text-text-sub">Koleksi Terbaru
                            2025</span>
                    </div>

                    <h1
                        class="text-6xl md:text-8xl font-serif font-medium leading-[0.9] text-text-main mb-8 tracking-tight">
                        Welcome to <br />
                        <span
                            class="bg-clip-text text-transparent bg-gradient-to-r from-primary to-stone-600 italic pr-4">Alcraft.id</span>
                    </h1>

                    <p class="text-lg text-text-sub mb-10 leading-relaxed max-w-md font-light">
                        Eksplorasi estetika modern dengan sentuhan klasik. Kualitas premium buket, mahar, dan
                        aksesoris
                        yang dirancang untuk momen spesial tanpa kompromi.
                    </p>

                    <div class="flex items-center gap-4">
                        <a href="#"
                            class="group px-8 py-4 rounded-full bg-stone-900 text-white font-medium hover:bg-stone-800 transition-all hover:scale-105 shadow-xl shadow-stone-900/10 flex items-center gap-2">
                            Mulai Belanja
                            <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                        {{-- <a href="#"
                            class="px-8 py-4 rounded-full bg-white border border-stone-200 text-stone-700 font-medium hover:bg-stone-50 transition-all hover:border-stone-300 flex items-center gap-2 group">
                            <span
                                class="w-8 h-8 rounded-full bg-stone-100 flex items-center justify-center group-hover:bg-stone-200 transition-colors">
                                <svg class="w-3 h-3 text-stone-700" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                            </span>
                            Lihat Video
                        </a> --}}
                    </div>
                </div>

                <!-- Hero Image -->
                <div
                    class="relative cursor-pointer group w-full flex justify-center -mx-4 pr-16 lg:pr-0 lg:mx-0 lg:block lg:w-auto lg:ml-auto lg:mr-32 transform md:scale-100 origin-center lg:origin-bottom-right mt-16 lg:mt-0">
                    <!-- Floating Badge 1 -->
                    <div class="absolute top-20 left-6 lg:-left-12 z-20 bg-white p-4 rounded-2xl shadow-xl shadow-stone-200/50 animate-bounce"
                        style="animation-duration: 3s">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400 font-semibold uppercase">Material</p>
                                <p class="text-sm font-bold text-slate-900">100% Premium</p>
                            </div>
                        </div>
                    </div>

                    <!-- Main Image container for rotation/floating -->
                    <div class="relative z-10 w-[400px] h-[520px] flex items-center justify-center perspective-[1000px] animate-float group-hover:[animation-play-state:paused] group-hover:translate-y-0 group-hover:rotate-0 group-hover:scale-105 transition-all duration-500 ease-out before:content-[''] before:absolute before:inset-0 before:scale-125 before:bg-[radial-gradient(circle,rgba(236,72,153,0.1)_0%,rgba(255,255,255,0)_70%)] before:-z-10"
                        x-data="{
                            active: 0,
                            cards: {{ Js::from($heroProducts) }},
                            next() {
                                this.active = (this.active + 1) % this.cards.length;
                            },
                            prev() {
                                this.active = (this.active - 1 + this.cards.length) % this.cards.length;
                            },
                            getStyle(index) {
                                // Calculate position relative to active card
                                let offset = (index - this.active + this.cards.length) % this.cards.length;
                                
                                // We want the active card at front, next cards fanning out behind
                                // If offset is huge (meaning it's 'previous' in the loop), push it way back or hide
                                
                                let rotate = 0;
                                let translateX = 0;
                                let scale = 1;
                                let zIndex = 30 - offset; // Active is highest
                                let opacity = 1;
                                let transition = 'all 0.7s cubic-bezier(0.23, 1, 0.32, 1)'; // Smoother ease-out

                                if (offset === 0) {
                                    // Active Card
                                    rotate = 6; // matches original design tilt
                                    translateX = 0;
                                    scale = 1.05;
                                } else if (offset === 1) {
                                    // Next Card
                                    rotate = 12;
                                    translateX = 40;
                                    scale = 0.95;
                                    opacity = 0.5; // Increased transparency
                                } else if (offset === 2) {
                                    // 2nd Next Card
                                    rotate = 18;
                                    translateX = 80;
                                    scale = 0.9;
                                    opacity = 0.25; // Increased transparency
                                } else {
                                    // Others hidden/behind
                                    rotate = 0;
                                    translateX = -40; // Slide out to left to avoid ghosting behind active
                                    opacity = 0;
                                    scale = 0.8;
                                    zIndex = 0;
                                    transition = 'all 0.3s ease-out'; // Slightly slower than 0.2s for smoothness
                                }

                                return `
                                    transform: translateX(${translateX}px) rotate(${rotate}deg) scale(${scale});
                                    z-index: ${zIndex};
                                    opacity: ${opacity};
                                    transition: ${transition};
                                    will-change: transform, opacity;
                                `;
                            }
                        }" @click="next()">
                        <!-- Cards Loop -->
                        <template x-for="(card, index) in cards" :key="card.id">
                            <div class="absolute inset-0 transition-all duration-500 ease-out cursor-pointer origin-bottom-left"
                                :style="getStyle(index)">

                                <div
                                    class="w-full h-full bg-white p-3 rounded-[2.5rem] shadow-2xl shadow-stone-900/20 relative">
                                    <div class="rounded-[2rem] overflow-hidden relative w-full h-full">
                                        <img :src="card.image" :alt="card.title" class="object-cover w-full h-full">

                                        <!-- Card Info Overlay -->
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 transition-opacity duration-300"
                                            :class="{'opacity-100': active === index}">
                                            <div class="absolute bottom-8 left-8 text-white">
                                                <p class="text-sm font-light tracking-widest uppercase mb-1"
                                                    x-text="card.price"></p>
                                                <h3 class="text-2xl font-serif italic" x-text="card.title"></h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>

                    </div>

                    <!-- Floating Badge 2 -->
                    <div class="absolute bottom-20 right-6 lg:-right-4 z-20 bg-white p-4 rounded-2xl shadow-xl shadow-slate-200/50 animate-bounce"
                        style="animation-duration: 4s; animation-delay: 1s;">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-600 font-bold">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400 font-semibold uppercase">Rating</p>
                                <p class="text-sm font-bold text-slate-900">4.9/5.0</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Bottom Fade Gradient -->
        <div
            class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-slate-50 to-transparent z-10 pointer-events-none">
        </div>
    </div>

    <!-- Scrolling Text Banner -->
    <div class="w-full overflow-x-hidden py-10 -my-10">
        <div
            class="bg-stone-900 py-3 overflow-hidden rotate-3 transform mx-[-10px] scale-100 border-y-4 border-stone-700 shadow-xl z-20 relative">
            <div class="flex animate-marquee whitespace-nowrap">
                <div class="flex items-center gap-16 mx-8 text-white/90 font-serif text-xl italic tracking-wider">
                    <span>Gratis Ongkir Seluruh Indonesia</span>
                    <span class="w-2 h-2 rounded-full bg-primary block"></span>
                    <span>Garansi 30 Hari Pengembalian</span>
                    <span class="w-2 h-2 rounded-full bg-primary block"></span>
                    <span>Pembayaran Aman & Terpercaya</span>
                    <span class="w-2 h-2 rounded-full bg-primary block"></span>
                    <span>Gratis Ongkir Seluruh Indonesia</span>
                    <span class="w-2 h-2 rounded-full bg-primary block"></span>
                    <span>Garansi 30 Hari Pengembalian</span>
                    <span class="w-2 h-2 rounded-full bg-primary block"></span>
                    <span>Pembayaran Aman & Terpercaya</span>
                    <span class="w-2 h-2 rounded-full bg-primary block"></span>
                </div>
                <!-- Duplicate for seamless loop -->
                <div class="flex items-center gap-16 mx-8 text-white/90 font-serif text-xl italic tracking-wider"
                    aria-hidden="true">
                    <span>Gratis Ongkir Seluruh Indonesia</span>
                    <span class="w-2 h-2 rounded-full bg-primary block"></span>
                    <span>Garansi 30 Hari Pengembalian</span>
                    <span class="w-2 h-2 rounded-full bg-primary block"></span>
                    <span>Pembayaran Aman & Terpercaya</span>
                    <span class="w-2 h-2 rounded-full bg-primary block"></span>
                    <span>Gratis Ongkir Seluruh Indonesia</span>
                    <span class="w-2 h-2 rounded-full bg-primary block"></span>
                    <span>Garansi 30 Hari Pengembalian</span>
                    <span class="w-2 h-2 rounded-full bg-primary block"></span>
                    <span>Pembayaran Aman & Terpercaya</span>
                    <span class="w-2 h-2 rounded-full bg-primary block"></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Placeholder for Curated Section -->
    {{-- <div class="relative py-20 bg-white">
        <div
            class="absolute top-0 left-0 w-full h-32 bg-gradient-to-b from-slate-50 to-transparent z-10 pointer-events-none">
        </div>
    </div> --}}

    </div>
    <!-- Categories Section -->
    <div class="w-full max-w-7xl px-4 sm:px-6 pt-20 lg:px-8 py-10">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-text-main dark:text-white text-2xl font-bold leading-tight">Shop by Category</h2>
            <a class="text-primary text-sm font-bold hover:underline flex items-center gap-1" href="#">
                View All <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
            @foreach ($categories as $category)
            <a class="group flex flex-col gap-3 items-center text-center cursor-pointer" href="#">
                <div
                    class="w-full aspect-square rounded-full overflow-hidden border-2 border-transparent group-hover:border-primary transition-all p-1">
                    <div class="w-full h-full rounded-full bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                        data-alt="{{ $category->name }}"
                        style="background-image: url('{{ $category->image ? asset('storage/' . $category->image) : 'https://via.placeholder.com/150' }}');">
                    </div>
                </div>
                <span class="text-text-main dark:text-white font-semibold group-hover:text-primary transition-colors">{{
                    $category->name }}</span>
            </a>
            @endforeach
        </div>
    </div>
    <!-- Promo Banner -->
    {{-- <div class="w-full max-w-7xl px-4 sm:px-6 lg:px-8 py-8">
        <div class="relative w-full rounded-xl overflow-hidden bg-background-dark text-white">
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-transparent z-10"></div>
            <div class="relative z-20 flex flex-col md:flex-row items-center justify-between p-8 md:p-12 gap-8">
                <div class="flex flex-col gap-4 max-w-xl text-center md:text-left">
                    <span
                        class="px-3 py-1 bg-amber-600 text-white text-xs font-bold uppercase rounded-full w-fit mx-auto md:mx-0">Limited
                        Time Offer</span>
                    <h2 class="text-3xl md:text-5xl font-black leading-tight">Flash Sale: Premium Audio Gear</h2>
                    <p class="text-gray-300 text-lg">Experience crystal clear sound with up to <span
                            class="text-white font-bold">50% OFF</span> on selected wireless headphones.</p>
                    <div class="flex gap-4 justify-center md:justify-start pt-4">
                        <div class="flex flex-col items-center bg-white/10 backdrop-blur-sm rounded p-3 min-w-[60px]">
                            <span class="font-bold text-xl">02</span>
                            <span class="text-xs uppercase text-gray-400">Days</span>
                        </div>
                        <div class="flex flex-col items-center bg-white/10 backdrop-blur-sm rounded p-3 min-w-[60px]">
                            <span class="font-bold text-xl">14</span>
                            <span class="text-xs uppercase text-gray-400">Hrs</span>
                        </div>
                        <div class="flex flex-col items-center bg-white/10 backdrop-blur-sm rounded p-3 min-w-[60px]">
                            <span class="font-bold text-xl">45</span>
                            <span class="text-xs uppercase text-gray-400">Mins</span>
                        </div>
                    </div>
                    <button
                        class="mt-4 bg-primary hover:bg-primary/90 text-white font-bold py-3 px-8 rounded-lg w-fit mx-auto md:mx-0 transition-colors">
                        Grab the Deal
                    </button>
                </div>
                <!-- Image -->
                <div class="relative w-full md:w-1/2 h-64 md:h-80">
                    <img alt="High-end wireless headphones on dark background"
                        class="absolute right-0 top-0 h-full w-full object-contain md:object-right mix-blend-lighten"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCIEeyI4G88EEbPZ-FGDNEYJfmUCw78Gc2DUmrYOjToJQw0T0fBG6YBTIuU3R_S71bHpDal1cSOLRWnZQFUEejvxYMNBEYqfOC9vJblgbZH2-qrOzd7tOKt1fSlCFWLi7MeJyeH8wThWxEMTZrCrnyuDyYSMEOPaAA8f2Ox1OD0N6uRCCdzTCcAhOQs9Sw5MJI9mulzA4SMwf-qJlMFQYY_lKV97IRsX9a4xCiItqWjj5ID79mSB0eWjSuDFja1_9yfOME2ibY1BQ" />
                </div>
            </div>
        </div>
    </div> --}}
    <!-- Featured Products -->
    <div class="w-full bg-gray-50 dark:bg-[#0b1116] py-16 transition-colors duration-300" x-data="{
        scrollLeft() {
            $refs.container.scrollBy({ left: -350, behavior: 'smooth' });
        },
        scrollRight() {
            $refs.container.scrollBy({ left: 350, behavior: 'smooth' });
        }
    }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                <div>
                    <h4 class="text-primary font-semibold tracking-wider uppercase text-sm mb-2">Collections</h4>
                    <h2 class="text-gray-900 dark:text-white text-3xl md:text-4xl font-extrabold leading-tight">
                        Featured Products
                    </h2>
                </div>

                <!-- Navigation / View All -->
                <div class="flex items-center gap-3">
                    <a href="#"
                        class="text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-primary transition-colors">View
                        All</a>
                    <div class="flex gap-2">
                        <button @click="scrollLeft()"
                            class="flex items-center justify-center w-10 h-10 rounded-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300 hover:bg-primary hover:text-white hover:border-primary shadow-sm transition-all duration-300">
                            <span class="material-symbols-outlined text-xl">arrow_back</span>
                        </button>
                        <button @click="scrollRight()"
                            class="flex items-center justify-center w-10 h-10 rounded-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300 hover:bg-primary hover:text-white hover:border-primary shadow-sm transition-all duration-300">
                            <span class="material-symbols-outlined text-xl">arrow_forward</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Product Slider Container -->
            <div x-ref="container"
                class="flex gap-8 overflow-x-auto pb-8 snap-x snap-mandatory scrollbar-hide sm:mx-0 sm:px-0">
                @foreach($featuredProducts as $product)
                <!-- Product Card -->
                <div
                    class="min-w-[280px] md:min-w-[320px] snap-start group relative bg-white dark:bg-[#151f2b] rounded-2xl border border-gray-100 dark:border-gray-800 shadow-sm hover:shadow-[0_20px_50px_rgba(8,_112,_184,_0.07)] dark:hover:shadow-none transition-all duration-500 overflow-hidden flex flex-col">

                    <!-- Image Container -->
                    <div class="relative w-full aspect-[4/5] overflow-hidden bg-gray-100 dark:bg-gray-800">

                        <!-- Floating Badges -->
                        <div class="absolute top-3 left-3 z-20 flex flex-col gap-2">
                            <!-- Rating Badge -->
                            <div
                                class="bg-white/90 dark:bg-black/60 backdrop-blur-md px-2.5 py-1 rounded-lg text-xs font-bold text-gray-800 dark:text-white shadow-sm flex items-center gap-1">
                                <span class="material-symbols-outlined text-yellow-400 text-[16px] fill-1">star</span>
                                {{ number_format(rand(45, 50) / 10, 1) }}
                            </div>
                            <!-- Sale Badge (Optional Logic) -->
                            @if(rand(0,1))
                            <div
                                class="bg-red-500/90 backdrop-blur-md px-2.5 py-1 rounded-lg text-xs font-bold text-white shadow-sm">
                                -20%
                            </div>
                            @endif
                        </div>

                        <!-- Floating Actions (Wishlist & Quick View) - Slide in from right -->
                        <div
                            class="absolute top-3 -right-12 group-hover:right-3 z-20 flex flex-col gap-2 transition-all duration-300 ease-out">
                            <button
                                class="w-10 h-10 rounded-full bg-white dark:bg-gray-800 text-gray-500 dark:text-gray-300 hover:bg-red-500 hover:text-white shadow-lg flex items-center justify-center transition-colors transform hover:scale-110"
                                title="Add to Wishlist">
                                <span class="material-symbols-outlined text-[20px]">favorite</span>
                            </button>
                            <button
                                class="w-10 h-10 rounded-full bg-white dark:bg-gray-800 text-gray-500 dark:text-gray-300 hover:bg-primary hover:text-white shadow-lg flex items-center justify-center transition-colors transform hover:scale-110 delay-75"
                                title="Quick View">
                                <span class="material-symbols-outlined text-[20px]">visibility</span>
                            </button>
                        </div>

                        <!-- Product Image -->
                        <a href="{{ route('products.show', $product) }}" class="block w-full h-full">
                            <div class="w-full h-full bg-center bg-cover transition-transform duration-700 ease-in-out group-hover:scale-110"
                                style="background-image: url('{{ $product->image ? asset('storage/' . $product->image) : 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&q=80&w=600' }}');">
                            </div>
                        </a>

                        <!-- Add to Cart Button - Slides up from bottom -->
                        <div
                            class="absolute bottom-0 left-0 right-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-out z-10">
                            <a href="{{ route('products.show', $product) }}"
                                class="w-full flex items-center justify-center gap-2 bg-white/95 dark:bg-gray-800/95 backdrop-blur-sm text-gray-900 dark:text-white py-3 rounded-xl font-semibold shadow-lg hover:bg-primary hover:text-white transition-all">
                                <span class="material-symbols-outlined text-[20px]">shopping_bag</span>
                                Add to Cart
                            </a>
                        </div>
                    </div>

                    <!-- Content Info -->
                    <div class="p-5 flex flex-col flex-grow">
                        <div class="mb-1">
                            <p class="text-xs text-primary font-bold uppercase tracking-wide">Category</p>
                        </div>

                        <a href="{{ route('products.show', $product) }}"
                            class="block group-hover:text-primary transition-colors">
                            <h3 class="text-gray-900 dark:text-white font-bold text-lg leading-snug truncate mb-2">
                                {{ $product->name }}
                            </h3>
                        </a>

                        <p class="text-gray-500 dark:text-gray-400 text-sm line-clamp-2 mb-4 flex-grow">
                            {{ $product->description }}
                        </p>

                        <div
                            class="flex items-end justify-between pt-4 border-t border-gray-100 dark:border-gray-800 mt-auto">
                            <div class="flex flex-col">
                                <span class="text-xs text-gray-400 line-through">Rp {{ number_format($product->price *
                                    1.2, 0, ',', '.') }}</span>
                                <span class="text-xl font-extrabold text-gray-900 dark:text-white">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </span>
                            </div>

                            <!-- Mobile Only Cart Icon (since hover doesn't exist on touch) -->
                            <button
                                class="lg:hidden w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white flex items-center justify-center active:scale-95 transition-transform">
                                <span class="material-symbols-outlined text-[20px]">add</span>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- New Arrivals Section (Grid) -->
    <div class="w-full max-w-7xl px-4 sm:px-6 lg:px-8 py-10">
        <h2 class="text-text-main dark:text-white text-2xl font-bold leading-tight mb-8">New Arrivals</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
            @foreach($newArrivals as $product)
            <a class="group block relative rounded-lg overflow-hidden bg-card-light dark:bg-card-dark border border-stone-200 dark:border-stone-800"
                href="{{ route('products.show', $product) }}">
                <div class="aspect-square bg-stone-100 dark:bg-stone-900 overflow-hidden">
                    <div class="w-full h-full bg-center bg-cover group-hover:scale-105 transition-transform duration-300"
                        data-alt="{{ $product->name }}"
                        style='background-image: url("{{ $product->image ? asset("storage/" . $product->image) : "https://via.placeholder.com/300" }}");'>
                    </div>
                </div>
                <div class="p-3">
                    <h4 class="font-bold text-sm text-text-main dark:text-white truncate">{{ $product->name }}</h4>
                    <p class="text-xs text-text-sub mt-1">{{ $product->category ? $product->category->name :
                        'Uncategorized' }}</p>
                    <span class="block mt-2 font-bold text-primary">Rp {{ number_format($product->price, 0, ',', '.')
                        }}</span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    <!-- Newsletter Section -->
    <div class="w-full bg-primary/5 dark:bg-primary/10 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="max-w-2xl mx-auto flex flex-col items-center gap-4">
                <span class="material-symbols-outlined text-4xl text-primary">mail</span>
                <h2 class="text-3xl font-bold text-text-main dark:text-white">Subscribe to our Newsletter</h2>
                <p class="text-text-sub dark:text-stone-400 mb-4">Get the latest updates on new products and
                    upcoming sales.</p>
                <div class="flex flex-col sm:flex-row gap-3 w-full max-w-md">
                    <input
                        class="flex-1 px-4 py-3 rounded-lg border border-stone-200 dark:border-stone-800 bg-white dark:bg-stone-900 focus:ring-2 focus:ring-primary focus:border-primary outline-none text-text-main dark:text-white"
                        placeholder="Enter your email address" type="email" />
                    <button
                        class="px-6 py-3 bg-primary hover:bg-primary/90 text-white font-bold rounded-lg transition-colors whitespace-nowrap">
                        Subscribe
                    </button>
                </div>
                <p class="text-xs text-text-sub dark:text-stone-400 mt-2">We respect your privacy. Unsubscribe at
                    any time.</p>
            </div>
        </div>
    </div>
</x-app-layout>