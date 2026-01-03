<x-admin-layout>
    <div class="flex justify-center">
        <div class="w-full max-w-[960px] flex flex-col gap-6">
            <div class="flex items-center flex-wrap gap-2 text-sm">
                <a class="text-text-sub dark:text-[#9db0b9] hover:text-primary transition-colors"
                    href="{{ route('admin.dashboard') }}">Dashboard</a>
                <span class="text-slate-400 dark:text-[#5f6e76] material-symbols-outlined text-sm">chevron_right</span>
                <a class="text-text-sub dark:text-[#9db0b9] hover:text-primary transition-colors"
                    href="{{ route('admin.categories.index') }}">Categories</a>
                <span class="text-slate-400 dark:text-[#5f6e76] material-symbols-outlined text-sm">chevron_right</span>
                <span class="text-text-main dark:text-white font-medium">Edit: {{ $category->name }}</span>
            </div>

            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                <div class="flex flex-col gap-1">
                    <h1 class="text-text-main dark:text-white text-3xl font-bold leading-tight tracking-tight">Edit
                        Category</h1>
                    <p class="text-text-sub dark:text-[#9db0b9] text-base font-normal">Update the details for this
                        product category</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('admin.categories.index') }}"
                        class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-transparent border border-slate-200 dark:border-slate-700 text-text-main dark:text-white text-sm font-medium leading-normal hover:bg-slate-100 dark:hover:bg-slate-800 transition-all">
                        <span class="truncate">Cancel</span>
                    </a>
                </div>
            </div>

            <form id="editCategoryForm" action="{{ route('admin.categories.update', $category) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div
                    class="w-full max-w-4xl bg-card-light dark:bg-card-dark rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden shadow-sm">
                    <!-- Current Image Header -->
                    <div class="relative h-32 w-full bg-slate-100 dark:bg-[#283339] overflow-hidden group">
                        <div class="absolute inset-0 bg-gradient-to-r from-primary/10 to-transparent"></div>
                        <div class="absolute bottom-4 left-6 flex items-end gap-4 z-10">
                            <div
                                class="size-20 bg-white dark:bg-[#111618] rounded-lg p-1 border border-slate-200 dark:border-slate-700 shadow-md relative group/avatar">
                                <div
                                    class="w-full h-full bg-slate-100 dark:bg-[#283339] rounded flex items-center justify-center overflow-hidden">
                                    <img class="w-full h-full object-cover"
                                        src="{{ $category->image ? asset('storage/' . $category->image) : 'https://placehold.co/100?text=No+Img' }}"
                                        alt="{{ $category->name }}">
                                </div>
                            </div>
                            <div class="mb-1">
                                <p class="text-xs font-bold text-primary uppercase tracking-wider mb-1">Editing</p>
                                <h3 class="text-text-main dark:text-white text-xl font-bold">{{ $category->name }}</h3>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 md:p-8 flex flex-col gap-8">
                        <section class="flex flex-col gap-6">
                            <h3
                                class="text-text-main dark:text-white text-lg font-bold border-b border-slate-200 dark:border-slate-700 pb-2">
                                Basic Information</h3>

                            <!-- Category Name -->
                            <label class="flex flex-col gap-2">
                                <span class="text-text-main dark:text-white text-sm font-medium">Category Name <span
                                        class="text-red-500">*</span></span>
                                <input
                                    class="w-full rounded-lg text-text-main dark:text-white focus:outline-none focus:ring-2 focus:ring-primary/50 border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-[#111618] h-12 px-4 placeholder:text-slate-400 dark:placeholder:text-[#9db0b9] text-base"
                                    type="text" name="name" value="{{ old('name', $category->name) }}" required />
                                @error('name')
                                <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </label>

                            <!-- Slug -->
                            <label class="flex flex-col gap-2">
                                <span class="text-text-main dark:text-white text-sm font-medium">Slug</span>
                                <div class="relative">
                                    <input
                                        class="w-full rounded-lg text-text-main dark:text-white focus:outline-none focus:ring-2 focus:ring-primary/50 border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-[#111618] h-12 px-4 placeholder:text-slate-400 dark:placeholder:text-[#9db0b9] text-base font-mono text-sm"
                                        type="text" name="slug" value="{{ old('slug', $category->slug) }}" />
                                    <div
                                        class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                                        <span class="material-symbols-outlined text-[20px]">link</span>
                                    </div>
                                </div>
                                @error('slug')
                                <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                                <p class="text-xs text-text-sub dark:text-slate-400">Unique identifier for URL.</p>
                            </label>

                            <!-- Visibility -->
                            <div
                                class="flex items-center justify-between p-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-[#111618]">
                                <div class="flex flex-col gap-1">
                                    <span class="text-text-main dark:text-white text-sm font-medium">Active
                                        Status</span>
                                    <span class="text-text-sub dark:text-slate-400 text-xs">Visible to customers in
                                        store</span>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{
                                        old('is_active', $category->is_active) ? 'checked' : '' }}>
                                    <div
                                        class="w-11 h-6 bg-slate-300 rounded-full peer peer-focus:ring-4 peer-focus:ring-primary/30 dark:peer-focus:ring-primary/20 dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                                    </div>
                                </label>
                            </div>
                        </section>

                        <section class="flex flex-col gap-6 pt-2">
                            <h3
                                class="text-text-main dark:text-white text-lg font-bold border-b border-slate-200 dark:border-slate-700 pb-2">
                                Category Image</h3>

                            <!-- Image Editor Area -->
                            <x-admin.image-editor name="image" label="Category Banner"
                                :preview-url="$category->image ? asset('storage/' . $category->image) : null"
                                form-id="editCategoryForm" />
                        </section>
                    </div>

                    <div
                        class="flex items-center justify-end gap-3 p-6 bg-slate-50 dark:bg-[#182024] border-t border-slate-200 dark:border-slate-700">
                        <button type="button" onclick="document.getElementById('delete_form').submit()"
                            class="px-6 py-2.5 rounded-lg border border-red-200 dark:border-red-900/30 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/10 text-sm font-medium transition-colors mr-auto">
                            Delete Category
                        </button>
                        <a href="{{ route('admin.categories.index') }}"
                            class="px-6 py-2.5 rounded-lg border border-slate-200 dark:border-slate-700 text-text-main dark:text-white hover:bg-slate-100 dark:hover:bg-slate-800 text-sm font-medium transition-colors">
                            Cancel
                        </a>
                        <button type="submit"
                            class="px-6 py-2.5 rounded-lg bg-primary text-white hover:bg-primary/90 text-sm font-bold shadow-lg shadow-primary/25 transition-all flex items-center gap-2">
                            <span class="material-symbols-outlined text-lg">save</span>
                            Save Changes
                        </button>
                    </div>
                </div>
            </form>

            <form id="delete_form" action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                class="hidden" onsubmit="return confirm('Are you sure you want to delete {{ $category->name }}?')">
                @csrf
                @method('DELETE')
            </form>

            <div class="h-10"></div>
        </div>
    </div>
</x-admin-layout>