<x-guest-layout>
    <!-- Heading Group -->
    <div class="flex flex-col gap-2 text-center lg:text-left">
        <h1 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Create Account</h1>
        <p class="text-slate-500 dark:text-slate-400">Join us today.</p>
    </div>
    <!-- Segmented Control (Toggle) -->
    <div class="bg-slate-100 dark:bg-slate-800 p-1.5 rounded-xl flex items-center relative">
        <a href="{{ route('login') }}" class="flex-1 cursor-pointer text-center relative z-10 group">
            <div
                class="py-2.5 px-4 rounded-lg text-sm font-bold text-slate-500 dark:text-slate-400 transition-all duration-200">
                Login
            </div>
        </a>
        <a href="{{ route('register') }}" class="flex-1 cursor-pointer text-center relative z-10 group">
            <div
                class="py-2.5 px-4 rounded-lg text-sm font-bold bg-white dark:bg-slate-700 text-slate-900 dark:text-white shadow-sm transition-all duration-200">
                Create Account
            </div>
        </a>
    </div>

    <!-- Form Inputs -->
    <form class="flex flex-col gap-5" method="POST" action="{{ route('register') }}">
        @csrf
        <!-- Name -->
        <div class="flex flex-col gap-1.5">
            <label class="text-sm font-semibold text-slate-900 dark:text-white ml-1">Name</label>
            <div class="relative group">
                <span
                    class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 material-symbols-outlined text-[20px]">person</span>
                <input
                    class="w-full h-12 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-xl pl-11 pr-4 text-base text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                    placeholder="Your Name" type="text" name="name" value="{{ old('name') }}" required autofocus />
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>
        <!-- Email -->
        <div class="flex flex-col gap-1.5">
            <label class="text-sm font-semibold text-slate-900 dark:text-white ml-1">Email Address</label>
            <div class="relative group">
                <span
                    class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 material-symbols-outlined text-[20px]">mail</span>
                <input
                    class="w-full h-12 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-xl pl-11 pr-4 text-base text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                    placeholder="name@example.com" type="email" name="email" value="{{ old('email') }}" required />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <!-- Password -->
        <div class="flex flex-col gap-1.5">
            <label class="text-sm font-semibold text-slate-900 dark:text-white ml-1">Password</label>
            <div class="relative group">
                <span
                    class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 material-symbols-outlined text-[20px]">lock</span>
                <input
                    class="w-full h-12 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-xl pl-11 pr-12 text-base text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                    placeholder="••••••••" type="password" name="password" required autocomplete="new-password" />
                <button
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors flex items-center justify-center"
                    type="button"
                    onclick="const input = this.previousElementSibling; input.type = input.type === 'password' ? 'text' : 'password';">
                    <span class="material-symbols-outlined text-[20px]">visibility</span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <!-- Confirm Password -->
        <div class="flex flex-col gap-1.5">
            <label class="text-sm font-semibold text-slate-900 dark:text-white ml-1">Confirm
                Password</label>
            <div class="relative group">
                <span
                    class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 material-symbols-outlined text-[20px]">lock_reset</span>
                <input
                    class="w-full h-12 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-xl pl-11 pr-12 text-base text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                    placeholder="••••••••" type="password" name="password_confirmation" required
                    autocomplete="new-password" />
                <button
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors flex items-center justify-center"
                    type="button"
                    onclick="const input = this.previousElementSibling; input.type = input.type === 'password' ? 'text' : 'password';">
                    <span class="material-symbols-outlined text-[20px]">visibility</span>
                </button>
            </div>
        </div>

        <!-- Submit Button -->
        <button
            class="w-full h-12 bg-primary hover:bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-500/30 transition-all active:scale-[0.98] mt-2 flex items-center justify-center gap-2">
            <span>Sign Up</span>
            <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
        </button>
    </form>
    <!-- Divider -->
    <div class="relative flex items-center py-2">
        <div class="flex-grow border-t border-slate-200 dark:border-slate-800"></div>
        <span class="flex-shrink-0 mx-4 text-slate-400 text-xs font-semibold uppercase tracking-wider">Or
            continue with</span>
        <div class="flex-grow border-t border-slate-200 dark:border-slate-800"></div>
    </div>
    <!-- Social Login -->
    <div class="grid grid-cols-2 gap-3">
        <button
            class="flex items-center justify-center gap-3 h-12 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-750 text-slate-700 dark:text-white font-semibold rounded-xl transition-all">
            <svg class="w-5 h-5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                    fill="#4285F4" />
                <path
                    d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                    fill="#34A853" />
                <path
                    d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"
                    fill="#FBBC05" />
                <path
                    d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"
                    fill="#EA4335" />
            </svg>
            Google
        </button>
        <button
            class="flex items-center justify-center gap-3 h-12 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-750 text-slate-700 dark:text-white font-semibold rounded-xl transition-all">
            <svg class="w-5 h-5 text-slate-900 dark:text-white" viewBox="0 0 24 24" fill="currentColor"
                xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M17.498 12.636c-.033 1.486 1.157 2.22 1.184 2.238-1.002 1.438-2.073 2.898-3.541 2.924-1.42.025-1.898-.853-3.031-.853-1.157 0-1.52.828-2.976.879-1.488.05-2.91-1.464-3.963-2.981-2.147-3.08-1.565-7.618 1.164-10.435.592-.612 1.614-1.287 2.896-1.287.876 0 1.954.52 2.688.52 1.054 0 1.848-.546 3.003-.546 1.705 0 3.004.99 3.827 1.972-3.179 1.554-2.618 5.48-.252 6.571zm-4.706-9.61c.772-.94 1.286-2.233 1.139-3.526-1.127.052-2.484.75-3.264 1.688-.696.828-1.261 2.172-1.111 3.42 1.261.103 2.535-.724 3.236-1.581z" />
            </svg>
            Apple
        </button>
    </div>
    <!-- Footer for mobile context mainly -->
    <p class="text-center text-slate-500 dark:text-slate-400 text-sm">
        Already have an account? <a class="font-bold text-primary hover:text-blue-600" href="{{ route('login') }}">Sign
            In</a>
    </p>
</x-guest-layout>