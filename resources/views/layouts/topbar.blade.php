<!-- Topbar Header: Clean White with Dark Gray Accents -->
<header class="bg-white border-b border-gray-200 sticky top-0 z-30">
    <div class="px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">

        <!-- Left: Mobile Toggle & Context -->
        <div class="flex items-center space-x-3">
            <button @click="sidebarOpen = !sidebarOpen"
                    class="lg:hidden p-2 rounded-lg text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <div class="text-xs font-semibold text-gray-700 hidden sm:block">
                Sistem Perencanaan & Pengembangan (RENBANG) Kwarda Jabar
            </div>
        </div>

        <!-- Right: Actions & User Dropdown -->
        <div class="flex items-center space-x-3">
            <div class="relative" x-data="{ userMenuOpen: false }" @click.outside="userMenuOpen = false">
                <button @click="userMenuOpen = !userMenuOpen"
                        class="flex items-center space-x-2 px-2 py-1.5 rounded-lg hover:bg-gray-100 transition">
                    <div class="w-7 h-7 rounded-full bg-gray-800 text-white font-bold text-xs flex items-center justify-center">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                    <div class="hidden sm:block text-left">
                        <div class="text-xs font-bold text-gray-900 leading-tight">{{ Auth::user()->name }}</div>
                        <div class="text-[10px] text-gray-500">{{ Auth::user()->roleNames() }}</div>
                    </div>
                    <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <!-- Dropdown -->
                <div x-show="userMenuOpen"
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="transform opacity-0 scale-95"
                     x-transition:enter-end="transform opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="transform opacity-100 scale-100"
                     x-transition:leave-end="transform opacity-0 scale-95"
                     class="absolute right-0 mt-2 w-52 rounded-xl shadow-lg bg-white border border-gray-200 py-1 z-50 divide-y divide-gray-100"
                     style="display: none;">
                    <div class="px-4 py-2.5">
                        <div class="text-xs font-bold text-gray-900">{{ Auth::user()->name }}</div>
                        <div class="text-[11px] text-gray-500 truncate">{{ Auth::user()->email }}</div>
                    </div>
                    <div class="py-1">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-xs text-gray-700 hover:bg-gray-50 font-medium">
                            Pengaturan Akun
                        </a>
                    </div>
                    <div class="py-1">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-xs text-gray-700 hover:bg-gray-50 font-medium">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</header>
