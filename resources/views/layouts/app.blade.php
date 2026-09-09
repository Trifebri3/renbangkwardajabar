<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('styles')
    </head>
    <body class="font-sans antialiased text-gray-900 bg-gray-50">
        <div x-data="{ sidebarOpen: false, presentationMode: false }"
             @toggle-presentation.window="presentationMode = !presentationMode"
             @exit-presentation.window="presentationMode = false"
             @keydown.escape.window="if(presentationMode) { presentationMode = false; if(document.fullscreenElement) document.exitFullscreen(); }"
             class="min-h-screen flex bg-gray-50">
            <!-- Mobile Sidebar Backdrop -->
            <div x-show="sidebarOpen && !presentationMode"
                 @click="sidebarOpen = false"
                 x-transition:enter="transition-opacity ease-linear duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-linear duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 z-40 bg-gray-900/50 backdrop-blur-sm lg:hidden"
                 style="display: none;"></div>

            <!-- Sidebar Navigation -->
            <div x-show="!presentationMode" class="shrink-0">
                @include('layouts.sidebar')
            </div>

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col min-w-0 min-h-screen overflow-x-hidden"
                 :class="{ 'bg-slate-900 text-slate-100': presentationMode }">
                <!-- Impersonation Banner -->
                @if(session()->has('impersonator_id'))
                    <div class="bg-amber-400 text-slate-950 px-4 py-2.5 shadow-md border-b border-amber-500 z-50 sticky top-0">
                        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-3 text-xs">
                            <div class="flex items-center space-x-2.5 min-w-0">
                                <span class="w-2.5 h-2.5 rounded-full bg-slate-950 animate-ping shrink-0"></span>
                                <span class="font-black uppercase tracking-wider bg-slate-950 text-amber-300 px-2 py-0.5 rounded text-[10px]">
                                    Mode Impersonasi Aktif
                                </span>
                                <span class="truncate font-medium">
                                    Login sebagai: <strong class="font-black text-slate-950">{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }})
                                    @if(auth()->user()->bidangs->isNotEmpty())
                                        &bull; Bidang: <strong class="font-bold underline">{{ auth()->user()->bidangs->pluck('name')->implode(', ') }}</strong>
                                    @endif
                                </span>
                            </div>
                            <div class="flex items-center space-x-2 shrink-0">
                                <form action="{{ route('admin.impersonate.leave') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center px-3.5 py-1.5 bg-slate-950 hover:bg-slate-900 text-white font-black text-xs rounded-xl shadow-sm transition duration-150">
                                        Kembali ke Akun Admin
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Topbar Header -->
                <div x-show="!presentationMode">
                    @include('layouts.topbar')
                </div>

                <!-- Page Header (if exists) -->
                @isset($header)
                    <div x-show="!presentationMode" class="bg-white border-b border-gray-200">
                        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </div>
                @endisset

                <!-- Page Content Body -->
                <main class="flex-1">
                    {{ $slot }}
                </main>
            </div>
        </div>
        @stack('scripts')
    </body>
</html>
