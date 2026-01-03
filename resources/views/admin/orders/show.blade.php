<x-admin-layout>
    <div
        class="flex-1 overflow-y-auto p-4 md:p-8 scroll-smooth bg-background-light dark:bg-background-dark transition-colors duration-200">
        <div class="max-w-7xl mx-auto flex flex-col gap-8">
            <!-- Breadcrumbs -->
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
                            <a class="ms-1 text-sm font-medium text-text-secondary-light dark:text-text-secondary-dark hover:text-primary dark:hover:text-primary md:ms-2"
                                href="{{ route('admin.orders.index') }}">
                                Orders
                            </a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <span
                                class="material-symbols-outlined text-text-secondary-light dark:text-text-secondary-dark text-base mx-1">chevron_right</span>
                            <span
                                class="ms-1 text-sm font-medium text-text-primary-light dark:text-text-primary-dark md:ms-2">#{{
                                $order->code }}</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <!-- Header -->
            <header class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex flex-col gap-1">
                    <h1
                        class="text-3xl md:text-4xl font-black tracking-tight text-text-primary-light dark:text-text-primary-dark font-display">
                        Order #{{ $order->code }}</h1>
                    <p class="text-text-secondary-light dark:text-text-secondary-dark">
                        Placed on {{ $order->created_at->format('M d, Y') }} at
                        {{ $order->created_at->format('h:i A') }}
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.orders.index') }}"
                        class="flex items-center justify-center h-10 px-4 rounded-lg border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark text-text-primary-light dark:text-text-primary-dark text-sm font-medium hover:bg-background-light dark:hover:bg-background-dark transition-colors shadow-sm">
                        <span class="material-symbols-outlined text-[20px] mr-2">arrow_back</span>
                        Back
                    </a>
                </div>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Column: Items & History -->
                <div class="lg:col-span-2 flex flex-col gap-6">
                    <!-- Order Items -->
                    <div
                        class="bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark rounded-xl shadow-sm overflow-hidden">
                        <div
                            class="p-5 border-b border-border-light dark:border-border-dark flex items-center justify-between">
                            <h2 class="text-lg font-bold text-text-primary-light dark:text-text-primary-dark">Order
                                Items</h2>
                            <span class="text-sm text-text-secondary-light dark:text-text-secondary-dark">{{
                                $order->items->count() }} Items</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr
                                        class="bg-background-light/50 dark:bg-background-dark/50 border-b border-border-light dark:border-border-dark text-sm">
                                        <th
                                            class="p-4 font-semibold text-text-secondary-light dark:text-text-secondary-dark">
                                            Product</th>
                                        <th
                                            class="p-4 font-semibold text-text-secondary-light dark:text-text-secondary-dark">
                                            Price</th>
                                        <th
                                            class="p-4 font-semibold text-text-secondary-light dark:text-text-secondary-dark">
                                            Quantity</th>
                                        <th
                                            class="p-4 font-semibold text-text-secondary-light dark:text-text-secondary-dark text-right">
                                            Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border-light dark:divide-border-dark">
                                    @foreach ($order->items as $item)
                                    <tr
                                        class="hover:bg-background-light dark:hover:bg-background-dark/50 transition-colors">
                                        <td class="p-4">
                                            <div class="flex items-center gap-4">
                                                <div class="w-12 h-12 rounded-lg bg-cover bg-center shrink-0 border border-border-light dark:border-border-dark"
                                                    style='background-image: url("{{ $item->product && $item->product->image ? asset('
                                                    storage/'.$item->product->image) : asset('images/placeholder.jpg')
                                                    }}");'>
                                                </div>
                                                <div class="flex flex-col">
                                                    <span
                                                        class="font-medium text-text-primary-light dark:text-text-primary-dark text-sm">{{
                                                        $item->product->name ?? $item->name }}</span>
                                                    <span
                                                        class="text-xs text-text-secondary-light dark:text-text-secondary-dark">
                                                        {{ $item->variant->name ?? $item->variant_name ?? 'Default' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-4 text-sm text-text-primary-light dark:text-text-primary-dark">
                                            Rp {{ number_format($item->price, 0, ',', '.') }}
                                        </td>
                                        <td class="p-4 text-sm text-text-primary-light dark:text-text-primary-dark">
                                            {{ $item->qty }}
                                        </td>
                                        <td
                                            class="p-4 text-sm font-medium text-text-primary-light dark:text-text-primary-dark text-right">
                                            Rp {{ number_format($item->price * $item->qty, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div
                            class="p-5 bg-background-light/30 dark:bg-background-dark/30 border-t border-border-light dark:border-border-dark">
                            <div class="flex flex-col gap-2 ml-auto w-full md:w-1/2">
                                <div class="flex justify-between text-sm">
                                    <span
                                        class="text-text-secondary-light dark:text-text-secondary-dark">Subtotal</span>
                                    <span class="font-medium text-text-primary-light dark:text-text-primary-dark">Rp {{
                                        number_format($order->total_price - $order->shipping_price, 0, ',', '.')
                                        }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span
                                        class="text-text-secondary-light dark:text-text-secondary-dark">Shipping</span>
                                    <span class="font-medium text-text-primary-light dark:text-text-primary-dark">Rp {{
                                        number_format($order->shipping_price, 0, ',', '.') }}</span>
                                </div>
                                <div
                                    class="flex justify-between text-base font-bold pt-2 border-t border-border-light dark:border-border-dark mt-2">
                                    <span class="text-text-primary-light dark:text-text-primary-dark">Total</span>
                                    <span class="text-primary">Rp {{ number_format($order->total_price, 0, ',', '.')
                                        }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Column: Info -->
                <div class="flex flex-col gap-6">
                    <!-- Status Card -->
                    <div
                        class="bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark rounded-xl shadow-sm p-5">
                        <h3 class="font-bold text-lg text-text-primary-light dark:text-text-primary-dark mb-4">Order
                            Status</h3>
                        <div class="flex flex-col gap-4">
                            <div>
                                <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <label
                                        class="block text-xs font-medium text-text-secondary-light dark:text-text-secondary-dark mb-1">Payment
                                        Status</label>
                                    <div class="flex gap-2">
                                        <select name="payment_status"
                                            class="w-full rounded-lg border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark text-sm focus:ring-primary focus:border-primary">
                                            <option value="unpaid" {{ $order->payment_status === 'unpaid' ? 'selected' :
                                                '' }}>Unpaid</option>
                                            <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : ''
                                                }}>Paid</option>
                                            <option value="expired" {{ $order->payment_status === 'expired' ? 'selected'
                                                : '' }}>Expired</option>
                                        </select>
                                        <button type="submit"
                                            class="px-3 py-2 bg-primary text-white rounded-lg text-sm hover:bg-primary/90 transition-colors">Update</button>
                                    </div>
                                </form>
                            </div>
                            <div>
                                <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <label
                                        class="block text-xs font-medium text-text-secondary-light dark:text-text-secondary-dark mb-1">Fulfillment
                                        Status</label>
                                    <div class="flex gap-2">
                                        <select name="status"
                                            class="w-full rounded-lg border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark text-sm focus:ring-primary focus:border-primary">
                                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : ''
                                                }}>Pending</option>
                                            <option value="processing" {{ $order->status === 'processing' ? 'selected' :
                                                '' }}>Processing</option>
                                            <option value="shipping" {{ $order->status === 'shipping' ? 'selected' : ''
                                                }}>Shipping</option>
                                            <option value="completed" {{ $order->status === 'completed' ? 'selected' :
                                                '' }}>Completed</option>
                                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' :
                                                '' }}>Cancelled</option>
                                        </select>
                                        <button type="submit"
                                            class="px-3 py-2 bg-primary text-white rounded-lg text-sm hover:bg-primary/90 transition-colors">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Customer Info -->
                    <div
                        class="bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark rounded-xl shadow-sm p-5">
                        <h3 class="font-bold text-lg text-text-primary-light dark:text-text-primary-dark mb-4">Customer
                            Details</h3>
                        <div class="flex items-center gap-3 mb-4">
                            <div
                                class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-500 dark:text-slate-400">
                                <span class="material-symbols-outlined">person</span>
                            </div>
                            <div>
                                <p class="font-medium text-text-primary-light dark:text-text-primary-dark">{{
                                    $order->customer_name ?? $order->user->name ?? 'Guest' }}</p>
                                <p class="text-xs text-text-secondary-light dark:text-text-secondary-dark">{{
                                    $order->customer_email ?? $order->user->email ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-500 dark:text-slate-400">
                                <span class="material-symbols-outlined">phone</span>
                            </div>
                            <div>
                                <p class="font-medium text-text-primary-light dark:text-text-primary-dark">Phone</p>
                                <p class="text-xs text-text-secondary-light dark:text-text-secondary-dark">{{
                                    $order->customer_phone ?? $order->user->phone ?? '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Info -->
                    <div
                        class="bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark rounded-xl shadow-sm p-5">
                        <h3 class="font-bold text-lg text-text-primary-light dark:text-text-primary-dark mb-4">Shipping
                            Info</h3>
                        <div class="flex items-start gap-3">
                            <div
                                class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-500 dark:text-slate-400 shrink-0">
                                <span class="material-symbols-outlined">location_on</span>
                            </div>
                            <div>
                                <p class="font-medium text-text-primary-light dark:text-text-primary-dark mb-1">Shipping
                                    Address</p>
                                <p
                                    class="text-sm text-text-secondary-light dark:text-text-secondary-dark leading-relaxed">
                                    {{ $order->shipping_address ?? 'No address provided' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>