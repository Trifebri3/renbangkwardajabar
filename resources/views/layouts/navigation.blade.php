<nav x-data="{ open: false }" class="bg-white border-b border-slate-200 shadow-sm sticky top-0 z-40">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
                        <img src="{{ asset('logo.png') }}" alt="Logo Pramuka Jabar" class="h-10 w-auto">
                        <div class="hidden md:block text-left">
                            <div class="text-xs font-extrabold uppercase tracking-wider text-amber-800">RENBANG JABAR</div>
                            <div class="text-[11px] text-slate-500 font-medium leading-none">renbang.pramukajabar.id</div>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-8 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        <svg class="w-4 h-4 mr-1.5 inline-block text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    <x-nav-link :href="route('new-dashboard')" :active="request()->routeIs('new-dashboard*')">
                        <svg class="w-4 h-4 mr-1.5 inline-block text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                        </svg>
                        <span>{{ __('New Dashboard') }}</span>
                        <span class="ms-1.5 px-1.5 py-0.5 rounded text-[9px] font-black uppercase bg-emerald-500 text-white">BARU</span>
                    </x-nav-link>

                    @can('perencanaan.view')
                        <div class="inline-flex items-center" x-data="{ dropdownOpen: false }" @click.outside="dropdownOpen = false">
                            <button @click="dropdownOpen = !dropdownOpen" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out h-full {{ request()->routeIs('perencanaan.*') ? 'border-amber-600 text-amber-900 font-bold' : 'border-transparent text-slate-600 hover:text-slate-800 hover:border-slate-300' }}">
                                <svg class="w-4 h-4 mr-1.5 inline-block text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                </svg>
                                <span>{{ __('Modul Perencanaan') }}</span>
                                <svg class="ms-1 w-3.5 h-3.5 text-slate-400 transition" :class="{'rotate-180': dropdownOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div x-show="dropdownOpen" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute top-14 mt-1 w-56 rounded-xl shadow-lg bg-white ring-1 ring-black ring-opacity-5 py-1 z-50 divide-y divide-slate-100" style="display: none;">
                                <div class="py-1">
                                    <a href="{{ route('perencanaan.dashboard') }}" class="flex items-center px-4 py-2.5 text-xs text-slate-700 hover:bg-amber-50 hover:text-amber-900 transition font-medium">
                                        <svg class="w-4 h-4 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                        </svg>
                                        <div>
                                            <div class="font-bold">Dashboard Matriks</div>
                                            <div class="text-[10px] text-slate-400">Pengendalian & Progress Bidang</div>
                                        </div>
                                    </a>
                                    <a href="{{ route('perencanaan.program.index') }}" class="flex items-center px-4 py-2.5 text-xs text-slate-700 hover:bg-amber-50 hover:text-amber-900 transition font-medium">
                                        <svg class="w-4 h-4 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                        </svg>
                                        <div>
                                            <div class="font-bold">Program & Kegiatan</div>
                                            <div class="text-[10px] text-slate-400">Usulan Anggaran, Output, Outcome</div>
                                        </div>
                                    </a>
                                </div>
                                @can('perencanaan.periode.manage')
                                    <div class="py-1">
                                        <a href="{{ route('perencanaan.periode.index') }}" class="flex items-center px-4 py-2 text-xs text-slate-700 hover:bg-amber-50 hover:text-amber-900 transition">
                                            <svg class="w-4 h-4 mr-2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            <span>Periode Perencanaan</span>
                                        </a>
                                    </div>
                                @endcan
                                @can('perencanaan.bidang.manage')
                                    <div class="py-1">
                                        <a href="{{ route('perencanaan.bidang.index') }}" class="flex items-center px-4 py-2 text-xs text-slate-700 hover:bg-amber-50 hover:text-amber-900 transition">
                                            <svg class="w-4 h-4 mr-2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                            <span>Master Bidang Kwarda</span>
                                        </a>
                                    </div>
                                @endcan
                            </div>
                        </div>
                    @endcan

                    @can('renbang.view')
                        <x-nav-link :href="route('renbang.index')" :active="request()->routeIs('renbang.*')">
                            <svg class="w-4 h-4 mr-1.5 inline-block text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            {{ __('Modul Renbang') }}
                        </x-nav-link>
                    @endcan

                    @can('bidang.view')
                        <x-nav-link :href="route('bidang.index')" :active="request()->routeIs('bidang.*')">
                            <svg class="w-4 h-4 mr-1.5 inline-block text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                            {{ __('Modul Bidang') }}
                        </x-nav-link>
                    @endcan

                    @can('pimpinan.view')
                        <x-nav-link :href="route('pimpinan.index')" :active="request()->routeIs('pimpinan.*')">
                            <svg class="w-4 h-4 mr-1.5 inline-block text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            {{ __('Pimpinan') }}
                        </x-nav-link>
                    @endcan

                    @can('roles.manage')
                        <x-nav-link :href="route('admin.roles.index')" :active="request()->routeIs('admin.roles.*')">
                            <svg class="w-4 h-4 mr-1.5 inline-block text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                            </svg>
                            {{ __('Kelola Role') }}
                        </x-nav-link>
                    @endcan

                    @can('users.manage')
                        <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                            <svg class="w-4 h-4 mr-1.5 inline-block text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            {{ __('Pengguna') }}
                        </x-nav-link>
                    @endcan
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-slate-200 text-sm leading-4 font-medium rounded-xl text-slate-700 bg-slate-50 hover:bg-slate-100 hover:text-slate-900 focus:outline-none transition ease-in-out duration-150">
                            <div class="text-left me-2">
                                <div class="font-bold text-xs text-slate-800 leading-none">{{ Auth::user()->name }}</div>
                                <div class="mt-1">
                                    <span class="inline-block text-[10px] px-2 py-0.5 rounded-full font-bold bg-amber-100 text-amber-800 border border-amber-300/40">
                                        {{ Auth::user()->roleNames() }}
                                    </span>
                                </div>
                            </div>

                            <div class="ms-1 text-slate-400">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-2 border-b border-slate-100 text-xs text-slate-500">
                            Masuk sebagai <strong class="text-slate-700">{{ Auth::user()->email }}</strong>
                        </div>

                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profil Akun') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();"
                                    class="text-red-600 hover:text-red-800">
                                {{ __('Keluar (Log Out)') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-slate-50 border-t border-slate-200">
        <div class="pt-2 pb-3 space-y-1 px-2">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @can('perencanaan.view')
                <div class="pt-2 pb-1 border-t border-slate-200">
                    <div class="px-3 text-[11px] font-extrabold uppercase text-amber-800 tracking-wider">Modul Perencanaan</div>
                    <x-responsive-nav-link :href="route('perencanaan.dashboard')" :active="request()->routeIs('perencanaan.dashboard')">
                        {{ __('Matriks Pengendalian') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('perencanaan.program.index')" :active="request()->routeIs('perencanaan.program.*')">
                        {{ __('Program & Kegiatan') }}
                    </x-responsive-nav-link>
                    @can('perencanaan.periode.manage')
                        <x-responsive-nav-link :href="route('perencanaan.periode.index')" :active="request()->routeIs('perencanaan.periode.*')">
                            {{ __('Periode Perencanaan') }}
                        </x-responsive-nav-link>
                    @endcan
                    @can('perencanaan.bidang.manage')
                        <x-responsive-nav-link :href="route('perencanaan.bidang.index')" :active="request()->routeIs('perencanaan.bidang.*')">
                            {{ __('Master Bidang Kwarda') }}
                        </x-responsive-nav-link>
                    @endcan
                </div>
            @endcan

            @can('renbang.view')
                <x-responsive-nav-link :href="route('renbang.index')" :active="request()->routeIs('renbang.*')">
                    {{ __('Modul Renbang') }}
                </x-responsive-nav-link>
            @endcan

            @can('bidang.view')
                <x-responsive-nav-link :href="route('bidang.index')" :active="request()->routeIs('bidang.*')">
                    {{ __('Modul Bidang') }}
                </x-responsive-nav-link>
            @endcan

            @can('pimpinan.view')
                <x-responsive-nav-link :href="route('pimpinan.index')" :active="request()->routeIs('pimpinan.*')">
                    {{ __('Modul Pimpinan') }}
                </x-responsive-nav-link>
            @endcan

            @can('roles.manage')
                <x-responsive-nav-link :href="route('admin.roles.index')" :active="request()->routeIs('admin.roles.*')">
                    {{ __('Kelola Role & Hak Akses') }}
                </x-responsive-nav-link>
            @endcan

            @can('users.manage')
                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                    {{ __('Kelola Pengguna') }}
                </x-responsive-nav-link>
            @endcan
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-2 border-t border-slate-200 px-4">
            <div>
                <div class="font-bold text-sm text-slate-800">{{ Auth::user()->name }}</div>
                <div class="text-xs text-slate-500">{{ Auth::user()->email }}</div>
                <span class="inline-block mt-1 text-[10px] px-2 py-0.5 rounded-full font-bold bg-amber-100 text-amber-800">
                    {{ Auth::user()->roleNames() }}
                </span>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profil Akun') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();"
                            class="text-red-600">
                        {{ __('Keluar (Log Out)') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
