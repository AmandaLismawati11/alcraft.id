<x-app-layout>
    <div class="flex-1 max-w-[1280px] w-full mx-auto p-4 md:p-6 lg:p-8">
        <!-- Breadcrumbs -->
        <div class="flex flex-wrap items-center gap-2 mb-8 text-sm">
            <a class="text-[#4c739a] hover:text-primary transition-colors" href="{{ route('home') }}">Home</a>
            <span class="text-[#4c739a] material-symbols-outlined text-[16px]">chevron_right</span>
            <span class="text-[#0d141b] dark:text-white font-medium">My Account</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Sidebar Navigation -->
            <aside class="lg:col-span-3">
                <div
                    class="bg-white dark:bg-[#1a2632] rounded-xl p-6 shadow-sm border border-[#e7edf3] dark:border-gray-800 sticky top-24">
                    <div class="flex flex-col items-center mb-8 text-center">
                        <div class="relative mb-4">
                            <div class="bg-center bg-no-repeat bg-cover rounded-full size-24 border-4 border-[#f6f7f8] dark:border-gray-700"
                                data-alt="Profile picture of {{ Auth::user()->name }}"
                                style='background-image: url("https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random");'>
                            </div>
                            {{-- <button
                                class="absolute bottom-0 right-0 bg-primary hover:bg-primary/90 text-white p-1.5 rounded-full shadow-md transition-colors">
                                <span class="material-symbols-outlined text-[16px]">edit</span>
                            </button> --}}
                        </div>
                        <h1 class="text-[#0d141b] dark:text-white text-lg font-bold">{{ Auth::user()->name }}</h1>
                        <p class="text-[#4c739a] text-sm">{{ Auth::user()->email }}</p>
                    </div>
                    <nav class="flex flex-col gap-2">
                        <a class="flex items-center gap-3 px-4 py-3 rounded-lg bg-primary/10 text-primary font-medium transition-colors"
                            href="#">
                            <span class="material-symbols-outlined icon-fill">dashboard</span>
                            <span>Dashboard</span>
                        </a>
                        <!-- Temporarily linking specific settings to hash checks or separate pages if needed -->
                        {{-- <a
                            class="flex items-center gap-3 px-4 py-3 rounded-lg text-[#4c739a] hover:bg-[#f6f7f8] dark:hover:bg-gray-700 hover:text-[#0d141b] dark:hover:text-white transition-colors"
                            href="{{ route('profile.edit') }}">
                            <span class="material-symbols-outlined">person</span>
                            <span>Profile Settings</span>
                        </a> --}}
                        <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-[#4c739a] hover:bg-[#f6f7f8] dark:hover:bg-gray-700 hover:text-[#0d141b] dark:hover:text-white transition-colors"
                            href="#">
                            <span class="material-symbols-outlined">inventory_2</span>
                            <span>My Orders</span>
                        </a>
                        <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-[#4c739a] hover:bg-[#f6f7f8] dark:hover:bg-gray-700 hover:text-[#0d141b] dark:hover:text-white transition-colors"
                            href="#">
                            <span class="material-symbols-outlined">location_on</span>
                            <span>Addresses</span>
                        </a>
                        <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-[#4c739a] hover:bg-[#f6f7f8] dark:hover:bg-gray-700 hover:text-[#0d141b] dark:hover:text-white transition-colors"
                            href="#">
                            <span class="material-symbols-outlined">credit_card</span>
                            <span>Payment Methods</span>
                        </a>
                        <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-[#4c739a] hover:bg-[#f6f7f8] dark:hover:bg-gray-700 hover:text-[#0d141b] dark:hover:text-white transition-colors"
                            href="#">
                            <span class="material-symbols-outlined">notifications</span>
                            <span>Notifications</span>
                        </a>
                        <div class="h-px bg-[#e7edf3] dark:bg-gray-700 my-2"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="flex items-center gap-3 px-4 py-3 rounded-lg text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors w-full text-left">
                                <span class="material-symbols-outlined">logout</span>
                                <span>Sign Out</span>
                            </button>
                        </form>
                    </nav>
                </div>
            </aside>

            <!-- Main Content Area -->
            <main class="lg:col-span-9 flex flex-col gap-8">
                <!-- Welcome & Stats -->
                <section>
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
                        <div>
                            <h2 class="text-2xl md:text-3xl font-bold text-[#0d141b] dark:text-white mb-2">Hello, {{
                                explode(' ', Auth::user()->name)[0] }}!</h2>
                            <p class="text-[#4c739a]">Here is what's happening with your account today.</p>
                        </div>
                        <a href="{{ route('products.index') }}"
                            class="bg-primary hover:bg-primary/90 text-white px-5 py-2.5 rounded-lg font-bold text-sm transition-colors shadow-lg shadow-primary/20">
                            Go to Shop
                        </a>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div
                            class="bg-white dark:bg-[#1a2632] p-6 rounded-xl border border-[#e7edf3] dark:border-gray-800 shadow-sm hover:shadow-md transition-shadow cursor-default group">
                            <div class="flex items-start justify-between mb-4">
                                <div class="bg-blue-50 dark:bg-blue-900/30 p-3 rounded-lg text-blue-600">
                                    <span class="material-symbols-outlined icon-fill">local_shipping</span>
                                </div>
                                @php
                                $activeOrdersCount = Auth::user()->orders()->whereIn('status', ['pending', 'processing',
                                'shipped'])->count();
                                @endphp
                                @if($activeOrdersCount > 0)
                                <span
                                    class="bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-xs font-bold px-2 py-1 rounded-full">+{{
                                    $activeOrdersCount }}
                                    New</span>
                                @endif
                            </div>
                            <p class="text-[#4c739a] text-sm font-medium mb-1">Active Orders</p>
                            <p
                                class="text-[#0d141b] dark:text-white text-3xl font-bold group-hover:text-primary transition-colors">
                                {{ $activeOrdersCount }}</p>
                        </div>
                        <div
                            class="bg-white dark:bg-[#1a2632] p-6 rounded-xl border border-[#e7edf3] dark:border-gray-800 shadow-sm hover:shadow-md transition-shadow cursor-default group">
                            <div class="flex items-start justify-between mb-4">
                                <div class="bg-orange-50 dark:bg-orange-900/30 p-3 rounded-lg text-orange-500">
                                    <span class="material-symbols-outlined icon-fill">shopping_cart</span>
                                </div>
                            </div>
                            <p class="text-[#4c739a] text-sm font-medium mb-1">In Cart</p>
                            <p
                                class="text-[#0d141b] dark:text-white text-3xl font-bold group-hover:text-orange-500 transition-colors">
                                {{ Auth::user()->cart?->items->count() ?? 0 }}</p>
                        </div>
                        <div
                            class="bg-white dark:bg-[#1a2632] p-6 rounded-xl border border-[#e7edf3] dark:border-gray-800 shadow-sm hover:shadow-md transition-shadow cursor-default group">
                            <div class="flex items-start justify-between mb-4">
                                <div class="bg-pink-50 dark:bg-pink-900/30 p-3 rounded-lg text-pink-500">
                                    <span class="material-symbols-outlined icon-fill">favorite</span>
                                </div>
                            </div>
                            <p class="text-[#4c739a] text-sm font-medium mb-1">Wishlist</p>
                            <p
                                class="text-[#0d141b] dark:text-white text-3xl font-bold group-hover:text-pink-500 transition-colors">
                                0</p>
                        </div>
                    </div>
                </section>

                <!-- Recent Orders -->
                <section
                    class="bg-white dark:bg-[#1a2632] rounded-xl border border-[#e7edf3] dark:border-gray-800 shadow-sm overflow-hidden">
                    <div
                        class="p-6 border-b border-[#e7edf3] dark:border-gray-800 flex flex-wrap items-center justify-between gap-4">
                        <h3 class="text-lg font-bold text-[#0d141b] dark:text-white">Recent Orders</h3>
                        <a class="text-primary text-sm font-bold hover:underline flex items-center gap-1" href="#">
                            View All Orders <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="bg-[#f8fafc] dark:bg-gray-800/50 text-[#4c739a] text-xs uppercase tracking-wider font-semibold">
                                    <th class="p-5">Order ID</th>
                                    <th class="p-5">Date</th>
                                    <th class="p-5">Status</th>
                                    <th class="p-5">Total</th>
                                    <th class="p-5 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#e7edf3] dark:divide-gray-800">
                                @forelse(Auth::user()->orders()->latest()->take(5)->get() as $order)
                                <tr class="hover:bg-[#f8fafc] dark:hover:bg-gray-800/30 transition-colors">
                                    <td class="p-5 font-medium text-[#0d141b] dark:text-white">#{{ $order->code }}</td>
                                    <td class="p-5 text-[#4c739a]">{{ $order->created_at->format('M d, Y') }}</td>
                                    <td class="p-5">
                                        @php
                                        $statusClasses = [
                                        'pending' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30
                                        dark:text-yellow-400',
                                        'processing' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30
                                        dark:text-blue-400',
                                        'shipped' => 'bg-purple-100 text-purple-700 dark:bg-purple-900/30
                                        dark:text-purple-400',
                                        'completed' => 'bg-green-100 text-green-700 dark:bg-green-900/30
                                        dark:text-green-400',
                                        'cancelled' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
                                        ];
                                        $statusColor = $statusClasses[$order->status] ?? 'bg-gray-100 text-gray-700
                                        dark:bg-gray-900/30 dark:text-gray-400';
                                        $statusDot = match($order->status) {
                                        'pending' => 'bg-yellow-500',
                                        'processing' => 'bg-blue-500',
                                        'shipped' => 'bg-purple-500',
                                        'completed' => 'bg-green-500',
                                        'cancelled' => 'bg-red-500',
                                        default => 'bg-gray-500',
                                        };
                                        @endphp
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold {{ $statusColor }}">
                                            <span class="size-1.5 rounded-full {{ $statusDot }}"></span>
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="p-5 font-bold text-[#0d141b] dark:text-white">Rp {{
                                        number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td class="p-5 text-right">
                                        {{-- Assuming there is a route for ordering viewing, otherwise just loop back or
                                        # --}}
                                        <a href="#"
                                            class="text-[#4c739a] hover:text-primary transition-colors p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg inline-block">
                                            <span class="material-symbols-outlined text-[20px]">visibility</span>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr class="hover:bg-[#f8fafc] dark:hover:bg-gray-800/30 transition-colors">
                                    <td colspan="5" class="p-5 text-center text-[#4c739a]">
                                        No recent orders found.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Default Address -->
                    <section
                        class="bg-white dark:bg-[#1a2632] rounded-xl border border-[#e7edf3] dark:border-gray-800 shadow-sm p-6 flex flex-col h-full">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-[#0d141b] dark:text-white flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary">home_pin</span>
                                Default Address
                            </h3>
                            <button class="text-primary text-sm font-bold hover:underline">Edit</button>
                        </div>
                        <div class="flex-1">
                            <p class="font-bold text-[#0d141b] dark:text-white mb-1">{{ Auth::user()->name }}</p>
                            <p class="text-[#4c739a] text-sm leading-relaxed">
                                No address set.<br />
                                Please add an address.
                            </p>
                            <p class="text-[#4c739a] text-sm mt-2">{{ Auth::user()->phone ?? 'No Phone' }}</p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-[#e7edf3] dark:border-gray-800">
                            <button
                                class="w-full py-2 border border-gray-200 dark:border-gray-700 rounded-lg text-sm font-bold text-[#0d141b] dark:text-white hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                Manage Addresses
                            </button>
                        </div>
                    </section>

                    <!-- Payment Method -->
                    <section
                        class="bg-white dark:bg-[#1a2632] rounded-xl border border-[#e7edf3] dark:border-gray-800 shadow-sm p-6 flex flex-col h-full">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-[#0d141b] dark:text-white flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary">credit_card</span>
                                Payment Method
                            </h3>
                            <button class="text-primary text-sm font-bold hover:underline">Add New</button>
                        </div>
                        <div class="flex-1 flex flex-col justify-center items-center text-[#4c739a]">
                            <span class="material-symbols-outlined text-4xl mb-2">credit_card_off</span>
                            <p class="text-sm">No payment method added.</p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-[#e7edf3] dark:border-gray-800">
                            <button
                                class="w-full py-2 border border-gray-200 dark:border-gray-700 rounded-lg text-sm font-bold text-[#0d141b] dark:text-white hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                Manage Payments
                            </button>
                        </div>
                    </section>
                </div>
            </main>
        </div>
    </div>
</x-app-layout>