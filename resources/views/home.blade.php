@extends('layouts.app')

@section('title', 'Welcome - ' . config('app.name'))

@section('content')
<div class="space-y-12">
    <!-- Hero Section -->
    <div class="rounded-2xl border border-zinc-200 bg-white p-8 shadow-sm sm:p-12">
        <div class="max-w-2xl">
            <h1 class="text-3xl font-extrabold tracking-tight text-zinc-900 sm:text-4xl">
                {{ config('app.name') }}
            </h1>
            <p class="mt-4 text-base text-zinc-600 leading-relaxed">
                Welcome to your Laravel Starter Boilerplate. This clean, high-quality development base is ready for project-specific customization. You can modify this landing view and replace this layout as needed.
            </p>
            <div class="mt-8 flex flex-wrap gap-4">
                <a href="/admin" class="inline-flex items-center justify-center rounded-lg bg-zinc-900 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-zinc-700 transition">
                    Go to Admin Panel
                </a>
            </div>
        </div>
    </div>

    <!-- Tech Stack Matrix -->
    <div>
        <h2 class="text-xl font-bold text-zinc-900 mb-6">Environment Verification</h2>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Framework -->
            <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-red-50 text-red-600 font-bold text-xs">LV</span>
                    <h3 class="font-semibold text-zinc-900">Laravel</h3>
                </div>
                <p class="mt-3 text-xs text-zinc-500">Framework Engine</p>
                <p class="mt-1 text-sm font-semibold text-zinc-800">Version {{ $laravelVer }} (PHP v{{ $phpVer }})</p>
                <div class="mt-4 inline-flex items-center gap-1.5 text-xs font-medium text-emerald-600">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    Running Successfully
                </div>
            </div>

            <!-- Blade -->
            <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-orange-50 text-orange-600 font-bold text-xs">BL</span>
                    <h3 class="font-semibold text-zinc-900">Laravel Blade</h3>
                </div>
                <p class="mt-3 text-xs text-zinc-500">Templating System</p>
                <p class="mt-1 text-sm font-semibold text-zinc-800">Blade Included</p>
                <div class="mt-4 inline-flex items-center gap-1.5 text-xs font-medium text-emerald-600">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    Rendered Server-side
                </div>
            </div>

            <!-- Tailwind -->
            <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-sky-50 text-sky-600 font-bold text-xs">TW</span>
                    <h3 class="font-semibold text-zinc-900">Tailwind CSS</h3>
                </div>
                <p class="mt-3 text-xs text-zinc-500">Utility-first Styling</p>
                <p class="mt-1 text-sm font-semibold text-zinc-800">Version {{ $tailwindVer }}</p>
                <div class="mt-4 inline-flex items-center gap-1.5 text-xs font-medium text-emerald-600">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    Vite Plugin Active
                </div>
            </div>

            <!-- Alpine.js -->
            <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-teal-50 text-teal-600 font-bold text-xs">JS</span>
                    <h3 class="font-semibold text-zinc-900">Alpine.js</h3>
                </div>
                <p class="mt-3 text-xs text-zinc-500">Frontend Interactivity</p>
                <p class="mt-1 text-sm font-semibold text-zinc-800">Version {{ $alpineVer }}</p>
                <div class="mt-4 inline-flex items-center gap-1.5 text-xs font-medium text-emerald-600">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    Loaded from bundle
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine.js Interactive Demo -->
    <div class="rounded-2xl border border-zinc-200 bg-white p-8 shadow-sm">
        <h2 class="text-xl font-bold text-zinc-900">Interactive Demo</h2>
        <p class="mt-2 text-sm text-zinc-500">Confirm Alpine.js execution using the reactive component below.</p>
        
        <div x-data="{ open: false, count: 0 }" class="mt-6 space-y-4">
            <div class="flex items-center gap-4">
                <button 
                    @click="open = !open; count++" 
                    type="button" 
                    class="inline-flex items-center justify-center rounded-lg border border-zinc-300 bg-white px-4 py-2.5 text-sm font-medium text-zinc-700 shadow-sm hover:bg-zinc-50 transition"
                >
                    <span x-text="open ? 'Hide details' : 'Show details'">Show details</span>
                </button>

                <p class="text-xs text-zinc-400">
                    Button clicked: <span x-text="count" class="font-bold text-zinc-600">0</span> times
                </p>
            </div>

            <div 
                x-show="open" 
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-75"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="rounded-lg bg-zinc-50 p-4 border border-zinc-150 text-sm text-zinc-600"
                style="display: none;"
            >
                <p class="font-semibold text-zinc-800">Alpine.js Status: Active</p>
                <p class="mt-1">Alpine.js has successfully initialized and handled the event listeners, toggles, and state modifications above.</p>
            </div>
        </div>
    </div>
</div>
@endsection
