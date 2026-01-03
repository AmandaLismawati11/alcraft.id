<x-admin-layout>
    <div class="flex flex-col gap-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-black tracking-tight text-slate-900 dark:text-white">Product Management List
                </h1>
                <p class="text-slate-500 dark:text-slate-400 mt-1">Manage your store's catalogue, prices, and stock
                    levels.</p>
            </div>
            <a href="{{ route('admin.products.create') }}"
                class="flex items-center justify-center gap-2 bg-primary hover:bg-sky-500 text-white font-bold py-2.5 px-5 rounded-lg shadow-sm hover:shadow-md transition-all active:scale-95 border border-transparent dark:border-white/10">
                <span class="material-symbols-outlined text-[20px]">add</span>
                <span>Add New Product</span>
            </a>
        </div>

        @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
        @endif

        <div
            class="bg-surface-light dark:bg-surface-dark p-4 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 flex flex-col lg:flex-row gap-4 justify-between transition-colors duration-300">
            <div class="flex-1 max-w-lg">
                <div class="relative group">
                    <form action="{{ route('admin.products.index') }}" method="GET">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span
                                class="material-symbols-outlined text-slate-400 group-focus-within:text-primary transition-colors">search</span>
                        </div>
                        <input name="search" value="{{ request('search') }}"
                            class="block w-full pl-10 pr-3 py-2.5 border-none rounded-lg bg-background-light dark:bg-background-dark text-slate-900 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-primary/50 transition-shadow text-sm"
                            placeholder="Search by product name..." type="text" />
                    </form>
                </div>
            </div>
        </div>

        <div
            class="bg-surface-light dark:bg-surface-dark rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden flex flex-col transition-colors duration-300">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead
                        class="bg-slate-50 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-xs uppercase font-semibold">
                        <tr>
                            <th class="px-6 py-4 w-12">
                                <input
                                    class="rounded border-slate-300 text-primary focus:ring-primary dark:bg-slate-700 dark:border-slate-600 dark:checked:bg-primary dark:checked:border-primary"
                                    type="checkbox" />
                            </th>
                            <th class="px-6 py-4">Product Name</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4 cursor-pointer hover:text-primary group flex items-center gap-1">
                                Price <span
                                    class="material-symbols-outlined text-[16px] opacity-0 group-hover:opacity-100">unfold_more</span>
                            </th>
                            <th class="px-6 py-4 cursor-pointer hover:text-primary group">
                                Stock (Variants)
                            </th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                        @forelse ($products as $product)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition-colors group">
                            <td class="px-6 py-4">
                                <input
                                    class="rounded border-slate-300 text-primary focus:ring-primary dark:bg-slate-700 dark:border-slate-600 dark:checked:bg-primary dark:checked:border-primary"
                                    type="checkbox" />
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-lg bg-slate-200 flex-shrink-0 bg-cover bg-center border border-slate-100 dark:border-slate-600"
                                        data-alt="{{ $product->name }}"
                                        style="background-image: url('{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/100?text=No+Image' }}');">
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-900 dark:text-white">{{ $product->name }}</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">Slug: {{ $product->slug
                                            }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-500/20 dark:text-blue-200 border border-transparent dark:border-blue-500/10">
                                    {{ $product->category->name }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-700 dark:text-slate-100 tabular-nums">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-xs font-medium text-slate-600 dark:text-slate-300 tabular-nums">
                                    {{ $product->variants_sum_stock ?? 0 }} in stock
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium border {{ $product->is_active ? 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-300 border-green-200 dark:border-green-500/10' : 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-600' }}">
                                    {{ $product->is_active ? 'Active' : 'Draft' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.products.show', $product) }}"
                                        class="p-2 text-slate-400 dark:text-slate-300 hover:text-blue-500 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition-colors"
                                        title="View Details">
                                        <span class="material-symbols-outlined text-[20px]">visibility</span>
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product) }}"
                                        class="p-2 text-slate-400 dark:text-slate-300 hover:text-primary dark:hover:text-primary hover:bg-primary/10 rounded-lg transition-colors"
                                        title="Edit Product">
                                        <span class="material-symbols-outlined text-[20px]">edit</span>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('Are you sure you want to delete this product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="p-2 text-slate-400 dark:text-slate-300 hover:text-red-500 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors"
                                            title="Delete Product">
                                            <span class="material-symbols-outlined text-[20px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-slate-500 dark:text-slate-400">No products
                                found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-700">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</x-admin-layout>