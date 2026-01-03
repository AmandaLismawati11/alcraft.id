<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&amp;family=Noto+Sans:wght@400;500;700&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#2b8cee",
                        "background-light": "#f6f7f8",
                        "background-dark": "#101922",
                    },
                    fontFamily: {
                        "display": ["Manrope", "sans-serif"],
                        "body": ["Noto Sans", "sans-serif"],
                    },
                    borderRadius: {
                        "DEFAULT": "0.5rem",
                        "lg": "1rem",
                        "xl": "1.5rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
</head>

<body
    class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-white min-h-screen flex flex-col transition-colors duration-200">
    <!-- Navbar -->
    <header
        class="flex items-center justify-between whitespace-nowrap border-b border-solid border-slate-200 dark:border-slate-800 bg-white dark:bg-[#101922] px-6 py-4 lg:px-10 z-10">
        <a href="/" class="flex items-center gap-3 cursor-pointer">
            <div class="h-8 w-auto">
                <img src="{{ asset('image/logo.png') }}" alt="Alcraft.id Logo" class="h-full w-auto object-contain" />
            </div>
            <h2 class="text-slate-900 dark:text-white text-xl font-bold leading-tight tracking-[-0.015em]"></h2>
        </a>
        <div class="flex items-center gap-4">
            <a class="text-slate-600 dark:text-slate-300 text-sm font-medium leading-normal hover:text-primary transition-colors flex items-center gap-1"
                href="/">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                <span class="hidden sm:inline">Back to Shop</span>
            </a>
        </div>
    </header>
    <!-- Main Content -->
    <main class="flex-1 flex flex-col lg:flex-row h-[calc(100vh-73px)] relative overflow-hidden">
        <!-- Left Side: Interactive Feature/Image -->
        <div
            class="hidden lg:flex w-1/2 bg-slate-100 dark:bg-slate-900 relative items-center justify-center p-12 overflow-hidden">
            <!-- Background Image with Overlay -->
            <div class="absolute inset-0 z-0">
                <div class="w-full h-full bg-cover bg-center transition-transform duration-700 hover:scale-105"
                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDPH6h9z2NRTK9dJeeSvJgbaYG3yXp8-zXJB3t4EPN4s8vu4v-H5j9yKGgbNJxsFDL5ptiYgCjRML2Ka1qHdMORDc6Zk4OOfS877rYvoJEYzHQyxSIrBgabtXqA03pewg80n140aA3b-USpoSDUd9ve6on1CHDYLcLzWgzIgX98gCNfy3MquM5Jf0OUVBZxFZ0MsuqOF8xx5wE0cIWgPYkkHpspkjuauk21me39GxIBf64dflxzSlqzX9-g85Gg9EGz3i-1qFqZAw");'>
                </div>
                <div class="absolute inset-0 bg-primary/10 dark:bg-primary/20 mix-blend-multiply"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent"></div>
            </div>
            <!-- Text Content -->
            <div class="relative z-10 max-w-[480px] text-white flex flex-col gap-6">
                <h1 class="text-4xl xl:text-5xl font-extrabold tracking-tight leading-tight drop-shadow-md">
                    Discover the exclusive fashion collection.
                </h1>
                <p class="text-lg font-medium text-slate-100/90 max-w-[400px]">
                    Join our community of trendsetters and get early access to new arrivals.
                </p>
                <div class="flex gap-2 mt-4">
                    <div class="h-1.5 w-1.5 rounded-full bg-white"></div>
                    <div class="h-1.5 w-1.5 rounded-full bg-white/40"></div>
                    <div class="h-1.5 w-1.5 rounded-full bg-white/40"></div>
                </div>
            </div>
        </div>
        <!-- Right Side: Content -->
        <div
            class="w-full lg:w-1/2 bg-white dark:bg-[#101922] flex flex-col items-center justify-center p-6 sm:p-12 overflow-y-auto">
            <div class="w-full max-w-[440px] flex flex-col gap-8 animate-fade-in">
                {{ $slot }}
            </div>
        </div>
    </main>
</body>

</html>