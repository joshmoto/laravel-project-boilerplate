<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-zinc-50 text-zinc-900">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Laravel'))</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600&display=swap" rel="stylesheet" />

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col font-sans antialiased">
    <header class="border-b border-zinc-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <div class="flex items-center gap-6">
                    <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-zinc-900 hover:text-zinc-600 transition">
                        {{ config('app.name') }}
                    </a>
                </div>
                <nav class="flex items-center gap-4">
                    <a href="/admin/login" class="inline-flex items-center justify-center rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-700 transition">
                        Admin login
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <main class="flex-grow">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

    <footer class="border-t border-zinc-200 bg-white py-6 mt-auto">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center justify-between gap-4 sm:flex-row text-center sm:text-left">
                <p class="text-xs text-zinc-500">
                    &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                </p>
                <p class="text-xs text-zinc-400">
                    Powered by Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})
                </p>
            </div>
        </div>
    </footer>

    @env(['local', 'development', 'dev'])
        <!-- Tailwind Breakpoint Indicator -->
        <div class="fixed bottom-4 left-4 z-50 rounded bg-zinc-950 px-2 py-1 text-[10px] font-mono text-zinc-300 shadow border border-zinc-800" title="Tailwind Breakpoint">
            <span class="sm:hidden">xs</span>
            <span class="hidden sm:inline md:hidden">sm</span>
            <span class="hidden md:inline lg:hidden">md</span>
            <span class="hidden lg:inline xl:hidden">lg</span>
            <span class="hidden xl:inline 2xl:hidden">xl</span>
            <span class="hidden 2xl:inline">2xl</span>
        </div>

        <!-- Database Query Counter -->
        <div class="fixed bottom-4 right-4 z-50 rounded bg-zinc-950 px-2 py-1 text-[10px] font-mono text-zinc-300 shadow border border-zinc-800" title="Database Queries Executed">
            Queries: {{ count(\Illuminate\Support\Facades\DB::getQueryLog()) }}
        </div>
    @endenv
</body>
</html>
