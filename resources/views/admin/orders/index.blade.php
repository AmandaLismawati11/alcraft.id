<x-admin-layout>
    <div
        class="flex-1 overflow-y-auto p-4 md:p-8 scroll-smooth bg-background-light dark:bg-background-dark transition-colors duration-200">
        <div class="max-w-[1200px] mx-auto flex flex-col gap-8">
            <nav aria-label="Breadcrumb" class="flex">
                <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
                    <li class="inline-flex items-center">
                        <a class="inline-flex items-center text-sm font-medium text-text-secondary-light dark:text-text-secondary-dark hover:text-primary dark:hover:text-primary"
                            href="{{ route('admin.dashboard') }}">
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <span
                                class="material-symbols-outlined text-text-secondary-light dark:text-text-secondary-dark text-base mx-1">chevron_right</span>
                            <span
                                class="ms-1 text-sm font-medium text-text-primary-light dark:text-text-primary-dark md:ms-2">Order
                                Management</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <header class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex flex-col gap-1">
                    <h1
                        class="text-3xl md:text-4xl font-black tracking-tight text-text-primary-light dark:text-text-primary-dark font-display">
                        Orders</h1>
                    <p class="text-text-secondary-light dark:text-text-secondary-dark">Manage and track customer orders,
                        statuses, and
                        fulfillment.</p>
                </div>
                <div class="flex items-center gap-3">
                    <button
                        class="flex items-center justify-center h-10 px-4 rounded-lg border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark text-text-primary-light dark:text-text-primary-dark text-sm font-medium hover:bg-background-light dark:hover:bg-background-dark transition-colors shadow-sm">
                        <span class="material-symbols-outlined text-[20px] mr-2">download</span>
                        Export
                    </button>
                    <!-- Optional: Add manual order creation if implemented later -->
                    <!--
                    <button
                        class="flex items-center justify-center h-10 px-4 rounded-lg bg-primary text-white text-sm font-bold shadow-md hover:bg-primary/90 transition-colors">
                        <span class="material-symbols-outlined text-[20px] mr-2">add</span>
                        Create Order
                    </button>
                    -->
                </div>
            </header>

            <!-- Stats -->
            <section class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div
                    class="bg-surface-light dark:bg-surface-dark p-4 rounded-xl border border-border-light dark:border-border-dark shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="p-2 rounded-lg bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400">
                            <span class="material-symbols-outlined">shopping_bag</span>
                        </div>
                        <div>
                            <p class="text-sm text-text-secondary-light dark:text-text-secondary-dark">Total Orders</p>
                            <p class="text-xl font-bold text-text-primary-light dark:text-text-primary-dark">{{
                                isset($stats) ? number_format($stats['total']) : 0 }}</p>
                        </div>
                    </div>
                </div>
                <div
                    class="bg-surface-light dark:bg-surface-dark p-4 rounded-xl border border-border-light dark:border-border-dark shadow-sm">
                    <div class="flex items-center gap-3">
                        <div
                            class="p-2 rounded-lg bg-yellow-100 text-yellow-600 dark:bg-yellow-900/30 dark:text-yellow-400">
                            <span class="material-symbols-outlined">pending</span>
                        </div>
                        <div>
                            <p class="text-sm text-text-secondary-light dark:text-text-secondary-dark">Pending</p>
                            <p class="text-xl font-bold text-text-primary-light dark:text-text-primary-dark">{{
                                isset($stats) ? number_format($stats['pending']) : 0 }}</p>
                        </div>
                    </div>
                </div>
                <div
                    class="bg-surface-light dark:bg-surface-dark p-4 rounded-xl border border-border-light dark:border-border-dark shadow-sm">
                    <div class="flex items-center gap-3">
                        <div
                            class="p-2 rounded-lg bg-purple-100 text-purple-600 dark:bg-purple-900/30 dark:text-purple-400">
                            <span class="material-symbols-outlined">local_shipping</span>
                        </div>
                        <div>
                            <p class="text-sm text-text-secondary-light dark:text-text-secondary-dark">Processing</p>
                            <p class="text-xl font-bold text-text-primary-light dark:text-text-primary-dark">{{
                                isset($stats) ? number_format($stats['processing']) : 0 }}</p>
                        </div>
                    </div>
                </div>
                <div
                    class="bg-surface-light dark:bg-surface-dark p-4 rounded-xl border border-border-light dark:border-border-dark shadow-sm">
                    <div class="flex items-center gap-3">
                        <div
                            class="p-2 rounded-lg bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400">
                            <span class="material-symbols-outlined">check_circle</span>
                        </div>
                        <div>
                            <p class="text-sm text-text-secondary-light dark:text-text-secondary-dark">Completed Today
                            </p>
                            <p class="text-xl font-bold text-text-primary-light dark:text-text-primary-dark">{{
                                isset($stats) ? number_format($stats['completed']) : 0 }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Filters & Search (Functionality can be added later) -->
            <div
                class="flex flex-col lg:flex-row gap-4 justify-between bg-surface-light dark:bg-surface-dark p-4 rounded-xl border border-border-light dark:border-border-dark shadow-sm">
                <div class="relative flex-1 min-w-[280px]">
                    <span
                        class="absolute inset-y-0 left-0 flex items-center pl-3 text-text-secondary-light dark:text-text-secondary-dark pointer-events-none">
                        <span class="material-symbols-outlined text-[20px]">search</span>
                    </span>
                    <input
                        class="block w-full h-10 pl-10 pr-3 rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark text-text-primary-light dark:text-text-primary-dark placeholder-text-secondary-light dark:placeholder-text-secondary-dark focus:ring-2 focus:ring-primary/50 focus:border-primary sm:text-sm"
                        placeholder="Search order ID, customer, or email..." type="text" />
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <!-- Placeholder filters -->
                    <div class="relative">
                        <select
                            class="h-10 pl-3 pr-8 rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark text-text-primary-light dark:text-text-primary-dark text-sm focus:ring-primary focus:border-primary appearance-none cursor-pointer">
                            <option>All Statuses</option>
                            <option>Pending</option>
                            <option>Processing</option>
                            <option>Shipped</option>
                            <option>Completed</option>
                            <option>Cancelled</option>
                        </select>
                        <div
                            class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-text-secondary-light dark:text-text-secondary-dark">
                            <span class="material-symbols-outlined text-[18px]">expand_more</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div
                class="bg-surface-light dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm overflow-hidden flex flex-col flex-1 min-h-[500px]">
                <div class="overflow-x-auto custom-scrollbar">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="bg-background-light/50 dark:bg-background-dark/50 border-b border-border-light dark:border-border-dark">
                                <th class="p-4 w-12">
                                    <input
                                        class="w-4 h-4 rounded border-border-light dark:border-border-dark text-primary focus:ring-primary bg-surface-light dark:bg-surface-dark"
                                        type="checkbox" />
                                </th>
                                <th
                                    class="p-4 text-xs font-semibold text-text-secondary-light dark:text-text-secondary-dark uppercase tracking-wider">
                                    Order ID</th>
                                <th
                                    class="p-4 text-xs font-semibold text-text-secondary-light dark:text-text-secondary-dark uppercase tracking-wider">
                                    Date</th>
                                <th
                                    class="p-4 text-xs font-semibold text-text-secondary-light dark:text-text-secondary-dark uppercase tracking-wider">
                                    Customer</th>
                                <th
                                    class="p-4 text-xs font-semibold text-text-secondary-light dark:text-text-secondary-dark uppercase tracking-wider">
                                    Items Summary</th>
                                <th
                                    class="p-4 text-xs font-semibold text-text-secondary-light dark:text-text-secondary-dark uppercase tracking-wider">
                                    Total</th>
                                <th
                                    class="p-4 text-xs font-semibold text-text-secondary-light dark:text-text-secondary-dark uppercase tracking-wider">
                                    Payment</th>
                                <th
                                    class="p-4 text-xs font-semibold text-text-secondary-light dark:text-text-secondary-dark uppercase tracking-wider">
                                    Status</th>
                                <th
                                    class="p-4 text-xs font-semibold text-text-secondary-light dark:text-text-secondary-dark uppercase tracking-wider text-right">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-light dark:divide-border-dark">

                            @forelse ($orders as $order)
                            <tr
                                class="group hover:bg-background-light dark:hover:bg-background-dark/50 transition-colors">
                                <td class="p-4">
                                    <input
                                        class="w-4 h-4 rounded border-border-light dark:border-border-dark text-primary focus:ring-primary bg-surface-light dark:bg-surface-dark"
                                        type="checkbox" />
                                </td>
                                <td class="p-4">
                                    <a class="text-primary font-medium hover:underline"
                                        href="{{ route('admin.orders.show', $order->id) }}">#{{ $order->code }}</a>
                                </td>
                                <td class="p-4 text-sm text-text-primary-light dark:text-text-primary-dark">
                                    {{ $order->created_at->format('M d, Y') }} <br /><span
                                        class="text-xs text-text-secondary-light dark:text-text-secondary-dark">{{
                                        $order->created_at->format('h:i A') }}</span>
                                </td>
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        @php
                                        $name = $order->customer_name ?? $order->user->name ?? 'Guest';
                                        $initials = collect(explode(' ', $name))
                                        ->map(function ($segment) {
                                        return substr($segment, 0, 1);
                                        })
                                        ->take(2)
                                        ->join('');
                                        $colors = ['bg-blue-100 text-blue-600 dark:bg-blue-900 dark:text-blue-300',
                                        'bg-purple-100 text-purple-600 dark:bg-purple-900 dark:text-purple-300',
                                        'bg-orange-100 text-orange-600 dark:bg-orange-900 dark:text-orange-300',
                                        'bg-teal-100 text-teal-600 dark:bg-teal-900 dark:text-teal-300', 'bg-pink-100
                                        text-pink-600 dark:bg-pink-900 dark:text-pink-300'];
                                        $randomColor = $colors[rand(0, 4)];
                                        @endphp
                                        <div
                                            class="w-8 h-8 rounded-full {{ $randomColor }} flex items-center justify-center text-xs font-bold">
                                            {{ strtoupper($initials) }}
                                        </div>
                                        <div>
                                            <p
                                                class="text-sm font-medium text-text-primary-light dark:text-text-primary-dark">
                                                {{ $name }}</p>
                                            <p class="text-xs text-text-secondary-light dark:text-text-secondary-dark">
                                                {{ $order->customer_email ?? $order->user->email ?? '-' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4 text-sm text-text-primary-light dark:text-text-primary-dark">
                                    @if ($order->items->count() > 0)
                                    <div class="flex flex-col gap-1">
                                        <span class="font-medium">{{ $order->items->first()->product->name ?? 'Deleted
                                            Product' }}</span>
                                        @if ($order->items->count() > 1)
                                        <span class="text-xs text-text-secondary-light dark:text-text-secondary-dark">+
                                            {{ $order->items->count() - 1 }} accessories</span>
                                        @elseif($order->items->first()->variant)
                                        <span class="text-xs text-text-secondary-light dark:text-text-secondary-dark">
                                            {{ $order->items->first()->variant->name ?? '' }}
                                        </span>
                                        @endif
                                    </div>
                                    @else
                                    <span class="text-text-secondary-light">No items</span>
                                    @endif
                                </td>
                                <td class="p-4 text-sm font-medium text-text-primary-light dark:text-text-primary-dark">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </td>
                                <td class="p-4">
                                    @php
                                    $paymentStatusClass = match($order->payment_status) {
                                    'paid' => 'bg-green-50 text-green-700 dark:bg-green-900/20 dark:text-green-400
                                    border-green-200 dark:border-green-800',
                                    'unpaid' => 'bg-red-50 text-red-700 dark:bg-red-900/20 dark:text-red-400
                                    border-red-200 dark:border-red-800',
                                    'expired' => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-400
                                    border-gray-200 dark:border-gray-700',
                                    default => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-400
                                    border-gray-200 dark:border-gray-700',
                                    };
                                    $paymentDotClass = match($order->payment_status) {
                                    'paid' => 'bg-green-500',
                                    'unpaid' => 'bg-red-500',
                                    default => 'bg-gray-500'
                                    };
                                    @endphp
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium border {{ $paymentStatusClass }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $paymentDotClass }}"></span>
                                        {{ ucfirst($order->payment_status) }}
                                    </span>
                                </td>
                                <td class="p-4">
                                    @php
                                    $statusClass = match($order->status) {
                                    'completed' => 'bg-green-50 text-green-700 dark:bg-green-900/20 dark:text-green-400
                                    border-green-200 dark:border-green-800',
                                    'processing' => 'bg-purple-50 text-purple-700 dark:bg-purple-900/20
                                    dark:text-purple-400 border-purple-200 dark:border-purple-800',
                                    'pending' => 'bg-yellow-50 text-yellow-700 dark:bg-yellow-900/20
                                    dark:text-yellow-400 border-yellow-200 dark:border-yellow-800',
                                    'shipping' => 'bg-blue-50 text-blue-700 dark:bg-blue-900/20 dark:text-blue-400
                                    border-blue-200 dark:border-blue-800',
                                    'cancelled' => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-400
                                    border-gray-200 dark:border-gray-700',
                                    default => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-400
                                    border-gray-200 dark:border-gray-700',
                                    };
                                    @endphp
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium border {{ $statusClass }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="p-4 text-right">
                                    <div
                                        class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="{{ route('admin.orders.show', $order->id) }}"
                                            class="p-1.5 rounded hover:bg-background-light dark:hover:bg-surface-dark text-text-secondary-light dark:text-text-secondary-dark hover:text-primary transition-colors"
                                            title="View Details">
                                            <span class="material-symbols-outlined text-[20px]">visibility</span>
                                        </a>
                                        @php
                                        $waName = $order->customer_name ?? $order->user->name ?? 'Customer';
                                        $waTotal = number_format($order->total_price, 0, ',', '.');

                                        $itemsList = $order->items->map(function($item) {
                                        $variant = $item->variant ? " ({$item->variant->name})" : '';
                                        return "- {$item->product->name}{$variant} x {$item->qty}";
                                        })->join("\n");

                                        $waMessage = "Halo {$waName}, kami dari Alcraft.id ingin mengkonfirmasi pesanan
                                        Anda dengan nomor #{$order->code} senilai Rp {$waTotal}.\n\nDetail
                                        Pesanan:\n{$itemsList}\n\nApakah detail pesanan sudah sesuai dan bisa kami
                                        proses?";
                                        $waUrl = "https://wa.me/" . ($order->customer_phone ?? $order->user->phone ??
                                        '') . "?text=" . urlencode($waMessage);
                                        @endphp
                                        <a href="{{ $waUrl }}" target="_blank"
                                            class="p-1.5 rounded hover:bg-background-light dark:hover:bg-surface-dark text-text-secondary-light dark:text-text-secondary-dark hover:text-green-600 transition-colors"
                                            title="Chat on WhatsApp">
                                            <!-- SVG WhatsApp Icon -->
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                viewBox="0 0 24 24" fill="currentColor">
                                                <path
                                                    d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9"
                                    class="p-8 text-center text-text-secondary-light dark:text-text-secondary-dark">
                                    No orders found.
                                </td>
                            </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div
                    class="flex flex-col sm:flex-row items-center justify-between gap-4 p-4 border-t border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark">
                    @if($orders->hasPages())
                    <div class="text-sm text-text-secondary-light dark:text-text-secondary-dark">
                        Showing <span class="font-medium text-text-primary-light dark:text-text-primary-dark">{{
                            $orders->firstItem() }}</span> to <span
                            class="font-medium text-text-primary-light dark:text-text-primary-dark">{{
                            $orders->lastItem() }}</span> of <span
                            class="font-medium text-text-primary-light dark:text-text-primary-dark">{{ $orders->total()
                            }}</span> results
                    </div>
                    <div class="flex items-center gap-2">
                        {{ $orders->onEachSide(1)->links('pagination::tailwind') }}
                        <!-- Assuming Tailwind pagination is available or default works well enough. If not, might need a custom view or just default links() -->
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>