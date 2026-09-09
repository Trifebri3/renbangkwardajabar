<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-bold text-xl text-gray-900 leading-tight">
                    Dashboard
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Sistem Perencanaan & Pengembangan (RENBANG) Kwarda Jawa Barat
                </p>
            </div>
            <div>
                <span class="inline-flex items-center px-2.5 py-1 rounded text-xs font-semibold bg-gray-100 text-gray-800 border border-gray-200">
                    Peran: {{ Auth::user()->roleNames() }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Welcome Card (Clean White with Dark Gray Border) -->
            <div class="bg-white rounded-xl p-6 border border-gray-200">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h1 class="text-lg font-bold text-gray-900">
                            Selamat Datang, {{ Auth::user()->name }}
                        </h1>
                        <p class="text-xs text-gray-600 mt-1 leading-relaxed max-w-2xl">
                            Anda masuk ke dalam sistem dengan hak akses <strong>{{ Auth::user()->roleNames() }}</strong>. Anda dapat mengelola dokumen perencanaan kerja tahunan/multitahun serta memantau progress per bidang melalui modul di bawah ini.
                        </p>
                    </div>
                    @can('perencanaan.view')
                        <div class="shrink-0">
                            <a href="{{ route('perencanaan.dashboard') }}"
                               class="inline-flex items-center px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white text-xs font-semibold rounded-lg transition">
                                Buka Matriks Perencanaan &rarr;
                            </a>
                        </div>
                    @endcan
                </div>
            </div>

            <!-- KPI Stats: Clean Minimal Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl p-4 border border-gray-200">
                    <div class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Periode Aktif</div>
                    <div class="text-lg font-bold text-gray-900 mt-1 truncate">{{ $stats['active_period_name'] }}</div>
                    <div class="text-[11px] text-gray-500 mt-1">{{ $stats['total_periode'] }} Total Periode</div>
                </div>

                <div class="bg-white rounded-xl p-4 border border-gray-200">
                    <div class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                        {{ $stats['is_global'] ? 'Bidang Kwarda' : 'Bidang Anda' }}
                    </div>
                    <div class="text-lg font-bold text-gray-900 mt-1">
                        @if($stats['is_global'])
                            {{ $stats['total_bidang'] }}
                        @else
                            {{ $stats['accessible_bidangs']->pluck('code')->filter()->join(', ') ?: ($stats['accessible_bidangs']->count() ?: '0') }}
                        @endif
                    </div>
                    <div class="text-[11px] text-gray-500 mt-1 truncate">
                        @if($stats['is_global'])
                            Unit Pelaksana Terdaftar
                        @else
                            {{ $stats['accessible_bidangs']->pluck('name')->join(', ') ?: 'Belum ditugaskan' }}
                        @endif
                    </div>
                </div>

                <div class="bg-white rounded-xl p-4 border border-gray-200">
                    <div class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                        {{ $stats['is_global'] ? 'Program Kerja' : 'Program Kerja Bidang' }}
                    </div>
                    <div class="text-lg font-bold text-gray-900 mt-1">{{ $stats['total_program'] }}</div>
                    <div class="text-[11px] text-gray-500 mt-1">
                        {{ $stats['is_global'] ? 'Semua Bidang' : 'Dokumen Bidang Anda' }}
                    </div>
                </div>

                <div class="bg-white rounded-xl p-4 border border-gray-200">
                    <div class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Pengguna Sistem</div>
                    <div class="text-lg font-bold text-gray-900 mt-1">{{ $stats['total_users'] }}</div>
                    <div class="text-[11px] text-gray-500 mt-1">{{ $stats['total_roles'] }} Peran (Role)</div>
                </div>
            </div>

            <!-- Section: Fitur Terinstruksikan -->
            <div class="space-y-4">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">
                    Modul Fitur
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Modul Perencanaan -->
                    @can('perencanaan.view')
                        <div class="bg-white rounded-xl p-5 border border-gray-200 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="font-bold text-sm text-gray-900">Modul Perencanaan</h4>
                                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-gray-100 text-gray-700 border border-gray-200">
                                        Aktif
                                    </span>
                                </div>
                                <p class="text-xs text-gray-600 leading-relaxed">
                                    Master perencanaan kerja tahunan/multitahun. Mencakup monitoring matriks progress, rincian kegiatan, usulan anggaran vs plafon NPHD, indikator output, dan outcome.
                                </p>
                            </div>
                            <div class="mt-4 pt-3 border-t border-gray-100 flex items-center space-x-2">
                                <a href="{{ route('perencanaan.dashboard') }}" class="px-3 py-1.5 bg-gray-900 hover:bg-gray-800 text-white text-xs font-semibold rounded-lg transition">
                                    Matriks Pengendalian
                                </a>
                                <a href="{{ route('perencanaan.program.index') }}" class="px-3 py-1.5 bg-white border border-gray-300 hover:bg-gray-50 text-gray-800 text-xs font-semibold rounded-lg transition">
                                    Program & Kegiatan
                                </a>
                            </div>
                        </div>
                    @endcan

                    <!-- Pengaturan Sistem (Role & User) -->
                    @if(auth()->user()->can('roles.manage') || auth()->user()->can('users.manage'))
                        <div class="bg-white rounded-xl p-5 border border-gray-200 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="font-bold text-sm text-gray-900">Pengaturan Sistem & Hak Akses</h4>
                                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-gray-100 text-gray-700 border border-gray-200">
                                        Administrator
                                    </span>
                                </div>
                                <p class="text-xs text-gray-600 leading-relaxed">
                                    Pembuatan role dengan nama bebas, konfigurasi checklist izin fitur sistem, serta penugasan peran kepada pengguna sistem.
                                </p>
                            </div>
                            <div class="mt-4 pt-3 border-t border-gray-100 flex items-center space-x-2">
                                @can('roles.manage')
                                    <a href="{{ route('admin.roles.index') }}" class="px-3 py-1.5 bg-gray-900 hover:bg-gray-800 text-white text-xs font-semibold rounded-lg transition">
                                        Kelola Role
                                    </a>
                                @endcan
                                @can('users.manage')
                                    <a href="{{ route('admin.users.index') }}" class="px-3 py-1.5 bg-white border border-gray-300 hover:bg-gray-50 text-gray-800 text-xs font-semibold rounded-lg transition">
                                        Kelola Pengguna
                                    </a>
                                @endcan
                            </div>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
