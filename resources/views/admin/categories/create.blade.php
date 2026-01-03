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
                <span class="text-text-main dark:text-white font-medium">New Category</span>
            </div>

            <div class="flex flex-col gap-2">
                <h1 class="text-3xl md:text-4xl font-black leading-tight tracking-tight text-text-main dark:text-white">
                    Create New Category</h1>
                <p class="text-text-sub dark:text-[#9db0b9] text-base font-normal max-w-2xl">
                    Define a new product category for your store. Categories help customers navigate your inventory.
                </p>
            </div>

            <form id="createCategoryForm" action="{{ route('admin.categories.store') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div
                    class="bg-card-light dark:bg-card-dark rounded-xl border border-slate-200 dark:border-slate-700 p-6 md:p-8 shadow-sm">
                    <div class="flex flex-col gap-8 max-w-2xl">
                        <!-- Category Name -->
                        <div class="flex flex-col gap-2">
                            <label class="text-slate-700 dark:text-white text-base font-medium leading-normal"
                                for="category-name">
                                Category Name <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input
                                    class="w-full rounded-lg border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-[#101c22] text-text-main dark:text-white placeholder:text-slate-400 dark:placeholder:text-[#6e7c85] focus:border-primary focus:ring-primary h-14 px-4 text-base font-normal transition-all shadow-sm"
                                    id="category-name" name="name" placeholder="e.g., Wedding Bouquets" type="text"
                                    value="{{ old('name') }}" required />
                                <div
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                                    <span class="material-symbols-outlined">edit</span>
                                </div>
                            </div>
                            @error('name')
                            <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                            <p class="text-xs text-text-sub dark:text-slate-400 px-1">This name will be displayed in the
                                store navigation menu.</p>
                        </div>

                        <!-- Slug -->
                        <div class="flex flex-col gap-2">
                            <label class="text-slate-700 dark:text-white text-base font-medium leading-normal"
                                for="category-slug">
                                Slug
                            </label>
                            <div class="relative">
                                <input
                                    class="w-full rounded-lg border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-[#101c22] text-text-main dark:text-white placeholder:text-slate-400 dark:placeholder:text-[#6e7c85] focus:border-primary focus:ring-primary h-14 px-4 text-base font-normal transition-all shadow-sm font-mono text-sm"
                                    id="category-slug" name="slug" placeholder="auto-generated" type="text"
                                    value="{{ old('slug') }}" />
                                <div
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                                    <span class="material-symbols-outlined">link</span>
                                </div>
                            </div>
                            @error('slug')
                            <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                            <p class="text-xs text-text-sub dark:text-slate-400 px-1">Unique URL identifier for this
                                category.</p>
                        </div>

                        <script>
                            document.getElementById('category-name').addEventListener('input', function(e) {
                                let name = e.target.value;
                                let slug = name.toLowerCase()
                                    .replace(/[^a-z0-9 -]/g, '') // remove invalid chars
                                    .replace(/\s+/g, '-') // collapse whitespace and replace by -
                                    .replace(/-+/g, '-'); // collapse dashes
                                
                                document.getElementById('category-slug').value = slug;
                            });
                        </script>

                        <!-- Visibility -->
                        <div
                            class="flex items-center justify-between p-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-[#111618]">
                            <div class="flex flex-col gap-1">
                                <span class="text-text-main dark:text-white text-sm font-medium">Active Status</span>
                                <span class="text-text-sub dark:text-slate-400 text-xs">Visible to customers in
                                    store</span>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" class="sr-only peer" checked>
                                <div
                                    class="w-11 h-6 bg-slate-300 rounded-full peer peer-focus:ring-4 peer-focus:ring-primary/30 dark:peer-focus:ring-primary/20 dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                                </div>
                            </label>
                        </div>

                        <!-- Image Upload -->
                        <x-admin.image-editor name="image" label="Category Banner" form-id="createCategoryForm" />

                        <div class="h-px w-full bg-slate-200 dark:bg-slate-700 my-2"></div>

                        <!-- Actions -->
                        <div class="flex flex-wrap gap-4 items-center">
                            <button type="submit"
                                class="flex items-center justify-center gap-2 rounded-lg h-12 px-6 bg-primary hover:bg-sky-500 text-white text-sm font-bold tracking-wide transition-all shadow-lg shadow-primary/20 hover:shadow-primary/40 focus:ring-4 focus:ring-primary/30">
                                <span class="material-symbols-outlined text-[20px]">check</span>
                                Save Category
                            </button>
                            <a href="{{ route('admin.categories.index') }}"
                                class="flex items-center justify-center gap-2 rounded-lg h-12 px-6 bg-transparent border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-sm font-bold tracking-wide transition-all">
                                Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </form>

            <div
                class="flex gap-4 p-4 rounded-lg bg-blue-50 dark:bg-blue-900/20 border border-blue-100 dark:border-blue-900/50">
                <span class="material-symbols-outlined text-blue-600 dark:text-blue-400 shrink-0">info</span>
                <div class="text-sm text-blue-900 dark:text-blue-200">
                    <p class="font-bold mb-1">Tip:</p>
                    <p>Use high-quality images. You can crop and rotate them directly in this editor before saving.</p>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>