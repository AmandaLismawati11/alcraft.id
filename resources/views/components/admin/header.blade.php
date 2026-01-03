<header
    class="flex items-center justify-between px-6 py-4 bg-card-light dark:bg-card-dark border-b border-slate-200 dark:border-slate-700 shrink-0 transition-colors duration-200">
    <button class="lg:hidden text-slate-500 mr-4">
        <span class="material-symbols-outlined">menu</span>
    </button>
    <div class="hidden md:flex items-center max-w-md w-full relative">
        <span class="material-symbols-outlined absolute left-3 text-slate-400">search</span>
        <input
            class="w-full h-10 pl-10 pr-4 bg-background-light dark:bg-background-dark border-none rounded-lg text-sm text-text-main dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-primary/50 transition-colors"
            placeholder="Search orders, products, or customers..." type="text" />
    </div>
    <div class="flex items-center gap-4 ml-auto">
        <button
            class="p-2 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors"
            onclick="toggleDarkMode()" title="Toggle Dark Mode">
            <span class="material-symbols-outlined dark:hidden">dark_mode</span>
            <span class="material-symbols-outlined hidden dark:inline">light_mode</span>
        </button>
        <button
            class="relative p-2 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors">
            <span class="material-symbols-outlined">notifications</span>
            <span
                class="absolute top-2 right-2 size-2 bg-red-500 rounded-full border-2 border-white dark:border-card-dark"></span>
        </button>
        <button
            class="p-2 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors">
            <span class="material-symbols-outlined">help</span>
        </button>
        <div class="h-8 w-[1px] bg-slate-200 dark:bg-slate-700 mx-1"></div>
        <div class="flex items-center gap-3">
            <p class="hidden sm:block text-sm font-medium text-text-main dark:text-white">{{
                Auth::user()->name }}</p>
            <div class="bg-center bg-no-repeat bg-cover rounded-full size-9 ring-2 ring-slate-100 dark:ring-slate-700"
                data-alt="User profile picture small"
                style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDWEBSNIZNIccA58ZEElwon8l0AvebG_ISe5G6RWXdeNHSCGgba_mn18CHz8npjydqgFbtY9Sv1NZKcIww-IOj2wF8GBznSrMGVlnPIaWtr_0b6jG5ZLQkB_qlzLCNVLGktEkYT9VgWS4Thmv_zFx_8oQ8OH7nvSP6j8XJ4RjnucOq6W3LJWcKk9SOkFQtWwzh86BCGcF-Jm7BN2lVUAD7v5ITyumFsjMd1dY51Iw0ugW4U53eNTKIMDV0EEp44lM9UsYeEvFZbqKY");'>
            </div>
        </div>
    </div>
</header>