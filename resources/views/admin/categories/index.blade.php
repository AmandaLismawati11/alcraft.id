<x-admin-layout>
    <div class="flex flex-col gap-6">
        <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
            <div class="flex flex-col gap-2 max-w-2xl">
                <h1 class="text-text-main dark:text-white text-3xl font-black tracking-tight">Category Management</h1>
                <p class="text-text-sub dark:text-slate-400 text-base">
                    Organize your products into catalogs. Manage categories like Bouquets, Accessories, and Wedding
                    Dowries to help customers browse efficiently.
                </p>
            </div>
            <a href="{{ route('admin.categories.create') }}"
                class="shrink-0 flex items-center justify-center gap-2 h-10 px-6 bg-primary hover:bg-sky-600 text-white text-sm font-bold rounded-lg transition-all shadow-sm hover:shadow-md">
                <span class="material-symbols-outlined text-xl">add</span>
                <span>Add New Category</span>
            </a>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div
                class="bg-card-light dark:bg-card-dark p-5 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm">
                <div class="flex items-center gap-3 mb-2">
                    <div class="p-2 bg-blue-50 dark:bg-blue-900/20 rounded-lg text-blue-600 dark:text-blue-400">
                        <span class="material-symbols-outlined">folder</span>
                    </div>
                    <p class="text-text-sub dark:text-slate-400 font-medium text-sm">Total Categories</p>
                </div>
                <p class="text-text-main dark:text-white text-2xl font-bold">{{ $totalCategories }}</p>
            </div>
            <div
                class="bg-card-light dark:bg-card-dark p-5 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm">
                <div class="flex items-center gap-3 mb-2">
                    <div class="p-2 bg-green-50 dark:bg-green-900/20 rounded-lg text-green-600 dark:text-green-400">
                        <span class="material-symbols-outlined">check_circle</span>
                    </div>
                    <p class="text-text-sub dark:text-slate-400 font-medium text-sm">Active Categories</p>
                </div>
                <p class="text-text-main dark:text-white text-2xl font-bold">{{ $activeCategories }}</p>
            </div>
            <div
                class="bg-card-light dark:bg-card-dark p-5 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm">
                <div class="flex items-center gap-3 mb-2">
                    <div class="p-2 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg text-yellow-600 dark:text-yellow-400">
                        <span class="material-symbols-outlined">edit_note</span>
                    </div>
                    <p class="text-text-sub dark:text-slate-400 font-medium text-sm">Draft Categories</p>
                </div>
                <p class="text-text-main dark:text-white text-2xl font-bold">{{ $inactiveCategories }}</p>
            </div>
        </div>

        @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
        @endif

        <div
            class="bg-card-light dark:bg-card-dark rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm flex flex-col">
            <div
                class="p-4 border-b border-slate-200 dark:border-slate-700 flex flex-wrap items-center justify-between gap-4">
                <form action="{{ route('admin.categories.index') }}" method="GET" class="relative w-full md:max-w-xs">
                    <span
                        class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">search</span>
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="w-full pl-10 pr-4 h-10 rounded-lg border border-slate-200 dark:border-slate-700 bg-background-light dark:bg-background-dark text-sm focus:ring-2 focus:ring-primary focus:border-transparent dark:text-white dark:placeholder-slate-500"
                        placeholder="Search categories...">
                </form>
                <div class="flex items-center gap-3 w-full md:w-auto">
                    <button
                        class="flex items-center gap-2 px-3 h-10 border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-card-dark hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors text-sm font-medium text-text-main dark:text-slate-200">
                        <span class="material-symbols-outlined text-[20px]">filter_list</span>
                        Filter
                    </button>
                    <button
                        class="flex items-center gap-2 px-3 h-10 border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-card-dark hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors text-sm font-medium text-text-main dark:text-slate-200">
                        <span class="material-symbols-outlined text-[20px]">sort</span>
                        Sort: Date Created
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-slate-50 dark:bg-[#151f25] border-b border-slate-200 dark:border-slate-700 text-xs font-semibold uppercase tracking-wider text-text-sub dark:text-slate-400">
                            <th class="pl-6 py-4 w-12">
                                <input
                                    class="rounded border-slate-300 text-primary focus:ring-primary bg-white dark:bg-slate-700 dark:border-slate-600"
                                    type="checkbox" />
                            </th>
                            <th class="px-4 py-4 w-12 text-center"></th>
                            <th class="px-4 py-4">Category Name</th>
                            <th class="px-4 py-4">Slug</th>
                            <th class="px-4 py-4">Products</th>
                            <th class="px-4 py-4">Status</th>
                            <th class="px-4 py-4 text-right pr-6">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                        @forelse ($categories as $category)
                        <tr class="group hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                            <td class="pl-6 py-4">
                                <input
                                    class="rounded border-slate-300 text-primary focus:ring-primary bg-white dark:bg-slate-700 dark:border-slate-600"
                                    type="checkbox" />
                            </td>
                            <td
                                class="px-4 py-4 text-center cursor-move text-slate-400 hover:text-slate-600 dark:hover:text-slate-300">
                                <span class="material-symbols-outlined">drag_indicator</span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="size-10 rounded-lg bg-cover bg-center border border-slate-200 dark:border-slate-700"
                                        style="background-image: url('{{ $category->image ? asset('storage/' . $category->image) : 'https://placehold.co/100?text=No+Image' }}');">
                                    </div>
                                    <div>
                                        <p class="font-semibold text-text-main dark:text-white">{{ $category->name }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-sm text-text-sub dark:text-slate-400 font-mono">
                                /{{ $category->slug }}</td>
                            <td class="px-4 py-4 text-sm text-text-main dark:text-slate-200">
                                {{ $category->products_count }} items
                            </td>
                            <td class="px-4 py-4">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $category->is_active
                                            ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 border-green-200 dark:border-green-800'
                                            : 'bg-slate-100 text-slate-800 dark:bg-slate-800 dark:text-slate-400 border-slate-200 dark:border-slate-700' }}">
                                    {{ $category->is_active ? 'Active' : 'Draft' }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-right pr-6">
                                <div
                                    class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                        class="p-1.5 text-slate-500 dark:text-slate-400 hover:text-primary hover:bg-primary/10 rounded-md transition-colors"
                                        title="Edit">
                                        <span class="material-symbols-outlined text-[20px]">edit</span>
                                    </a>
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('Are you sure you want to delete this category?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="p-1.5 text-slate-500 dark:text-slate-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-md transition-colors"
                                            title="Delete">
                                            <span class="material-symbols-outlined text-[20px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-slate-500 dark:text-slate-400">
                                No categories found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-200 dark:border-slate-700">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
</x-admin-layout>