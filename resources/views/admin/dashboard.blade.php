<x-admin-layout>
    <div
        class="flex-1 overflow-y-auto p-4 md:p-8 scroll-smooth bg-background-light dark:bg-background-dark transition-colors duration-200">
        <div class="max-w-[1200px] mx-auto flex flex-col gap-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-2xl md:text-3xl font-bold text-text-main dark:text-white tracking-tight">Dashboard
                        Overview</h2>
                    <p class="text-text-sub dark:text-slate-400 mt-1">Welcome back, here's what's happening with your
                        store today.</p>
                </div>
                <div class="flex gap-3">
                    <button
                        class="flex items-center justify-center h-10 px-4 bg-white dark:bg-card-dark border border-slate-200 dark:border-slate-600 rounded-lg text-sm font-semibold text-text-main dark:text-white hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors shadow-sm">
                        <span class="material-symbols-outlined text-[18px] mr-2">download</span>
                        Export Report
                    </button>
                    <button
                        class="flex items-center justify-center h-10 px-4 bg-primary rounded-lg text-sm font-semibold text-white hover:bg-sky-600 transition-colors shadow-sm shadow-sky-200 dark:shadow-none">
                        <span class="material-symbols-outlined text-[18px] mr-2">add</span>
                        Add Product
                    </button>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div
                    class="bg-card-light dark:bg-card-dark p-5 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm flex flex-col gap-4">
                    <div class="flex items-center justify-between">
                        <div
                            class="p-2 bg-green-100 dark:bg-green-900/30 rounded-lg text-green-600 dark:text-green-400">
                            <span class="material-symbols-outlined">payments</span>
                        </div>
                        <span
                            class="flex items-center text-xs font-semibold text-green-600 dark:text-green-400 bg-green-50 dark:bg-green-900/20 px-2 py-1 rounded-full">
                            +15.3%
                            <span class="material-symbols-outlined text-[14px] ml-0.5">trending_up</span>
                        </span>
                    </div>
                    <div>
                        <p class="text-text-sub dark:text-slate-400 text-sm font-medium">Total Revenue</p>
                        <p class="text-2xl font-bold text-text-main dark:text-white mt-1">Rp {{
                            number_format($totalRevenue, 0, ',', '.') }}</p>
                    </div>
                </div>
                <div
                    class="bg-card-light dark:bg-card-dark p-5 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm flex flex-col gap-4">
                    <div class="flex items-center justify-between">
                        <div class="p-2 bg-blue-100 dark:bg-blue-900/30 rounded-lg text-blue-600 dark:text-blue-400">
                            <span class="material-symbols-outlined">shopping_bag</span>
                        </div>
                        <span
                            class="flex items-center text-xs font-semibold text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/20 px-2 py-1 rounded-full">
                            +5.2%
                            <span class="material-symbols-outlined text-[14px] ml-0.5">trending_up</span>
                        </span>
                    </div>
                    <div>
                        <p class="text-text-sub dark:text-slate-400 text-sm font-medium">New Orders</p>
                        <p class="text-2xl font-bold text-text-main dark:text-white mt-1">{{ $newOrders }}</p>
                    </div>
                </div>
                <div
                    class="bg-card-light dark:bg-card-dark p-5 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm flex flex-col gap-4">
                    <div class="flex items-center justify-between">
                        <div
                            class="p-2 bg-purple-100 dark:bg-purple-900/30 rounded-lg text-purple-600 dark:text-purple-400">
                            <span class="material-symbols-outlined">group</span>
                        </div>
                        <span
                            class="flex items-center text-xs font-semibold text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-900/20 px-2 py-1 rounded-full">
                            +12%
                            <span class="material-symbols-outlined text-[14px] ml-0.5">trending_up</span>
                        </span>
                    </div>
                    <div>
                        <p class="text-text-sub dark:text-slate-400 text-sm font-medium">Active Customers</p>
                        <p class="text-2xl font-bold text-text-main dark:text-white mt-1">{{
                            number_format($activeCustomers, 0, ',', '.') }}</p>
                    </div>
                </div>
                <div
                    class="bg-card-light dark:bg-card-dark p-5 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm flex flex-col gap-4">
                    <div class="flex items-center justify-between">
                        <div
                            class="p-2 bg-orange-100 dark:bg-orange-900/30 rounded-lg text-orange-600 dark:text-orange-400">
                            <span class="material-symbols-outlined">inventory</span>
                        </div>
                        <span
                            class="flex items-center text-xs font-semibold text-orange-600 dark:text-orange-400 bg-orange-50 dark:bg-orange-900/20 px-2 py-1 rounded-full">
                            Alert
                            <span class="material-symbols-outlined text-[14px] ml-0.5">warning</span>
                        </span>
                    </div>
                    <div>
                        <p class="text-text-sub dark:text-slate-400 text-sm font-medium">Low Stock Items</p>
                        <p class="text-2xl font-bold text-text-main dark:text-white mt-1">{{ $lowStockItems }}</p>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                <!-- Recent Orders Table -->
                <div
                    class="xl:col-span-2 bg-card-light dark:bg-card-dark border border-slate-200 dark:border-slate-700 rounded-xl shadow-sm flex flex-col">
                    <div class="flex items-center justify-between p-5 border-b border-slate-200 dark:border-slate-700">
                        <h3 class="font-bold text-lg text-text-main dark:text-white">Recent Orders</h3>
                        <a class="text-primary text-sm font-medium hover:underline" href="#">View All</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="text-xs font-semibold text-text-sub dark:text-slate-400 border-b border-slate-100 dark:border-slate-700/50">
                                    <th class="px-5 py-3">Order ID</th>
                                    <th class="px-5 py-3">Product</th>
                                    <th class="px-5 py-3">Customer</th>
                                    <th class="px-5 py-3">Status</th>
                                    <th class="px-5 py-3 text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm">
                                @forelse($recentOrders as $order)
                                <tr
                                    class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors border-b border-slate-100 dark:border-slate-700/50 last:border-0">
                                    <td class="px-5 py-4 text-text-main dark:text-white font-medium">#{{ $order->code }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            @php $firstItem = $order->items->first(); @endphp
                                            @if($firstItem && $firstItem->product)
                                            <div class="w-10 h-10 rounded-lg bg-cover bg-center shrink-0 border border-slate-100 dark:border-slate-600"
                                                style='background-image: url("{{ $firstItem->product->image ? asset("storage/".$firstItem->product->image) : asset("images/placeholder.jpg") }}");'>
                                            </div>
                                            <div class="flex flex-col">
                                                <span class="text-text-main dark:text-white font-medium">{{
                                                    $firstItem->product->name }}</span>
                                                <span class="text-xs text-text-sub dark:text-slate-500">Var: {{
                                                    $firstItem->variant->name ?? 'Default' }}</span>
                                            </div>
                                            @else
                                            <div class="flex flex-col">
                                                <span class="text-text-main dark:text-white font-medium text-xs">No
                                                    items or product deleted</span>
                                            </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-text-sub dark:text-slate-400">{{ $order->customer_name ??
                                        $order->user->name ?? 'Guest' }}</td>
                                    <td class="px-5 py-4">
                                        @php
                                        $statusClasses = [
                                        'delivered' => 'bg-green-100 text-green-800 dark:bg-green-900/40
                                        dark:text-green-300',
                                        'processing' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40
                                        dark:text-yellow-300',
                                        'shipped' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300',
                                        'cancelled' => 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300',
                                        ];
                                        $currClass = $statusClasses[$order->status] ?? 'bg-gray-100 text-gray-800';
                                        @endphp
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $currClass }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-right font-medium text-text-main dark:text-white">Rp {{
                                        number_format($order->total_price, 0, ',', '.') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-4 text-center text-text-sub dark:text-slate-400">No
                                        recent orders found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right Column (Top Products, Notifications) -->
                <div class="flex flex-col gap-6">
                    <!-- Top Products -->
                    <div
                        class="bg-card-light dark:bg-card-dark border border-slate-200 dark:border-slate-700 rounded-xl shadow-sm p-5">
                        <h3 class="font-bold text-lg text-text-main dark:text-white mb-4">Top Products</h3>
                        <div class="flex flex-col gap-4">
                            @forelse($topProducts as $product)
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="size-12 rounded-lg bg-cover bg-center shrink-0 border border-slate-100 dark:border-slate-600"
                                        style='background-image: url("{{ $product->image ? asset("storage/".$product->image) : asset("images/placeholder.jpg") }}");'>
                                    </div>
                                    <div class="flex flex-col">
                                        <p class="text-sm font-semibold text-text-main dark:text-white line-clamp-1">
                                            {{ $product->name }}</p>
                                        <p class="text-xs text-text-sub dark:text-slate-500">{{ $product->total_sold }}
                                            sold</p>
                                    </div>
                                </div>
                                <p class="text-sm font-bold text-text-main dark:text-white">Rp {{
                                    number_format($product->price, 0, ',', '.') }}</p>
                            </div>
                            @empty
                            <p class="text-sm text-text-sub dark:text-slate-500">No sales data yet.</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Notifications -->
                    <div
                        class="bg-card-light dark:bg-card-dark border border-slate-200 dark:border-slate-700 rounded-xl shadow-sm p-5">
                        <h3 class="font-bold text-lg text-text-main dark:text-white mb-4">Notifications</h3>
                        <div class="flex flex-col gap-4">
                            <div class="flex gap-3 items-start">
                                <div
                                    class="size-8 rounded-full bg-red-100 dark:bg-red-900/30 text-red-600 flex items-center justify-center shrink-0 mt-0.5">
                                    <span class="material-symbols-outlined text-[18px]">priority_high</span>
                                </div>
                                <div class="flex flex-col">
                                    <p class="text-sm text-text-main dark:text-white font-medium">Low Stock Warning</p>
                                    <p class="text-xs text-text-sub dark:text-slate-400">Variant "Pink Peonies" is
                                        running low (Qty: 2).</p>
                                    <span class="text-[10px] text-text-sub dark:text-slate-500 mt-1">2 mins ago</span>
                                </div>
                            </div>
                            <div class="flex gap-3 items-start">
                                <div
                                    class="size-8 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-600 flex items-center justify-center shrink-0 mt-0.5">
                                    <span class="material-symbols-outlined text-[18px]">person_add</span>
                                </div>
                                <div class="flex flex-col">
                                    <p class="text-sm text-text-main dark:text-white font-medium">New Customer</p>
                                    <p class="text-xs text-text-sub dark:text-slate-400">Alice Freeman just created an
                                        account.</p>
                                    <span class="text-[10px] text-text-sub dark:text-slate-500 mt-1">1 hour ago</span>
                                </div>
                            </div>
                            <div class="flex gap-3 items-start">
                                <div
                                    class="size-8 rounded-full bg-green-100 dark:bg-green-900/30 text-green-600 flex items-center justify-center shrink-0 mt-0.5">
                                    <span class="material-symbols-outlined text-[18px]">check_circle</span>
                                </div>
                                <div class="flex flex-col">
                                    <p class="text-sm text-text-main dark:text-white font-medium">Order Completed</p>
                                    <p class="text-xs text-text-sub dark:text-slate-400">Order #ORD-7301 has been
                                        delivered.</p>
                                    <span class="text-[10px] text-text-sub dark:text-slate-500 mt-1">3 hours ago</span>
                                </div>
                            </div>
                        </div>
                        <button
                            class="w-full mt-4 py-2 text-sm text-primary font-medium border border-primary/20 rounded-lg hover:bg-primary/5 transition-colors">
                            View All Notifications
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>