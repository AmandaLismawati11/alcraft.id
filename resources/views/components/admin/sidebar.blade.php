<aside
    class="hidden lg:flex flex-col w-64 bg-card-light dark:bg-card-dark border-r border-slate-200 dark:border-slate-700 h-full transition-colors duration-200">
    <div class="flex flex-col h-full p-4 justify-between">
        <div class="flex flex-col gap-6">
            <!-- User Profile -->
            <div class="flex items-center gap-3 px-2">
                <div class="bg-center bg-no-repeat bg-cover rounded-full size-10 shrink-0 border border-slate-200 dark:border-slate-600 ring-2 ring-transparent dark:ring-slate-700/50"
                    data-alt="User profile picture showing a professional headshot"
                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAnz3Hpx3l20hSgjer3ja3Z3dfm52O2qY7YLgU0SMcVSsFpaZjeso115cZdzok8HTtXtMu0c-FvbCLrH9cl6dfDGnPYFgR4AJIFNBxOioQMu1smR3sTNTk7Hko2D6bUI_x_oUyYki-qG-GprfCjKYjKoITpdUEDip15FCxK35-3xFTlY77Ydtel4oMQlNnVaXkVWi4KBiPE9gSMEIaJnhQuaDNoU-sbV-_FhKuiRq79mToCjP6fI7767_cucO6eX24KIJahP6hwW2o");'>
                </div>
                <div class="flex flex-col overflow-hidden">
                    <h1 class="text-text-main dark:text-white text-sm font-bold truncate">Admin Panel</h1>
                    <p class="text-text-sub dark:text-slate-400 text-xs font-normal truncate">Floral &amp; Gifts
                        Manager</p>
                </div>
            </div>

            @php
            $menuItems = [
            [
            'label' => 'Dashboard',
            'route' => 'admin.dashboard',
            'icon' => 'dashboard',
            'active' => 'admin.dashboard',
            ],
            [
            'label' => 'Orders',
            'route' => 'admin.orders.index',
            'icon' => 'shopping_cart',
            'active' => 'admin.orders.*',
            'badge' => \App\Models\Order::count(),
            ],
            [
            'label' => 'Categories',
            'route' => 'admin.categories.index',
            'icon' => 'category',
            'active' => 'admin.categories.*',
            ],
            [
            'label' => 'Products',
            'route' => 'admin.products.index',
            'icon' => 'inventory_2',
            'active' => 'admin.products.*',
            ],
            [
            'label' => 'Customers',
            'route' => '#', // Placeholder
            'icon' => 'group',
            'active' => 'admin.customers.*',
            ],
            [
            'label' => 'Analytics',
            'route' => '#', // Placeholder
            'icon' => 'bar_chart',
            'active' => 'admin.analytics.*',
            ],
            [
            'label' => 'Notifications',
            'route' => '#', // Placeholder
            'icon' => 'notifications',
            'active' => 'admin.notifications.*',
            ],
            ];
            @endphp

            <!-- Navigation -->
            <div class="flex flex-col gap-1">
                @foreach ($menuItems as $item)
                @php
                $isActive = request()->routeIs($item['active']);
                $route = $item['route'] !== '#' ? route($item['route']) : '#';
                $baseClasses = 'flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all group';
                $activeClasses = $isActive
                ? 'bg-slate-100 dark:bg-slate-700/50 text-text-main dark:text-white'
                : 'text-text-main dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50';
                $iconClasses = 'material-symbols-outlined text-[20px]';
                $activeIconClasses = $isActive
                ? 'text-primary'
                : 'text-slate-500 dark:text-slate-400 group-hover:text-primary';


                @endphp

                <a class="{{ $baseClasses }} {{ $activeClasses }}" href="{{ $route }}">
                    <span class="{{ $iconClasses }} {{ $activeIconClasses }}">{{ $item['icon'] }}</span>
                    <span class="text-sm font-medium">{{ $item['label'] }}</span>
                    @if (isset($item['badge']))
                    <span class="ml-auto bg-primary text-white text-[10px] font-bold px-2 py-0.5 rounded-full">{{
                        $item['badge'] }}</span>
                    @endif
                </a>
                @endforeach
            </div>
        </div>

        <!-- Settings & Logistics -->
        <div class="flex flex-col gap-1 border-t border-slate-200 dark:border-slate-700 pt-4">
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-text-main dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 transition-all group"
                href="#">
                <span
                    class="material-symbols-outlined text-[20px] text-slate-500 dark:text-slate-400 group-hover:text-primary">settings</span>
                <span class="text-sm font-medium">Settings</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-text-main dark:text-slate-300 hover:bg-red-50 dark:hover:bg-red-900/20 hover:text-red-600 dark:hover:text-red-400 transition-all group"
                    href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
                    <span
                        class="material-symbols-outlined text-[20px] text-slate-500 dark:text-slate-400 group-hover:text-red-500">logout</span>
                    <span class="text-sm font-medium">Log Out</span>
                </a>
            </form>
        </div>
    </div>
</aside>