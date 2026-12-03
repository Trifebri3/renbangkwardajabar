<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'RENBANG Management Center' }} — {{ config('app.name', 'RENBANG') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-900">
    <div x-data="{ mobileMenuOpen: false, appSwitcherOpen: false }"
         @keydown.escape.window="appSwitcherOpen = false; mobileMenuOpen = false"
         class="min-h-screen flex bg-slate-50">

        <!-- Mobile Backdrop -->
        <div x-show="mobileMenuOpen"
             @click="mobileMenuOpen = false"
             style="display: none;"
             class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm lg:hidden"></div>

        <!-- ==================== SIDEBAR KHUSUS WORKSPACE RENBANG (HANYA 3 MENU UTAMA) ==================== -->
        <aside :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200 flex flex-col transition-transform duration-200 ease-in-out lg:static lg:translate-x-0 shrink-0">

            <!-- Brand Header -->
            <div class="h-16 px-5 flex items-center justify-between border-b border-slate-200">
                <a href="{{ route('renbang.monitoring.index') }}" class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-xl bg-slate-900 text-white flex items-center justify-center shrink-0 shadow-sm">
                        <svg class="w-5 h-5 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <div class="text-xs font-extrabold tracking-wide text-slate-900 uppercase truncate">RENBANG Center</div>
                        <div class="text-[10px] text-teal-700 font-semibold truncate">Management Workspace</div>
                    </div>
                </a>
                <button @click="mobileMenuOpen = false" type="button" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- 3 MENU UTAMA WORKSPACE RENBANG -->
            <nav class="flex-1 px-3 py-5 space-y-1.5 overflow-y-auto">
                <div class="px-3 pb-2 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                    Workspace Menu
                </div>

                @php
                    $isMonitoring = request()->routeIs('renbang.monitoring.*') || request()->routeIs('renbang.index');
                    $isPerencanaan = request()->routeIs('renbang.perencanaan.*') || request()->routeIs('renbang.roadmaps.*');
                    $isEvaluasi = request()->routeIs('renbang.evaluasi.*')
                        || request()->routeIs('renbang.datasets.*')
                        || request()->routeIs('renbang.analytics.*')
                        || request()->routeIs('renbang.dashboards.*')
                        || request()->routeIs('renbang.reports.*')
                        || request()->routeIs('renbang.templates.*');
                @endphp

                <!-- 1. MONITORING -->
                <a href="{{ route('renbang.monitoring.index') }}"
                   class="group flex items-center gap-3 px-3.5 py-3 rounded-xl text-sm transition {{ $isMonitoring ? 'bg-slate-900 text-white font-bold shadow-sm' : 'text-slate-700 hover:bg-slate-100 font-semibold' }}">
                    <svg class="w-5 h-5 shrink-0 {{ $isMonitoring ? 'text-teal-400' : 'text-slate-400 group-hover:text-slate-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <div class="min-w-0">
                        <div class="leading-tight">MONITORING</div>
                        <div class="text-[10px] font-normal {{ $isMonitoring ? 'text-slate-300' : 'text-slate-400' }}">Program, Kegiatan, Anggaran &amp; Data</div>
                    </div>
                </a>

                <!-- 2. PERENCANAAN -->
                <a href="{{ route('renbang.perencanaan.index') }}"
                   class="group flex items-center gap-3 px-3.5 py-3 rounded-xl text-sm transition {{ $isPerencanaan ? 'bg-slate-900 text-white font-bold shadow-sm' : 'text-slate-700 hover:bg-slate-100 font-semibold' }}">
                    <svg class="w-5 h-5 shrink-0 {{ $isPerencanaan ? 'text-teal-400' : 'text-slate-400 group-hover:text-slate-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <div class="min-w-0">
                        <div class="leading-tight">PERENCANAAN</div>
                        <div class="text-[10px] font-normal {{ $isPerencanaan ? 'text-slate-300' : 'text-slate-400' }}">Program, Anggaran &amp; Roadmap Studio</div>
                    </div>
                </a>

                <!-- 3. EVALUASI & LAPORAN -->
                <a href="{{ route('renbang.evaluasi.index') }}"
                   class="group flex items-center gap-3 px-3.5 py-3 rounded-xl text-sm transition {{ $isEvaluasi ? 'bg-slate-900 text-white font-bold shadow-sm' : 'text-slate-700 hover:bg-slate-100 font-semibold' }}">
                    <svg class="w-5 h-5 shrink-0 {{ $isEvaluasi ? 'text-teal-400' : 'text-slate-400 group-hover:text-slate-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <div class="min-w-0">
                        <div class="leading-tight">EVALUASI &amp; LAPORAN</div>
                        <div class="text-[10px] font-normal {{ $isEvaluasi ? 'text-slate-300' : 'text-slate-400' }}">Data, Analitik, Evaluasi &amp; Report Studio</div>
                    </div>
                </a>
            </nav>

            <!-- Compact User & Back to Main App -->
            <div class="p-3.5 border-t border-slate-200 bg-slate-50/70 space-y-2">
                <div class="px-2 py-1">
                    <div class="text-xs font-bold text-slate-900 truncate">{{ Auth::user()->name }}</div>
                    <div class="text-[10px] text-slate-500 truncate">{{ Auth::user()->roleNames() }}</div>
                </div>
                <a href="{{ route('dashboard') }}"
                   class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-xs font-semibold text-slate-700 transition">
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Kembali ke Aplikasi Utama</span>
                </a>
            </div>
        </aside>

        <!-- ==================== MAIN CONTENT AREA ==================== -->
        <div class="flex-1 flex flex-col min-w-0 min-h-screen">

            <!-- Workspace Topbar -->
            <header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-30 px-4 sm:px-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <!-- Mobile Sidebar Toggle -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" type="button"
                            class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 transition" title="Menu Workspace">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <!-- App Switcher Button (Akses Menu Aplikasi Utama tanpa 2 Sidebar Bersamaan) -->
                    <div class="relative">
                        <button @click="appSwitcherOpen = !appSwitcherOpen" type="button"
                                class="inline-flex items-center gap-2 px-2.5 py-1.5 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-xs font-semibold text-slate-700 transition"
                                title="Buka Navigasi Aplikasi Utama">
                            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                            <span class="hidden sm:inline">Menu Aplikasi</span>
                        </button>

                        <!-- App Switcher Dropdown / Drawer -->
                        <div x-show="appSwitcherOpen"
                             @click.outside="appSwitcherOpen = false"
                             style="display: none;"
                             class="absolute left-0 mt-2 w-72 rounded-2xl bg-white border border-slate-200 shadow-xl p-3 z-50">
                            <div class="px-2 pb-2 mb-2 border-b border-slate-100 flex items-center justify-between">
                                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Navigasi Aplikasi Utama</span>
                                <span class="text-[10px] font-semibold text-teal-700">Kwarda Jabar</span>
                            </div>
                            <div class="space-y-1 text-xs">
                                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg hover:bg-slate-100 text-slate-700 font-medium">
                                    <span class="w-2 h-2 rounded-full bg-slate-900"></span>
                                    <span>Dashboard Utama</span>
                                </a>
                                @can('dashboard.eksekutif.view')
                                    <a href="{{ route('eksekutif.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg hover:bg-slate-100 text-slate-700 font-medium">
                                        <span class="w-2 h-2 rounded-full bg-teal-600"></span>
                                        <span>Dashboard Eksekutif &amp; Peta</span>
                                    </a>
                                @endcan
                                @can('perencanaan.view')
                                    <a href="{{ route('perencanaan.dashboard') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg hover:bg-slate-100 text-slate-700 font-medium">
                                        <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                                        <span>Modul Perencanaan (Existing)</span>
                                    </a>
                                    <a href="{{ route('perencanaan.program.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg hover:bg-slate-100 text-slate-700 font-medium">
                                        <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                                        <span>Program &amp; Kegiatan (Existing)</span>
                                    </a>
                                @endcan
                                <a href="{{ route('monev.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg hover:bg-slate-100 text-slate-700 font-medium">
                                    <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                    <span>Laporan Realisasi &amp; Monev</span>
                                </a>
                                @if(auth()->user()->can('admin.ai-settings.manage') || auth()->user()->hasRole('admin'))
                                    <div class="pt-2 mt-2 border-t border-slate-100">
                                        <a href="{{ route('admin.ai-settings.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg bg-slate-50 hover:bg-teal-50 text-slate-800 font-semibold">
                                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                            <span>Pengaturan AI / LLM (Settings)</span>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Breadcrumb & Tagline -->
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5 text-xs font-bold text-slate-900 truncate">
                            <span>RENBANG Management Center</span>
                            @isset($breadcrumb)
                                <span class="text-slate-300">/</span>
                                <span class="text-teal-700 truncate">{{ $breadcrumb }}</span>
                            @endisset
                        </div>
                        <div class="hidden md:block text-[11px] text-slate-400 truncate">
                            Integrated Data Management, Analytics &amp; Strategic Reporting.
                        </div>
                    </div>
                </div>

                <!-- Right Actions -->
                <div class="flex items-center gap-3 shrink-0">
                    <span class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-teal-50 text-teal-800 border border-teal-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                        <span>AI Assistant Ready</span>
                    </span>
                    <div class="w-8 h-8 rounded-full bg-slate-900 text-white text-xs font-bold flex items-center justify-center">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                </div>
            </header>

            <!-- Flash Messages -->
            <div class="px-4 sm:px-6 lg:px-8 pt-4 max-w-7xl w-full mx-auto">
                @if(session('success'))
                    <div class="mb-4 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-semibold flex items-center justify-between gap-3">
                        <span>{{ session('success') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 font-bold">&times;</button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-900 text-xs font-semibold flex items-center justify-between gap-3">
                        <span>{{ session('error') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900 font-bold">&times;</button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-900 text-xs">
                        <div class="font-bold mb-1">Periksa kembali data yang dimasukkan:</div>
                        <ul class="list-disc pl-4 space-y-0.5">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <!-- Main Workspace Slot -->
            <main class="flex-1 px-4 sm:px-6 lg:px-8 pb-10 max-w-7xl w-full mx-auto">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
