<nav
    class="sticky top-0 z-50 w-full bg-slate-50/95 dark:bg-[#111a22]/95 backdrop-blur-sm border-b border-[#e7edf3] dark:border-[#22303e]">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center max-w-7xl mx-auto justify-between h-16 sm:h-20 gap-4">
            <!-- Logo & Brand -->
            <div class="flex items-center gap-2 flex-shrink-0">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <div class="h-8 w-auto">
                        <img src="{{ asset('image/logo.png') }}" alt="Alcraft.id Logo"
                            class="h-full w-auto object-contain" />
                    </div>
                    <span class="text-xl font-bold tracking-tight text-[#0d141b] dark:text-white"></span>
                </a>
            </div>
            <!-- Search Bar (Hidden on mobile, visible on lg) -->
            <div class="hidden lg:flex flex-1 max-w-lg mx-4">
                <div class="relative w-full">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="material-symbols-outlined text-[#4c739a]">search</span>
                    </div>
                    <input
                        class="block w-full pl-10 pr-3 py-2.5 border-none rounded-lg bg-[#e7edf3] dark:bg-[#1a2632] text-sm text-[#0d141b] dark:text-white placeholder-[#4c739a] focus:ring-2 focus:ring-primary focus:bg-white dark:focus:bg-[#111a22] transition-colors"
                        placeholder="Search for products, brands and more..." type="text" />
                </div>
            </div>
            <!-- Nav Links & Actions -->
            <div class="flex items-center gap-6">
                <div class="hidden md:flex items-center gap-6">
                    <a class="text-sm font-medium text-[#0d141b] dark:text-white hover:text-primary dark:hover:text-primary transition-colors"
                        href="{{ url('/') }}">Home</a>
                    <a class="text-sm font-medium text-[#0d141b] dark:text-white hover:text-primary dark:hover:text-primary transition-colors"
                        href="{{ route('products.index') }}">Products</a>
                    {{-- <a
                        class="text-sm font-medium text-[#0d141b] dark:text-white hover:text-primary dark:hover:text-primary transition-colors"
                        href="{{ route('products.index') }}">Categories</a> --}}
                    {{-- <a
                        class="text-sm font-medium text-[#0d141b] dark:text-white hover:text-primary dark:hover:text-primary transition-colors"
                        href="#">Deals</a> --}}
                </div>
                <div class="flex items-center gap-3">
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button @click="open = !open"
                            class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#e7edf3] dark:bg-[#1a2632] hover:bg-[#dbe3eb] dark:hover:bg-[#253545] text-[#0d141b] dark:text-white transition-colors">
                            <span class="material-symbols-outlined text-[24px]">person</span>
                        </button>

                        <div x-show="open" x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="transform opacity-0 scale-95"
                            x-transition:enter-end="transform opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="transform opacity-100 scale-100"
                            x-transition:leave-end="transform opacity-0 scale-95"
                            class="absolute right-0 top-full mt-2 w-48 rounded-lg bg-white dark:bg-[#1a2632] shadow-lg ring-1 ring-black ring-opacity-5 z-50 py-1 overflow-hidden"
                            style="display: none;">

                            @auth
                            <div class="px-4 py-2 border-b border-[#e7edf3] dark:border-[#22303e]">
                                <p class="text-sm font-medium text-[#0d141b] dark:text-white truncate">
                                    {{ Auth::user()->name }}
                                </p>
                                <p class="text-xs text-[#4c739a] truncate">{{ Auth::user()->email }}</p>
                            </div>

                            @role('admin')
                            <a href="{{ route('admin.dashboard') }}"
                                class="flex w-full items-center px-4 py-2 text-sm text-[#0d141b] dark:text-white hover:bg-[#e7edf3] dark:hover:bg-[#253545] transition-colors gap-2">
                                <span class="material-symbols-outlined text-[20px]">dashboard</span>
                                Dashboard
                            </a>
                            @endrole

                            <a href="{{ route('profile.edit') }}"
                                class="flex w-full items-center px-4 py-2 text-sm text-[#0d141b] dark:text-white hover:bg-[#e7edf3] dark:hover:bg-[#253545] transition-colors gap-2">
                                <span class="material-symbols-outlined text-[20px]">person</span>
                                Profile
                            </a>

                            <form method="POST" action="{{ route('logout') }}" class="w-full">
                                @csrf
                                <button type="submit"
                                    class="flex w-full items-center px-4 py-2 text-sm text-red-500 hover:bg-red-50 dark:hover:bg-red-900/10 transition-colors gap-2">
                                    <span class="material-symbols-outlined text-[20px]">logout</span>
                                    Log Out
                                </button>
                            </form>
                            @else
                            <a href="{{ route('login') }}"
                                class="flex w-full items-center px-4 py-2 text-sm text-[#0d141b] dark:text-white hover:bg-[#e7edf3] dark:hover:bg-[#253545] transition-colors gap-2">
                                <span class="material-symbols-outlined text-[20px]">login</span>
                                Log In
                            </a>
                            <a href="{{ route('register') }}"
                                class="flex w-full items-center px-4 py-2 text-sm text-[#0d141b] dark:text-white hover:bg-[#e7edf3] dark:hover:bg-[#253545] transition-colors gap-2">
                                <span class="material-symbols-outlined text-[20px]">person_add</span>
                                Sign Up
                            </a>
                            @endauth
                        </div>
                    </div>
                    <a href="{{ route('cart.index') }}"
                        class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#e7edf3] dark:bg-[#1a2632] hover:bg-[#dbe3eb] dark:hover:bg-[#253545] text-[#0d141b] dark:text-white transition-colors relative">
                        <span class="material-symbols-outlined text-[20px]">shopping_cart</span>
                        @auth
                        @php
                        $cartCount = Auth::user()->cart?->items->count() ?? 0;
                        @endphp
                        @if($cartCount > 0)
                        <span
                            class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white">{{
                            $cartCount }}</span>
                        @endif
                        @endauth
                    </a>
                    <!-- Mobile Menu Button -->
                    <button
                        class="md:hidden flex h-10 w-10 items-center justify-center rounded-lg hover:bg-slate-100 dark:hover:bg-[#1a2632] text-[#0d141b] dark:text-white">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</nav>