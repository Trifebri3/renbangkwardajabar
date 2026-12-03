@php
    $isPimpinanUser = auth()->user()->hasRole('pimpinan-kwarda')
        || auth()->user()->hasRole('pimpinan')
        || str_contains(strtolower(auth()->user()->roles->pluck('name')->implode(' ')), 'pimpinan');
@endphp
<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    class="fixed inset-y-0 left-0 z-50 w-64 bg-white text-gray-700 transition-transform duration-200 ease-in-out lg:static lg:translate-x-0 flex flex-col border-r border-gray-200 shadow-sm">

    <!-- Header / Logo -->
    <div class="h-16 flex items-center justify-between px-5 border-b border-gray-200 bg-white">
        <a href="{{ $isPimpinanUser ? route('eksekutif.index') : route('dashboard') }}" class="flex items-center space-x-3">
            <img src="{{ asset('logo.png') }}" alt="Logo Pramuka Jabar" class="h-8 w-auto">
            <div>
                <div class="text-xs font-black tracking-wider uppercase text-gray-900 leading-none">
                    RENBANG JABAR
                </div>
                <div class="text-[10px] text-gray-500 font-medium mt-0.5">
                    Kwarda Jawa Barat
                </div>
            </div>
        </a>

        <!-- Mobile Close Button -->
        <button @click="sidebarOpen = false" class="lg:hidden text-gray-500 hover:text-gray-800 p-1.5 rounded-md hover:bg-gray-100 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- User Info Box -->
    <div class="px-5 py-3.5 border-b border-gray-200 bg-gray-50/60">
        <div class="text-xs font-bold text-gray-900 truncate">{{ Auth::user()->name }}</div>
        <div class="text-[11px] text-gray-500 truncate">{{ Auth::user()->email }}</div>
        <div class="mt-1">
            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-semibold bg-gray-200 text-gray-800">
                {{ Auth::user()->roleNames() }}
            </span>
        </div>
    </div>

    @if(session()->has('impersonator_id'))
        <div class="px-5 py-3 bg-amber-100 border-b border-amber-300">
            <div class="flex items-center space-x-1.5">
                <span class="w-2 h-2 rounded-full bg-amber-600 animate-ping"></span>
                <span class="text-[10px] font-black uppercase text-amber-900 tracking-wider">Sesi Impersonasi</span>
            </div>
            <p class="text-[11px] text-amber-900 mt-1 leading-tight">
                Anda masuk sebagai akun bidang ini.
            </p>
            <form action="{{ route('admin.impersonate.leave') }}" method="POST" class="mt-2">
                @csrf
                <button type="submit" class="w-full py-1.5 px-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-lg transition text-center shadow-xs">
                    Kembali ke Admin
                </button>
            </form>
        </div>
    @endif

    <!-- Navigation Links -->
    <nav class="flex-1 px-3 py-4 space-y-5 overflow-y-auto text-xs font-medium">

        <!-- MENU UTAMA -->
        <div>
            <div class="px-3 text-[10px] font-bold uppercase text-gray-400 tracking-wider mb-1.5">
                Menu Utama
            </div>
            <div class="space-y-1">
                @if(!$isPimpinanUser)
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center px-3 py-2 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-gray-900 text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                @endif

                <!-- RENBANG MANAGEMENT CENTER (WORKSPACE KHUSUS) -->
                <a href="{{ route('renbang.monitoring.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-lg transition {{ request()->routeIs('renbang.*') ? 'bg-slate-900 text-white font-semibold' : 'bg-teal-50 text-teal-900 hover:bg-teal-100 font-semibold border border-teal-200' }}">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('renbang.*') ? 'text-teal-400' : 'text-teal-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <span>RENBANG Center</span>
                    </span>
                    <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase bg-teal-600 text-white">PRO</span>
                </a>

                <!-- NEW DASHBOARD (BARU) -->
                <div x-data="{ expanded: {{ request()->routeIs('new-dashboard*') ? 'true' : 'false' }} }" class="space-y-1">
                    <div class="flex items-center justify-between px-3 py-2 rounded-lg transition {{ request()->routeIs('new-dashboard*') ? 'bg-gray-900 text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}">
                        <a href="{{ route('new-dashboard') }}" class="flex items-center flex-1">
                            <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('new-dashboard*') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                            </svg>
                            <span>New Dashboard</span>
                        </a>
                        <div class="flex items-center space-x-1.5">
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase {{ request()->routeIs('new-dashboard*') ? 'bg-emerald-400 text-gray-950' : 'bg-emerald-500 text-white' }}">
                                BARU
                            </span>
                            <button @click.stop="expanded = !expanded" type="button" class="p-0.5 hover:opacity-75 focus:outline-none">
                                <svg class="w-3.5 h-3.5 transition-transform" :class="{ 'rotate-180': expanded }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Submenu: Perencanaan, Monitoring & Evaluasi Laporan -->
                    <div x-show="expanded" class="pl-7 pr-1 space-y-1 py-1" style="display: {{ request()->routeIs('new-dashboard*') ? 'block' : 'none' }};">
                        <a href="{{ route('new-dashboard', ['tab' => 'perencanaan']) }}"
                           class="flex items-center px-2.5 py-1.5 rounded-lg text-xs transition {{ request()->routeIs('new-dashboard*') && request('tab') === 'perencanaan' ? 'text-indigo-700 font-bold bg-indigo-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                            <span class="w-1.5 h-1.5 rounded-full mr-2 {{ request()->routeIs('new-dashboard*') && request('tab') === 'perencanaan' ? 'bg-indigo-600' : 'bg-gray-400' }}"></span>
                            <span>Perencanaan</span>
                        </a>
                        <a href="{{ route('new-dashboard', ['tab' => 'monitoring']) }}"
                           class="flex items-center px-2.5 py-1.5 rounded-lg text-xs transition {{ request()->routeIs('new-dashboard*') && (request('tab', 'monitoring') === 'monitoring' && request('tab') !== 'perencanaan' && request('tab') !== 'evaluasi') ? 'text-emerald-700 font-bold bg-emerald-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                            <span class="w-1.5 h-1.5 rounded-full mr-2 {{ request()->routeIs('new-dashboard*') && (request('tab', 'monitoring') === 'monitoring' && request('tab') !== 'perencanaan' && request('tab') !== 'evaluasi') ? 'bg-emerald-600' : 'bg-gray-400' }}"></span>
                            <span>Monitoring</span>
                        </a>
                        <a href="{{ route('new-dashboard', ['tab' => 'evaluasi']) }}"
                           class="flex items-center px-2.5 py-1.5 rounded-lg text-xs transition {{ request()->routeIs('new-dashboard*') && request('tab') === 'evaluasi' ? 'text-amber-700 font-bold bg-amber-50' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                            <span class="w-1.5 h-1.5 rounded-full mr-2 {{ request()->routeIs('new-dashboard*') && request('tab') === 'evaluasi' ? 'bg-amber-600' : 'bg-gray-400' }}"></span>
                            <span>Evaluasi Laporan</span>
                        </a>
                    </div>
                </div>

                @can('dashboard.eksekutif.view')
                    <a href="{{ route('eksekutif.index') }}"
                       class="flex items-center px-3 py-2 rounded-lg transition {{ request()->routeIs('eksekutif.*') ? 'bg-gray-900 text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('eksekutif.*') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                        </svg>
                        <span>{{ $isPimpinanUser ? 'Dashboard Eksekutif' : 'Dashboard Eksekutif & Peta' }}</span>
                    </a>
                @endcan
            </div>
        </div>

        <!-- MODUL PERENCANAAN -->
        @can('perencanaan.view')
            <div>
                <div class="px-3 text-[10px] font-bold uppercase text-gray-400 tracking-wider mb-1.5">
                    Modul Perencanaan
                </div>
                <div class="space-y-1">
                    <a href="{{ route('perencanaan.dashboard') }}"
                       class="flex items-center px-3 py-2 rounded-lg transition {{ request()->routeIs('perencanaan.dashboard') ? 'bg-gray-900 text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('perencanaan.dashboard') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span>Matriks Pengendalian</span>
                    </a>

                    <a href="{{ route('perencanaan.program.index') }}"
                       class="flex items-center px-3 py-2 rounded-lg transition {{ request()->routeIs('perencanaan.program.*') ? 'bg-gray-900 text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('perencanaan.program.*') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <span>Program & Kegiatan</span>
                    </a>

                    @can('perencanaan.rekap.view')
                        <a href="{{ route('perencanaan.rekap.index') }}"
                           class="flex items-center px-3 py-2 rounded-lg transition {{ request()->routeIs('perencanaan.rekap.*') ? 'bg-gray-900 text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}">
                            <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('perencanaan.rekap.*') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Rekap Perencanaan</span>
                        </a>
                    @endcan

                    @if(auth()->user()->can('perencanaan.periode.view') || auth()->user()->can('perencanaan.periode.manage'))
                        <a href="{{ route('perencanaan.periode.index') }}"
                           class="flex items-center px-3 py-2 rounded-lg transition {{ request()->routeIs('perencanaan.periode.*') ? 'bg-gray-900 text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}">
                            <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('perencanaan.periode.*') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span>Periode Perencanaan</span>
                        </a>
                    @endif

                    @if(auth()->user()->can('perencanaan.bidang.view') || auth()->user()->can('perencanaan.bidang.manage'))
                        <a href="{{ route('perencanaan.bidang.index') }}"
                           class="flex items-center px-3 py-2 rounded-lg transition {{ request()->routeIs('perencanaan.bidang.*') ? 'bg-gray-900 text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}">
                            <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('perencanaan.bidang.*') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span>Bidang</span>
                        </a>
                    @endif
                </div>
            </div>
        @endcan

        <!-- MODUL MONITORING & EVALUASI -->
        <div>
            <div class="px-3 text-[10px] font-bold uppercase text-gray-400 tracking-wider mb-1.5">
                Monitoring &amp; Evaluasi
            </div>
            <div class="space-y-1">
                <a href="{{ route('monev.index') }}"
                   class="flex items-center px-3 py-2 rounded-lg transition {{ request()->routeIs('monev.*') ? 'bg-gray-900 text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}">
                    <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('monev.*') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Laporan Realisasi &amp; Monev</span>
                </a>
            </div>
        </div>

        <!-- MANAJEMEN SISTEM -->
        @if(auth()->user()->can('roles.view') || auth()->user()->can('users.view') || auth()->user()->can('roles.manage') || auth()->user()->can('users.manage'))
            <div>
                <div class="px-3 text-[10px] font-bold uppercase text-gray-400 tracking-wider mb-1.5">
                    Pengaturan Sistem
                </div>
                <div class="space-y-1">
                    @if(auth()->user()->can('roles.view') || auth()->user()->can('roles.manage'))
                        <a href="{{ route('admin.roles.index') }}"
                           class="flex items-center px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.roles.*') ? 'bg-gray-900 text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}">
                            <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('admin.roles.*') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                            </svg>
                            <span>Role & Hak Akses</span>
                        </a>
                    @endif

                    @if(auth()->user()->can('users.view') || auth()->user()->can('users.manage'))
                        <a href="{{ route('admin.users.index') }}"
                           class="flex items-center px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.users.*') ? 'bg-gray-900 text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}">
                            <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('admin.users.*') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span>Pengguna</span>
                        </a>
                    @endif

                    @if(auth()->user()->can('admin.ai-settings.manage') || auth()->user()->hasRole('admin'))
                        <a href="{{ route('admin.ai-settings.index') }}"
                           class="flex items-center px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.ai-settings.*') ? 'bg-gray-900 text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}">
                            <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('admin.ai-settings.*') ? 'text-white' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            <span>Pengaturan AI / LLM</span>
                        </a>
                    @endif
                </div>
            </div>
        @endif

    </nav>

    <!-- Footer Profile & Logout -->
    <div class="p-3 border-t border-gray-200 bg-gray-50/50 space-y-1">
        <a href="{{ route('profile.edit') }}"
           class="flex items-center px-3 py-1.5 text-xs text-gray-700 hover:bg-gray-100 rounded-lg transition">
            <svg class="w-4 h-4 mr-2.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span>Pengaturan Akun</span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center px-3 py-1.5 text-xs text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition text-left">
                <svg class="w-4 h-4 mr-2.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>
