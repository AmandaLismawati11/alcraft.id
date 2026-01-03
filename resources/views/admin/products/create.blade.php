<x-admin-layout>
    <div x-data="productVariantApp()">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" id="product-form"
            class="flex flex-col gap-6">
            @csrf

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex flex-col gap-1">
                    <div class="flex items-center gap-2 text-sm text-text-sub dark:text-slate-400 mb-1">
                        <a href="{{ route('admin.products.index') }}"
                            class="cursor-pointer hover:text-primary transition-colors">Products</a>
                        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                        <span>Create New</span>
                    </div>
                    <h1 class="text-3xl font-black tracking-tight text-text-main dark:text-white">Create New Product
                    </h1>
                    <p class="text-text-sub dark:text-slate-400">Add a new item to your inventory, set pricing, and
                        organize
                        categories.</p>
                </div>
                <div class="flex gap-3 self-start sm:self-center">
                    <a href="{{ route('admin.products.index') }}"
                        class="flex items-center justify-center rounded-lg h-10 px-4 bg-transparent border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-text-main dark:text-white text-sm font-bold transition-colors">
                        Discard
                    </a>
                    <button type="submit"
                        class="flex items-center justify-center rounded-lg h-10 px-6 bg-primary hover:bg-sky-600 text-white text-sm font-bold shadow-lg shadow-primary/20 transition-all">
                        Publish Product
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-2 flex flex-col gap-6">
                    <!-- General Info -->
                    <div
                        class="bg-card-light dark:bg-card-dark rounded-xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm">
                        <h3 class="text-lg font-bold text-text-main dark:text-white mb-4">General Information</h3>
                        <div class="flex flex-col gap-5">
                            <label class="flex flex-col gap-2">
                                <span class="text-sm font-medium text-text-main dark:text-slate-200">Product Name <span
                                        class="text-red-500">*</span></span>
                                <input type="text" name="name" x-model="name" required
                                    class="w-full rounded-lg bg-slate-50 dark:bg-[#101c22] border-slate-200 dark:border-slate-700 text-text-main dark:text-white placeholder-slate-400 focus:ring-primary focus:border-primary h-11 px-4"
                                    placeholder="e.g., Luxury Red Rose Bouquet" />
                                @error('name')
                                <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </label>
                            <label class="flex flex-col gap-2">
                                <span class="text-sm font-medium text-text-main dark:text-slate-200">Slug</span>
                                <div class="relative">
                                    <input type="text" name="slug" x-model="slug"
                                        class="w-full rounded-lg bg-slate-50 dark:bg-[#101c22] border-slate-200 dark:border-slate-700 text-text-main dark:text-white placeholder-slate-400 focus:ring-primary focus:border-primary h-11 px-4 font-mono text-sm"
                                        placeholder="auto-generated" />
                                    <span
                                        class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-[20px]">link</span>
                                </div>
                                @error('slug')
                                <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </label>
                            <label class="flex flex-col gap-2">
                                <span class="text-sm font-medium text-text-main dark:text-slate-200">Description</span>
                                <textarea name="description"
                                    class="w-full rounded-lg bg-slate-50 dark:bg-[#101c22] border-slate-200 dark:border-slate-700 text-text-main dark:text-white placeholder-slate-400 focus:ring-primary focus:border-primary min-h-[160px] p-4"
                                    placeholder="Describe your product, materials, and care instructions...">{{ old('description') }}</textarea>
                                @error('description')
                                <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </label>
                        </div>
                    </div>

                    <!-- Product Options & Variants -->
                    <div class="flex flex-col gap-6">
                        <!-- Options Header -->
                        <div
                            class="bg-card-light dark:bg-card-dark rounded-xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm transition-all duration-300">
                            <div class="flex justify-between items-center mb-6">
                                <div>
                                    <h3 class="text-lg font-bold text-text-main dark:text-white">Product Options</h3>
                                    <p class="text-sm text-text-sub dark:text-slate-400">Add options like color or size
                                        to create variants.</p>
                                </div>
                                <button type="button" @click="addOption()"
                                    class="text-sm font-bold text-primary bg-primary/10 hover:bg-primary/20 px-4 py-2 rounded-lg transition-colors flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[18px]">add</span>
                                    Add Option
                                </button>
                            </div>

                            <!-- Options List -->
                            <div class="flex flex-col gap-6">
                                <template x-for="(option, index) in options" :key="index">
                                    <div
                                        class="p-4 bg-slate-50 dark:bg-[#101c22] rounded-lg border border-slate-200 dark:border-slate-700 relative group animate-fade-in-down">
                                        <div class="flex flex-col md:flex-row gap-4 items-start">
                                            <!-- Option Name -->
                                            <div class="w-full md:w-1/3">
                                                <label
                                                    class="block text-xs font-semibold uppercase text-slate-500 dark:text-slate-400 mb-1.5">Option
                                                    Name</label>
                                                <input type="text" x-model="option.name"
                                                    :name="`options[${index}][name]`" placeholder="e.g. Color"
                                                    class="w-full rounded-md bg-white dark:bg-[#1c2327] border-slate-300 dark:border-slate-600 text-sm focus:ring-primary focus:border-primary h-9 px-3">
                                            </div>

                                            <!-- Option Values -->
                                            <div class="w-full md:w-2/3">
                                                <label
                                                    class="block text-xs font-semibold uppercase text-slate-500 dark:text-slate-400 mb-1.5">Option
                                                    Values</label>
                                                <div class="flex flex-col gap-2">
                                                    <div class="flex gap-2">
                                                        <input type="text" x-model="option.newValue"
                                                            @keydown.enter.prevent="addValue(index)"
                                                            placeholder="Type value and press Enter (e.g. Red)"
                                                            class="flex-1 rounded-md bg-white dark:bg-[#1c2327] border-slate-300 dark:border-slate-600 text-sm focus:ring-primary focus:border-primary h-9 px-3">
                                                        <button type="button" @click="addValue(index)"
                                                            class="bg-slate-200 dark:bg-slate-700 hover:bg-slate-300 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 rounded-md px-3 h-9 flex items-center justify-center transition-colors">
                                                            <span
                                                                class="material-symbols-outlined text-[20px]">add</span>
                                                        </button>
                                                    </div>

                                                    <!-- Values Tags -->
                                                    <div class="flex flex-wrap gap-2 min-h-[28px]">
                                                        <template x-for="(value, vIndex) in option.values"
                                                            :key="vIndex">
                                                            <div
                                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-white dark:bg-[#283339] text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-600 shadow-sm animate-scale-in">
                                                                <span x-text="value"></span>
                                                                <input type="hidden"
                                                                    :name="`options[${index}][values][]`"
                                                                    :value="value">
                                                                <button type="button"
                                                                    @click="removeValue(index, vIndex)"
                                                                    class="text-slate-400 hover:text-red-500 ml-1">
                                                                    <span
                                                                        class="material-symbols-outlined text-[14px] font-bold">close</span>
                                                                </button>
                                                            </div>
                                                        </template>
                                                        <div x-show="option.values.length === 0"
                                                            class="text-xs text-slate-400 italic py-1">No values added
                                                            yet</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Remove Option Button -->
                                        <button type="button" @click="removeOption(index)"
                                            class="absolute top-2 right-2 p-1.5 text-slate-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/10 rounded-lg transition-all opacity-0 group-hover:opacity-100">
                                            <span class="material-symbols-outlined text-[20px]">delete</span>
                                        </button>
                                    </div>
                                </template>

                                <div x-show="options.length === 0"
                                    class="text-center py-8 border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-lg">
                                    <span
                                        class="material-symbols-outlined text-slate-300 dark:text-slate-600 text-4xl mb-2">playlist_add</span>
                                    <p class="text-slate-500 dark:text-slate-400 text-sm">Create options to generate
                                        variants automatically.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Variants Preview/Editor -->
                        <div x-show="variants.length > 0"
                            class="bg-card-light dark:bg-card-dark rounded-xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm animate-fade-in-up">
                            <div class="flex justify-between items-center mb-6">
                                <h3 class="text-lg font-bold text-text-main dark:text-white">Variants Preview</h3>
                                <div class="text-sm text-slate-500 dark:text-slate-400">
                                    Total: <span class="font-bold text-text-main dark:text-white"
                                        x-text="variants.length"></span> variants
                                </div>
                            </div>

                            <div class="overflow-x-auto border border-slate-200 dark:border-slate-700 rounded-lg">
                                <table class="w-full text-sm text-left">
                                    <thead
                                        class="bg-slate-50 dark:bg-[#101c22] text-xs uppercase font-bold text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                                        <tr>
                                            <th class="px-4 py-3 min-w-[150px]">Variant</th>
                                            <th class="px-4 py-3 min-w-[120px]">Price</th>
                                            <th class="px-4 py-3 min-w-[100px]">Stock</th>
                                            <th class="px-4 py-3 min-w-[100px]">Weight (g)</th>
                                            <th class="px-4 py-3 min-w-[200px]">Image</th>
                                            <th class="px-4 py-3 w-[60px]">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody
                                        class="divide-y divide-slate-200 dark:divide-slate-700 bg-white dark:bg-[#1c2327]">
                                        <template x-for="(variant, index) in variants" :key="index">
                                            <tr class="hover:bg-slate-50 dark:hover:bg-[#283339] transition-colors">
                                                <td class="px-4 py-3">
                                                    <div class="font-medium text-text-main dark:text-white"
                                                        x-text="variant.name"></div>
                                                    <input type="hidden" :name="`variants[${index}][name]`"
                                                        :value="variant.name">
                                                    <!-- Hidden inputs for option combination -->
                                                    <template x-for="(optVal, optKey) in variant.options" :key="optKey">
                                                        <input type="hidden"
                                                            :name="`variants[${index}][options][${optKey}]`"
                                                            :value="optVal">
                                                    </template>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <div class="relative">
                                                        <span
                                                            class="absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs">Rp</span>
                                                        <input type="number" :name="`variants[${index}][price]`"
                                                            x-model="variant.price"
                                                            class="w-full rounded-md bg-white dark:bg-[#101c22] border-slate-300 dark:border-slate-600 text-sm focus:ring-primary focus:border-primary h-9 pl-8 pr-2">
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <input type="number" :name="`variants[${index}][stock]`"
                                                        x-model="variant.stock"
                                                        class="w-full rounded-md bg-white dark:bg-[#101c22] border-slate-300 dark:border-slate-600 text-sm focus:ring-primary focus:border-primary h-9 px-2">
                                                </td>
                                                <td class="px-4 py-3">
                                                    <input type="number" :name="`variants[${index}][weight]`"
                                                        x-model="variant.weight"
                                                        class="w-full rounded-md bg-white dark:bg-[#101c22] border-slate-300 dark:border-slate-600 text-sm focus:ring-primary focus:border-primary h-9 px-2">
                                                </td>
                                                <td class="px-4 py-3">
                                                    <input type="file" :name="`variants[${index}][image]`"
                                                        accept="image/*" class="block w-full text-xs text-slate-500
                                                        file:mr-4 file:py-2 file:px-4
                                                        file:rounded-full file:border-0
                                                        file:text-xs file:font-semibold
                                                        file:bg-primary/10 file:text-primary
                                                        hover:file:bg-primary/20
                                                        cursor-pointer" />
                                                </td>
                                                <td class="px-4 py-3 text-center">
                                                    <button type="button" @click="removeVariant(index)"
                                                        class="text-slate-400 hover:text-red-500 transition-colors">
                                                        <span
                                                            class="material-symbols-outlined text-[20px]">delete</span>
                                                    </button>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- End Product Options & Variants -->

                    <!-- Media (Global) -->
                    <div
                        class="bg-card-light dark:bg-card-dark rounded-xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm">
                        <h3 class="text-lg font-bold text-text-main dark:text-white mb-4">Master Media</h3>
                        <p class="text-sm text-slate-500 mb-4">This image will be used as the default product image.</p>
                        <x-admin.image-editor name="image" label="Product Image" formId="product-form" />
                    </div>

                    <!-- Pricing (Global) -->
                    <div
                        class="bg-card-light dark:bg-card-dark rounded-xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm">
                        <h3 class="text-lg font-bold text-text-main dark:text-white mb-4">Base Pricing</h3>
                        <p class="text-sm text-slate-500 mb-4">This price applies if no variants are selected or as a
                            starting price.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <label class="flex flex-col gap-2">
                                <span class="text-sm font-medium text-text-main dark:text-slate-200">Price (Rp) <span
                                        class="text-red-500">*</span></span>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-500">Rp</span>
                                    <input type="number" name="price" value="{{ old('price', 0) }}" min="0" step="1"
                                        required
                                        class="w-full rounded-lg bg-slate-50 dark:bg-[#101c22] border-slate-200 dark:border-slate-700 text-text-main dark:text-white focus:ring-primary focus:border-primary h-11 pl-10 pr-4"
                                        placeholder="0" />
                                </div>
                                @error('price')
                                <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="flex flex-col gap-6">
                    <!-- Status -->
                    <div
                        class="bg-card-light dark:bg-card-dark rounded-xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm">
                        <h3 class="text-lg font-bold text-text-main dark:text-white mb-4">Product Status</h3>
                        <select name="is_active"
                            class="w-full rounded-lg bg-slate-50 dark:bg-[#101c22] border-slate-200 dark:border-slate-700 text-text-main dark:text-white focus:ring-primary focus:border-primary h-11 px-4 mb-3">
                            <option value="1" {{ old('is_active', '1' )=='1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('is_active')=='0' ? 'selected' : '' }}>Draft</option>
                        </select>
                        <p class="text-xs text-text-sub dark:text-slate-400">Draft products are hidden from all sales
                            channels.
                        </p>
                    </div>

                    <!-- Organization -->
                    <div
                        class="bg-card-light dark:bg-card-dark rounded-xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm">
                        <h3 class="text-lg font-bold text-text-main dark:text-white mb-4">Organization</h3>
                        <div class="flex flex-col gap-5">
                            <label class="flex flex-col gap-2">
                                <span class="text-sm font-medium text-text-main dark:text-slate-200">Category <span
                                        class="text-red-500">*</span></span>
                                <div class="relative">
                                    <select name="category_id" required
                                        class="w-full rounded-lg bg-slate-50 dark:bg-[#101c22] border-slate-200 dark:border-slate-700 text-text-main dark:text-white focus:ring-primary focus:border-primary h-11 px-4 appearance-none">
                                        <option value="" disabled selected>Select a category</option>
                                        @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id')==$category->id ?
                                            'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <span
                                        class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">expand_more</span>
                                </div>
                                @error('category_id')
                                <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </label>
                        </div>
                    </div>

                    <!-- Featured -->
                    <div
                        class="bg-card-light dark:bg-card-dark rounded-xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm">
                        <h3 class="text-lg font-bold text-text-main dark:text-white mb-4">Hero Featured</h3>
                        <div class="flex items-center gap-2">
                            <input type="checkbox" name="is_hero_featured" id="is_hero_featured" value="1" {{
                                old('is_hero_featured') ? 'checked' : '' }}
                                class="rounded border-slate-300 bg-slate-50 dark:bg-[#101c22] dark:border-slate-600 text-primary focus:ring-primary h-4 w-4" />
                            <label for="is_hero_featured" class="text-sm text-text-main dark:text-slate-200">Display in
                                Hero
                                Section</label>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('productVariantApp', () => ({
                name: '',
                slug: '',
                options: [],
                variants: [],

                init() {
                    this.$watch('name', value => {
                         this.slug = value.toLowerCase()
                            .replace(/[^a-z0-9 -]/g, '')
                            .replace(/\s+/g, '-')
                            .replace(/-+/g, '-');
                    });
                    
                    // Auto-regenerate variants when options or option values change
                    this.$watch('options', () => {
                        this.generateVariants();
                    }, { deep: true });
                },

                addOption() {
                    this.options.push({
                        name: '',
                        values: [],
                        newValue: ''
                    });
                },

                removeOption(index) {
                    this.options.splice(index, 1);
                },

                addValue(optionIndex) {
                    const option = this.options[optionIndex];
                    if (option.newValue && option.newValue.trim() !== '') {
                        if (!option.values.includes(option.newValue.trim())) {
                            option.values.push(option.newValue.trim());
                        }
                        option.newValue = '';
                    }
                },

                removeValue(optionIndex, valueIndex) {
                    this.options[optionIndex].values.splice(valueIndex, 1);
                },

                generateVariants() {
                    // Start with empty array
                    if (this.options.length === 0 || this.options.every(opt => opt.values.length === 0)) {
                        this.variants = [];
                        return;
                    }

                    // Recursive function to generate permutations
                    const generatePermutations = (index, currentVariant) => {
                        if (index === this.options.length) {
                             if (currentVariant.options.length > 0) { // Only add if we have options
                                return [currentVariant];
                             }
                             return [];
                        }

                        const option = this.options[index];
                        const variants = [];

                        // If option has no name or no values, skip it or handle gracefully
                        // Current logic: strict, all defined options needed?
                        // Let's go with: if an option has no values, we treat it as if it doesn't restrict permutations? 
                        // Or better: filter out options that have no values BEFORE generating.
                        
                        // Actually, better path: Only use options that have values.
                        if (option.values.length === 0) {
                            // Skip this option in permutation if no values
                             return generatePermutations(index + 1, currentVariant);
                        }

                        option.values.forEach(value => {
                            const newVariant = {
                                options: { ...currentVariant.options, [option.name]: value },
                                name: currentVariant.name ? `${currentVariant.name} - ${value}` : value,
                                price: 0,
                                stock: 0,
                                weight: 0
                            };
                            variants.push(...generatePermutations(index + 1, newVariant));
                        });

                        return variants;
                    };

                    // Filter valid options first (must have name and values)
                    const validOptions = this.options.filter(opt => opt.name && opt.values.length > 0);
                    
                    if(validOptions.length === 0) {
                        this.variants = [];
                        return;
                    }

                    // We need to re-implement generation based on validOptions
                    const permutations = this.cartesian(validOptions.map(opt => opt.values));
                    
                    // Map permutations to variants
                    const newVariants = permutations.map(p => {
                        // p is array of values [Red, S]
                        const variantName = p.join(' - ');
                        
                        // Construct options object matching name: value
                        const variantOptions = {};
                        p.forEach((val, i) => {
                            variantOptions[validOptions[i].name] = val;
                        });

                        // Check if this variant already exists to preserve price/stock
                        const existing = this.variants.find(v => v.name === variantName);

                        return {
                            name: variantName,
                            options: variantOptions,
                            price: existing ? existing.price : 0,
                            stock: existing ? existing.stock : 0,
                            weight: existing ? existing.weight : 0
                        };
                    });
                    
                    this.variants = newVariants;
                },

                // Helper for Cartesian product
                cartesian(args) {
                    var r = [], max = args.length-1;
                    function helper(arr, i) {
                        for (var j=0, l=args[i].length; j<l; j++) {
                            var a = arr.slice(0); // clone arr
                            a.push(args[i][j]);
                            if (i==max)
                                r.push(a);
                            else
                                helper(a, i+1);
                        }
                    }
                    if(args.length > 0) helper([], 0);
                    return r;
                },

                removeVariant(index) {
                    this.variants.splice(index, 1);
                }
            }));
        });
    </script>
</x-admin-layout>