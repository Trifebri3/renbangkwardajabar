<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center space-x-3">
                <div>
                    <div class="flex items-center space-x-2.5">
                        <h2 class="font-black text-2xl text-gray-900 leading-tight tracking-tight">
                            NEW DASHBOARD
                        </h2>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-500 text-white shadow-sm animate-pulse">
                            BARU
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1 font-medium">
                        Sistem Terpadu: Menu Perencanaan, Monitoring, &amp; Evaluasi Laporan Kwarda Jawa Barat
                    </p>
                </div>
            </div>

            <!-- Export PDF & Filter Actions -->
            <div class="flex items-center space-x-2 shrink-0">
                <a href="{{ route('new-dashboard.export-pdf', array_merge(request()->query(), ['type' => $activeTab])) }}"
                   target="_blank"
                   class="inline-flex items-center px-4 py-2 bg-rose-700 hover:bg-rose-800 text-white text-xs font-bold rounded-xl shadow-sm transition duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Export PDF Laporan</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6" x-data="{
        currentTab: '{{ $activeTab }}',
        switchTab(tab) {
            this.currentTab = tab;
            const url = new URL(window.location);
            url.searchParams.set('tab', tab);
            window.history.replaceState({}, '', url);
        }
    }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- ================= GLOBAL FILTER CARD & PERIODE ================= -->
            <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
                <form method="GET" action="{{ route('new-dashboard') }}" class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <input type="hidden" name="tab" :value="currentTab">

                    <div class="flex flex-wrap items-center gap-3">
                        <!-- Filter Periode -->
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-wider text-gray-400 mb-1">Periode Perencanaan</label>
                            <select name="period_id" onchange="this.form.submit()" class="text-xs font-bold rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900 py-2 px-3 bg-gray-50 shadow-sm">
                                @foreach($periods as $p)
                                    <option value="{{ $p->id }}" {{ $activePeriod && $activePeriod->id === $p->id ? 'selected' : '' }}>
                                        {{ $p->name }} {{ $p->is_active ? '(Aktif)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Filter Bidang -->
                        @if(auth()->user()->canAccessAllBidangs())
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-wider text-gray-400 mb-1">Filter Bidang</label>
                                <select name="bidang_id" onchange="this.form.submit()" class="text-xs font-bold rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900 py-2 px-3 bg-gray-50 shadow-sm">
                                    <option value="">Semua Bidang Kwarda ({{ $accessibleBidangs->count() }})</option>
                                    @foreach($accessibleBidangs as $b)
                                        <option value="{{ $b->id }}" {{ $selectedBidangId == $b->id ? 'selected' : '' }}>
                                            {{ $b->code }} - {{ $b->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-wider text-gray-400 mb-1">Bidang Anda</label>
                                <div class="text-xs font-bold text-gray-800 bg-gray-100 py-2 px-3 rounded-xl border border-gray-200">
                                    {{ $accessibleBidangs->pluck('name')->join(', ') ?: 'Semua Bidang' }}
                                </div>
                            </div>
                        @endif

                        <!-- Filter Status -->
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-wider text-gray-400 mb-1">Status Laporan</label>
                            <select name="status" onchange="this.form.submit()" class="text-xs font-bold rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900 py-2 px-3 bg-gray-50 shadow-sm">
                                <option value="" {{ empty($filterStatus) ? 'selected' : '' }}>Semua Status</option>
                                <option value="sudah_lapor" {{ $filterStatus === 'sudah_lapor' ? 'selected' : '' }}>Sudah Lapor</option>
                                <option value="belum_lapor" {{ $filterStatus === 'belum_lapor' ? 'selected' : '' }}>Belum Lapor</option>
                                <option value="reguler" {{ $filterStatus === 'reguler' ? 'selected' : '' }}>Kegiatan Reguler</option>
                                <option value="situasional" {{ $filterStatus === 'situasional' ? 'selected' : '' }}>Kegiatan Situasional</option>
                            </select>
                        </div>
                    </div>

                    <!-- Search Input -->
                    <div class="flex items-center gap-2">
                        <div class="relative w-full sm:w-64">
                            <input type="text"
                                   name="search"
                                   value="{{ $search }}"
                                   placeholder="Cari kegiatan, program..."
                                   class="w-full text-xs rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900 py-2 pl-8 pr-3 bg-gray-50 shadow-sm">
                            <svg class="w-4 h-4 text-gray-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <button type="submit" class="px-3.5 py-2 bg-gray-900 text-white text-xs font-bold rounded-xl hover:bg-gray-800 transition">
                            Cari
                        </button>
                        @if($search || $filterStatus || $selectedBidangId)
                            <a href="{{ route('new-dashboard', ['period_id' => $selectedPeriodId, 'tab' => $activeTab]) }}"
                               class="px-2.5 py-2 text-xs font-semibold text-gray-500 hover:text-gray-900">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- ================= MENU UTAMA NEW DASHBOARD (3 PILIHAN TAB) ================= -->
            <div class="bg-white rounded-2xl p-2 border border-gray-200 shadow-sm">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-2">

                    <!-- MENU 1: PERENCANAAN -->
                    <button type="button"
                            @click="switchTab('perencanaan')"
                            :class="currentTab === 'perencanaan'
                                ? 'bg-gray-900 text-white shadow-sm'
                                : 'bg-gray-50 text-gray-600 hover:bg-gray-100 hover:text-gray-900'"
                            class="flex items-center justify-between p-3.5 rounded-xl transition duration-150 text-left cursor-pointer">
                        <div class="flex items-center space-x-3">
                            <div :class="currentTab === 'perencanaan' ? 'bg-white/10 text-indigo-400' : 'bg-gray-200 text-gray-700'"
                                 class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center space-x-1.5">
                                    <span class="text-xs font-black tracking-wide uppercase truncate">PERENCANAAN</span>
                                    <span :class="currentTab === 'perencanaan' ? 'bg-indigo-500 text-white' : 'bg-gray-300 text-gray-700'"
                                          class="px-1.5 py-0.5 rounded text-[9px] font-bold shrink-0">
                                        {{ $totalProgram }} Program
                                    </span>
                                </div>
                                <p :class="currentTab === 'perencanaan' ? 'text-gray-300' : 'text-gray-500'" class="text-[11px] mt-0.5 truncate">
                                    Rencana Program Kerja, Plafon NPHD &amp; Target
                                </p>
                            </div>
                        </div>
                        <div class="hidden lg:block shrink-0">
                            <span :class="currentTab === 'perencanaan' ? 'text-indigo-400' : 'text-gray-400'" class="text-xs font-bold">
                                &rarr;
                            </span>
                        </div>
                    </button>

                    <!-- MENU 2: MONITORING -->
                    <button type="button"
                            @click="switchTab('monitoring')"
                            :class="currentTab === 'monitoring'
                                ? 'bg-gray-900 text-white shadow-sm'
                                : 'bg-gray-50 text-gray-600 hover:bg-gray-100 hover:text-gray-900'"
                            class="flex items-center justify-between p-3.5 rounded-xl transition duration-150 text-left cursor-pointer">
                        <div class="flex items-center space-x-3">
                            <div :class="currentTab === 'monitoring' ? 'bg-white/10 text-emerald-400' : 'bg-gray-200 text-gray-700'"
                                 class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center space-x-1.5">
                                    <span class="text-xs font-black tracking-wide uppercase truncate">MONITORING</span>
                                    <span :class="currentTab === 'monitoring' ? 'bg-emerald-500 text-white' : 'bg-gray-300 text-gray-700'"
                                          class="px-1.5 py-0.5 rounded text-[9px] font-bold shrink-0">
                                        {{ $totalKegiatan }} Kegiatan
                                    </span>
                                </div>
                                <p :class="currentTab === 'monitoring' ? 'text-gray-300' : 'text-gray-500'" class="text-[11px] mt-0.5 truncate">
                                    Pemantauan Real-time &amp; Serapan Anggaran
                                </p>
                            </div>
                        </div>
                        <div class="hidden lg:block shrink-0">
                            <span :class="currentTab === 'monitoring' ? 'text-emerald-400' : 'text-gray-400'" class="text-xs font-bold">
                                &rarr;
                            </span>
                        </div>
                    </button>

                    <!-- MENU 3: EVALUASI LAPORAN -->
                    <button type="button"
                            @click="switchTab('evaluasi')"
                            :class="currentTab === 'evaluasi'
                                ? 'bg-gray-900 text-white shadow-sm'
                                : 'bg-gray-50 text-gray-600 hover:bg-gray-100 hover:text-gray-900'"
                            class="flex items-center justify-between p-3.5 rounded-xl transition duration-150 text-left cursor-pointer">
                        <div class="flex items-center space-x-3">
                            <div :class="currentTab === 'evaluasi' ? 'bg-white/10 text-amber-400' : 'bg-gray-200 text-gray-700'"
                                 class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center space-x-1.5">
                                    <span class="text-xs font-black tracking-wide uppercase truncate">EVALUASI LAPORAN</span>
                                    <span :class="currentTab === 'evaluasi' ? 'bg-amber-500 text-white' : 'bg-gray-300 text-gray-700'"
                                          class="px-1.5 py-0.5 rounded text-[9px] font-bold shrink-0">
                                        {{ $totalSudahLapor }} Laporan
                                    </span>
                                </div>
                                <p :class="currentTab === 'evaluasi' ? 'text-gray-300' : 'text-gray-500'" class="text-[11px] mt-0.5 truncate">
                                    Evaluasi Realisasi, Capaian &amp; Export PDF
                                </p>
                            </div>
                        </div>
                        <div class="hidden lg:block shrink-0">
                            <span :class="currentTab === 'evaluasi' ? 'text-amber-400' : 'text-gray-400'" class="text-xs font-bold">
                                &rarr;
                            </span>
                        </div>
                    </button>
                </div>
            </div>

            <!-- ================= KONTEN MENU 1: PERENCANAAN ================= -->
            <div x-show="currentTab === 'perencanaan'" @if($activeTab !== 'perencanaan') style="display: none;" @endif x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-6">

                <!-- 4 KPI Cards Perencanaan -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
                        <div class="text-[10px] font-black uppercase tracking-wider text-gray-400">Program &amp; Kegiatan Kerja</div>
                        <div class="text-2xl font-black text-gray-900 mt-1">
                            {{ $totalProgram }}
                            <span class="text-xs font-semibold text-gray-500">Program</span>
                        </div>
                        <div class="text-[11px] text-gray-500 mt-2 flex items-center justify-between">
                            <span>Total Kegiatan:</span>
                            <span class="font-bold text-gray-800">{{ $totalKegiatan }} ({{ $totalReguler }} Reg, {{ $totalSituasional }} Sit)</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
                        <div class="text-[10px] font-black uppercase tracking-wider text-gray-400">Total Usulan Anggaran</div>
                        <div class="text-xl font-black text-gray-900 mt-1 truncate">
                            Rp {{ number_format($totalAnggaranUsulan, 0, ',', '.') }}
                        </div>
                        <div class="text-[11px] text-gray-500 mt-2 flex items-center justify-between">
                            <span>Rata-rata/Kegiatan:</span>
                            <span class="font-bold text-gray-700">Rp {{ $totalKegiatan > 0 ? number_format($totalAnggaranUsulan / $totalKegiatan, 0, ',', '.') : 0 }}</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
                        <div class="text-[10px] font-black uppercase tracking-wider text-gray-400">Plafon Definitif NPHD</div>
                        <div class="text-xl font-black text-indigo-900 mt-1 truncate">
                            Rp {{ number_format($totalAnggaranNphd, 0, ',', '.') }}
                        </div>
                        <div class="text-[11px] mt-2 flex items-center justify-between">
                            <span class="text-gray-500">Selisih/Gap:</span>
                            <span class="font-bold {{ $totalSelisihAnggaran >= 0 ? 'text-amber-700' : 'text-emerald-700' }}">
                                Rp {{ number_format($totalSelisihAnggaran, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
                        <div class="text-[10px] font-black uppercase tracking-wider text-gray-400">Target Peserta &amp; Output</div>
                        <div class="text-2xl font-black text-gray-900 mt-1">
                            {{ number_format($totalTargetPeserta, 0, ',', '.') }}
                            <span class="text-xs font-semibold text-gray-500">Peserta</span>
                        </div>
                        <div class="text-[11px] text-gray-500 mt-2 flex items-center justify-between">
                            <span>Indikator Output:</span>
                            <span class="font-bold text-gray-800">{{ $totalOutputIndicators }} Indikator</span>
                        </div>
                    </div>
                </div>

                <!-- Banner Status Siklus Perencanaan & Fiksasi -->
                <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h4 class="text-xs font-black uppercase tracking-wider text-gray-800">
                            Status Tahapan Periode: {{ $activePeriod?->name ?? 'Perencanaan' }}
                        </h4>
                        <div class="flex flex-wrap items-center gap-2 mt-2">
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold {{ $isSubmissionPhaseActive ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-gray-100 text-gray-600' }}">
                                1. Pengusulan: {{ $isSubmissionPhaseActive ? 'DIBUKA' : 'DITUTUP' }}
                            </span>
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold {{ $isNphdPhaseActive ? 'bg-indigo-100 text-indigo-800 border border-indigo-300' : 'bg-gray-100 text-gray-600' }}">
                                2. Fiksasi NPHD: {{ $isNphdPhaseActive ? 'DIBUKA' : 'DITUTUP' }}
                            </span>
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold {{ $isTargetPhaseActive ? 'bg-purple-100 text-purple-800 border border-purple-300' : 'bg-gray-100 text-gray-600' }}">
                                3. Target Output: {{ $isTargetPhaseActive ? 'DIBUKA' : 'DITUTUP' }}
                            </span>
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold {{ $isMonevPhaseActive ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-amber-100 text-amber-800' }}">
                                4. Pelaporan Monev: {{ $isMonevPhaseActive ? 'DIBUKA' : 'DITUTUP' }}
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 shrink-0">
                        <a href="{{ route('perencanaan.dashboard') }}"
                           class="inline-flex items-center px-3.5 py-2 bg-gray-900 hover:bg-gray-800 text-white text-xs font-bold rounded-xl transition">
                            Matriks Pengendalian &rarr;
                        </a>
                        <a href="{{ route('new-dashboard.export-pdf', array_merge(request()->query(), ['type' => 'perencanaan'])) }}"
                           target="_blank"
                           class="inline-flex items-center px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl transition">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            Export PDF Perencanaan
                        </a>
                    </div>
                </div>

                <!-- Matriks Perencanaan per Bidang Pelaksana -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-gray-200 bg-gray-50/60 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider">
                                Rekapitulasi Alokasi Perencanaan per Bidang
                            </h3>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Perbandingan usulan anggaran dan plafon NPHD definitif yang dialokasikan ke masing-masing bidang.
                            </p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left">
                            <thead class="bg-gray-100/75 text-gray-600 font-bold border-b border-gray-200 uppercase tracking-wider text-[10px]">
                                <tr>
                                    <th class="py-3 px-4">Bidang</th>
                                    <th class="py-3 px-4 text-center">Program</th>
                                    <th class="py-3 px-4 text-center">Kegiatan</th>
                                    <th class="py-3 px-4 text-right">Usulan Anggaran</th>
                                    <th class="py-3 px-4 text-right">Alokasi NPHD</th>
                                    <th class="py-3 px-4 text-right">Selisih / Gap</th>
                                    <th class="py-3 px-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($bidangMatrix as $m)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="py-3 px-4 font-bold text-gray-900">
                                            <span class="inline-block px-2 py-0.5 text-[10px] font-black rounded bg-gray-200 text-gray-800 mr-1.5">
                                                {{ $m['bidang']->code }}
                                            </span>
                                            {{ $m['bidang']->name }}
                                        </td>
                                        <td class="py-3 px-4 text-center font-bold text-gray-800">{{ $m['programs_count'] }}</td>
                                        <td class="py-3 px-4 text-center font-bold text-gray-800">{{ $m['kegiatans_count'] }}</td>
                                        <td class="py-3 px-4 text-right font-semibold text-gray-800">Rp {{ number_format($m['rencana_anggaran'], 0, ',', '.') }}</td>
                                        <td class="py-3 px-4 text-right font-bold text-indigo-900">Rp {{ number_format($m['alokasi_nphd'], 0, ',', '.') }}</td>
                                        <td class="py-3 px-4 text-right font-bold {{ $m['selisih_anggaran'] >= 0 ? 'text-amber-700' : 'text-emerald-700' }}">
                                            Rp {{ number_format($m['selisih_anggaran'], 0, ',', '.') }}
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <a href="{{ route('perencanaan.program.index', ['bidang_id' => $m['bidang']->id]) }}"
                                               class="inline-flex items-center px-2.5 py-1 bg-gray-100 hover:bg-gray-200 text-gray-800 text-[11px] font-semibold rounded-lg transition">
                                                Kelola Program
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-6 text-center text-gray-500">Tidak ada bidang terdaftar.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tabel Dokumen Perencanaan (Program & Kegiatan) -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-gray-200 bg-gray-50/60 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider">
                                Daftar Program &amp; Kegiatan Terencana
                            </h3>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Menampilkan {{ $perencanaanKegiatans->count() }} kegiatan yang telah diusulkan dan direncanakan.
                            </p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left">
                            <thead class="bg-gray-100/75 text-gray-600 font-bold border-b border-gray-200 uppercase tracking-wider text-[10px]">
                                <tr>
                                    <th class="py-3 px-4 text-center w-12">No</th>
                                    <th class="py-3 px-4">Bidang &amp; Program Kerja</th>
                                    <th class="py-3 px-4">Nama Kegiatan</th>
                                    <th class="py-3 px-4">Waktu &amp; Wilayah</th>
                                    <th class="py-3 px-4 text-center">Target Peserta</th>
                                    <th class="py-3 px-4 text-right">Usulan Anggaran</th>
                                    <th class="py-3 px-4 text-right">Alokasi NPHD</th>
                                    <th class="py-3 px-4 text-center">Status NPHD</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($perencanaanKegiatans as $idx => $k)
                                    @php
                                        $usulan = (float) $k->anggaran_usulan;
                                        $nphd = (float) $k->anggaran_nphd;
                                    @endphp
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="py-3 px-4 text-center text-gray-500 font-semibold">{{ $idx + 1 }}</td>
                                        <td class="py-3 px-4">
                                            <div class="font-bold text-gray-900">{{ $k->program->bidang->name ?? '-' }}</div>
                                            <div class="text-[10px] text-gray-500 truncate max-w-xs">{{ $k->program->name ?? '-' }}</div>
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="font-bold text-gray-900">{{ $k->name }}</div>
                                            @if($k->is_situasional)
                                                <span class="inline-block px-1.5 py-0.5 rounded text-[9px] font-black bg-purple-100 text-purple-800 uppercase mt-0.5">
                                                    Situasional
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="text-gray-800 font-medium">{{ $k->bulan_pelaksanaan ?: ($k->rencana_pelaksanaan ?: '-') }}</div>
                                            <div class="text-[10px] text-gray-500">{{ $k->kabupaten_nama ?: ($k->tempat ?: '-') }}</div>
                                        </td>
                                        <td class="py-3 px-4 text-center font-bold text-gray-800">
                                            {{ number_format((int) $k->target_peserta, 0, ',', '.') }}
                                        </td>
                                        <td class="py-3 px-4 text-right font-bold text-gray-900">
                                            Rp {{ number_format($usulan, 0, ',', '.') }}
                                        </td>
                                        <td class="py-3 px-4 text-right font-bold text-indigo-900">
                                            Rp {{ number_format($nphd, 0, ',', '.') }}
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            @if($k->is_situasional)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-purple-100 text-purple-800 border border-purple-300">
                                                    Situasional
                                                </span>
                                            @elseif($nphd > 0)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800 border border-emerald-300">
                                                    Definitif
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-800 border border-amber-300">
                                                    Belum Input
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="py-8 text-center text-gray-500">
                                            Tidak ditemukan program &amp; kegiatan perencanaan pada filter ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- ================= KONTEN MENU 2: MONITORING ================= -->
            <div x-show="currentTab === 'monitoring'" @if($activeTab !== 'monitoring') style="display: none;" @endif x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-6">

                <!-- 4 KPI Cards Monitoring -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
                        <div class="text-[10px] font-black uppercase tracking-wider text-gray-400">Total Program &amp; Kegiatan</div>
                        <div class="text-2xl font-black text-gray-900 mt-1">
                            {{ $totalKegiatan }}
                            <span class="text-xs font-semibold text-gray-500">Kegiatan</span>
                        </div>
                        <div class="text-[11px] text-gray-500 mt-2 flex items-center justify-between">
                            <span>{{ $totalProgram }} Program Kerja</span>
                            <span class="font-bold text-gray-700">{{ $totalReguler }} Reguler &bull; {{ $totalSituasional }} Situasional</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
                        <div class="text-[10px] font-black uppercase tracking-wider text-gray-400">Alokasi Anggaran Terencana</div>
                        <div class="text-xl font-black text-gray-900 mt-1 truncate">
                            Rp {{ number_format($totalAnggaranUsulan, 0, ',', '.') }}
                        </div>
                        <div class="text-[11px] text-gray-500 mt-2 flex items-center justify-between">
                            <span>Definitif NPHD:</span>
                            <span class="font-bold text-emerald-700">Rp {{ number_format($totalAnggaranNphd, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
                        <div class="text-[10px] font-black uppercase tracking-wider text-gray-400">Realisasi Penyerapan Dana</div>
                        <div class="text-xl font-black text-emerald-800 mt-1 truncate">
                            Rp {{ number_format($totalRealisasiAnggaran, 0, ',', '.') }}
                        </div>
                        <div class="mt-2">
                            <div class="flex items-center justify-between text-[11px] mb-1">
                                <span class="text-gray-500">Serapan Usulan:</span>
                                <span class="font-black text-emerald-700">{{ $persentasePenyerapan }}%</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-1.5 overflow-hidden">
                                <div class="bg-emerald-600 h-1.5 rounded-full" style="width: {{ min(100, $persentasePenyerapan) }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
                        <div class="text-[10px] font-black uppercase tracking-wider text-gray-400">Target &amp; Capaian Peserta</div>
                        <div class="text-2xl font-black text-gray-900 mt-1">
                            {{ number_format($totalRealisasiPeserta, 0, ',', '.') }}
                            <span class="text-xs font-semibold text-gray-500">/ {{ number_format($totalTargetPeserta, 0, ',', '.') }}</span>
                        </div>
                        <div class="mt-2">
                            <div class="flex items-center justify-between text-[11px] mb-1">
                                <span class="text-gray-500">Capaian Peserta:</span>
                                <span class="font-black text-gray-800">{{ $persentasePeserta }}%</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-1.5 overflow-hidden">
                                <div class="bg-gray-800 h-1.5 rounded-full" style="width: {{ min(100, $persentasePeserta) }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Matriks Kepatuhan & Penyerapan per Bidang -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-gray-200 bg-gray-50/60 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div>
                            <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider">
                                Progres Pemantauan per Bidang Pelaksana
                            </h3>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Kepatuhan penyampaian laporan dan serapan anggaran per unit bidang Kwarda Jawa Barat.
                            </p>
                        </div>
                        <div>
                            <a href="{{ route('new-dashboard.export-pdf', array_merge(request()->query(), ['type' => 'monitoring'])) }}"
                               target="_blank"
                               class="inline-flex items-center px-3 py-1.5 bg-gray-900 hover:bg-gray-800 text-white text-xs font-bold rounded-lg transition">
                                <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                </svg>
                                Cetak PDF Monitoring
                            </a>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left">
                            <thead class="bg-gray-100/75 text-gray-600 font-bold border-b border-gray-200 uppercase tracking-wider text-[10px]">
                                <tr>
                                    <th class="py-3 px-4">Bidang</th>
                                    <th class="py-3 px-4 text-center">Kegiatan</th>
                                    <th class="py-3 px-4 text-center">Sudah Lapor</th>
                                    <th class="py-3 px-4 text-center">Belum Lapor</th>
                                    <th class="py-3 px-4">Progres Lapor</th>
                                    <th class="py-3 px-4 text-right">Rencana Anggaran</th>
                                    <th class="py-3 px-4 text-right">Realisasi Terserap</th>
                                    <th class="py-3 px-4 text-center">% Serap</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($bidangMatrix as $m)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="py-3 px-4 font-bold text-gray-900">
                                            <span class="inline-block px-2 py-0.5 text-[10px] font-black rounded bg-gray-200 text-gray-800 mr-1.5">
                                                {{ $m['bidang']->code }}
                                            </span>
                                            {{ $m['bidang']->name }}
                                        </td>
                                        <td class="py-3 px-4 text-center font-bold text-gray-800">{{ $m['kegiatans_count'] }}</td>
                                        <td class="py-3 px-4 text-center font-bold text-emerald-700">{{ $m['reported_count'] }}</td>
                                        <td class="py-3 px-4 text-center font-bold {{ $m['pending_count'] > 0 ? 'text-amber-700' : 'text-gray-400' }}">
                                            {{ $m['pending_count'] }}
                                        </td>
                                        <td class="py-3 px-4 min-w-[140px]">
                                            <div class="flex items-center space-x-2">
                                                <div class="flex-1 bg-gray-200 rounded-full h-2 overflow-hidden">
                                                    <div class="bg-emerald-600 h-2 rounded-full" style="width: {{ $m['progress_percent'] }}%"></div>
                                                </div>
                                                <span class="text-[11px] font-bold text-gray-700 shrink-0">{{ $m['progress_percent'] }}%</span>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4 text-right font-semibold text-gray-700">Rp {{ number_format($m['rencana_anggaran'], 0, ',', '.') }}</td>
                                        <td class="py-3 px-4 text-right font-bold text-emerald-800">Rp {{ number_format($m['realisasi_anggaran'], 0, ',', '.') }}</td>
                                        <td class="py-3 px-4 text-center">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $m['penyerapan_percent'] >= 80 ? 'bg-emerald-100 text-emerald-800' : ($m['penyerapan_percent'] > 0 ? 'bg-amber-100 text-amber-800' : 'bg-gray-100 text-gray-600') }}">
                                                {{ $m['penyerapan_percent'] }}%
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="py-6 text-center text-gray-500">Tidak ada data bidang.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tabel Detail Kegiatan Monitoring -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-gray-200 bg-gray-50/60 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider">
                                Daftar Kegiatan dalam Pemantauan (Monitoring)
                            </h3>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Menampilkan {{ $monitoringKegiatans->count() }} kegiatan terfilter pada periode ini.
                            </p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left">
                            <thead class="bg-gray-100/75 text-gray-600 font-bold border-b border-gray-200 uppercase tracking-wider text-[10px]">
                                <tr>
                                    <th class="py-3 px-4 text-center w-12">No</th>
                                    <th class="py-3 px-4">Bidang &amp; Program</th>
                                    <th class="py-3 px-4">Nama Kegiatan</th>
                                    <th class="py-3 px-4">Waktu &amp; Lokasi</th>
                                    <th class="py-3 px-4 text-center">Target Peserta</th>
                                    <th class="py-3 px-4 text-right">Anggaran Usulan</th>
                                    <th class="py-3 px-4 text-center">Status Monev</th>
                                    <th class="py-3 px-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($monitoringKegiatans as $idx => $k)
                                    @php
                                        $hasLapor = $k->laporan !== null;
                                    @endphp
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="py-3 px-4 text-center text-gray-500 font-semibold">{{ $idx + 1 }}</td>
                                        <td class="py-3 px-4">
                                            <div class="font-bold text-gray-900">{{ $k->program->bidang->name ?? '-' }}</div>
                                            <div class="text-[10px] text-gray-500 truncate max-w-xs">{{ $k->program->name ?? '-' }}</div>
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="font-bold text-gray-900">{{ $k->name }}</div>
                                            @if($k->is_situasional)
                                                <span class="inline-block px-1.5 py-0.5 rounded text-[9px] font-black bg-purple-100 text-purple-800 uppercase mt-0.5">
                                                    Situasional
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="text-gray-800 font-medium">{{ $k->bulan_pelaksanaan ?: ($k->rencana_pelaksanaan ?: '-') }}</div>
                                            <div class="text-[10px] text-gray-500">{{ $k->kabupaten_nama ?: ($k->tempat ?: '-') }}</div>
                                        </td>
                                        <td class="py-3 px-4 text-center font-bold text-gray-800">
                                            {{ number_format((int) $k->target_peserta, 0, ',', '.') }}
                                        </td>
                                        <td class="py-3 px-4 text-right font-bold text-gray-900">
                                            Rp {{ number_format((float) $k->anggaran_usulan, 0, ',', '.') }}
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            @if($hasLapor)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800 border border-emerald-300">
                                                    Terlaksana
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-800 border border-amber-300">
                                                    Menunggu Lapor
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4 text-center whitespace-nowrap">
                                            @if($hasLapor)
                                                <a href="{{ route('monev.kegiatan.show', $k) }}"
                                                   class="inline-flex items-center px-2.5 py-1 bg-gray-900 hover:bg-gray-800 text-white text-[11px] font-semibold rounded-lg transition">
                                                    Lihat Evaluasi
                                                </a>
                                            @else
                                                <a href="{{ route('monev.kegiatan.lapor', $k) }}"
                                                   class="inline-flex items-center px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-semibold rounded-lg transition">
                                                    Input Laporan
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="py-8 text-center text-gray-500">
                                            Tidak ditemukan kegiatan yang cocok dengan kriteria filter.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- ================= KONTEN MENU 3: EVALUASI LAPORAN ================= -->
            <div x-show="currentTab === 'evaluasi'" @if($activeTab !== 'evaluasi') style="display: none;" @endif x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-6">

                <!-- 4 KPI Cards Evaluasi Laporan -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
                        <div class="text-[10px] font-black uppercase tracking-wider text-gray-400">Tingkat Kepatuhan Lapor</div>
                        <div class="text-2xl font-black text-emerald-800 mt-1">
                            {{ $persentaseLapor }}%
                        </div>
                        <div class="text-[11px] text-gray-500 mt-2">
                            <strong>{{ $totalSudahLapor }}</strong> dari {{ $totalKegiatan }} Kegiatan Terlapor
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
                        <div class="text-[10px] font-black uppercase tracking-wider text-gray-400">Total Realisasi Dana Terlapor</div>
                        <div class="text-xl font-black text-gray-900 mt-1 truncate">
                            Rp {{ number_format($totalRealisasiAnggaran, 0, ',', '.') }}
                        </div>
                        <div class="text-[11px] text-gray-500 mt-2 flex items-center justify-between">
                            <span>Sisa / Efisiensi:</span>
                            <span class="font-bold {{ $totalSisaAnggaran >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                Rp {{ number_format($totalSisaAnggaran, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
                        <div class="text-[10px] font-black uppercase tracking-wider text-gray-400">Realisasi Peserta Riil</div>
                        <div class="text-2xl font-black text-gray-900 mt-1">
                            {{ number_format($totalRealisasiPeserta, 0, ',', '.') }}
                            <span class="text-xs font-semibold text-gray-500">Jiwa</span>
                        </div>
                        <div class="text-[11px] text-gray-500 mt-2">
                            Tercapai <strong>{{ $persentasePeserta }}%</strong> dari rencana awal
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="text-[10px] font-black uppercase tracking-wider text-gray-400">Ekspor Dokumen Evaluasi</div>
                            <div class="text-xs font-bold text-gray-800 mt-1">Format Resmi Kwarda Jabar</div>
                            <div class="text-[11px] text-gray-500 mt-1">Lengkap dengan analisis capaian &amp; kendala</div>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('new-dashboard.export-pdf', array_merge(request()->query(), ['type' => 'evaluasi'])) }}"
                               target="_blank"
                               class="w-full inline-flex items-center justify-center px-3 py-2 bg-rose-700 hover:bg-rose-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Export PDF Laporan Evaluasi
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Box Laporan Evaluasi Lengkap -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-gray-200 bg-gray-50/60 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider">
                                Laporan Realisasi &amp; Evaluasi Capaian Kegiatan
                            </h3>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Analisis capaian hasil, efisiensi dana, peserta, kendala pelaksanaan, serta rekomendasi tindak lanjut.
                            </p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('new-dashboard.export-pdf', array_merge(request()->query(), ['type' => 'evaluasi'])) }}"
                               target="_blank"
                               class="inline-flex items-center px-4 py-2 bg-rose-700 hover:bg-rose-800 text-white text-xs font-bold rounded-xl shadow-sm transition">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                </svg>
                                Cetak / Export PDF Dokumen
                            </a>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left">
                            <thead class="bg-gray-100/75 text-gray-600 font-bold border-b border-gray-200 uppercase tracking-wider text-[10px]">
                                <tr>
                                    <th class="py-3 px-4 text-center w-12">No</th>
                                    <th class="py-3 px-4">Bidang &amp; Kegiatan</th>
                                    <th class="py-3 px-4">Waktu &amp; Tempat Realisasi</th>
                                    <th class="py-3 px-4 text-right">Rencana vs Realisasi Anggaran</th>
                                    <th class="py-3 px-4 text-center">Target vs Realisasi Peserta</th>
                                    <th class="py-3 px-4">Capaian Hasil &amp; Evaluasi</th>
                                    <th class="py-3 px-4">Kendala &amp; Solusi</th>
                                    <th class="py-3 px-4 text-center">Dokumen</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($evaluasiKegiatans as $idx => $k)
                                    @php
                                        $lapor = $k->laporan;
                                        $rencanaAnggaran = (float) $k->anggaran_usulan;
                                        $realisasiAnggaran = (float) ($lapor?->realisasi_anggaran ?? 0);
                                        $serapPercent = $rencanaAnggaran > 0 ? round(($realisasiAnggaran / $rencanaAnggaran) * 100, 1) : 0;
                                        $targetPeserta = (int) $k->target_peserta;
                                        $realisasiPeserta = (int) ($lapor?->realisasi_peserta ?? 0);
                                        $pesertaPercent = $targetPeserta > 0 ? round(($realisasiPeserta / $targetPeserta) * 100, 1) : 0;
                                    @endphp
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="py-3.5 px-4 text-center font-bold text-gray-500 align-top">
                                            {{ $idx + 1 }}
                                        </td>
                                        <td class="py-3.5 px-4 align-top">
                                            <div class="text-[10px] font-black uppercase text-gray-400">
                                                {{ $k->program->bidang->name ?? '-' }}
                                            </div>
                                            <div class="font-bold text-gray-900 mt-0.5">
                                                {{ $k->name }}
                                            </div>
                                            <div class="text-[10px] text-gray-500 mt-0.5">
                                                Prog: {{ $k->program->name ?? '-' }}
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4 align-top">
                                            <div class="font-semibold text-gray-800">
                                                {{ $lapor->realisasi_waktu_deskripsi ?: ($k->bulan_pelaksanaan ?: '-') }}
                                            </div>
                                            <div class="text-[11px] text-gray-500 mt-0.5">
                                                {{ $lapor->realisasi_tempat ?: ($k->kabupaten_nama ?: $k->tempat) }}
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4 text-right align-top">
                                            <div class="font-bold text-emerald-800">
                                                Rp {{ number_format($realisasiAnggaran, 0, ',', '.') }}
                                            </div>
                                            <div class="text-[10px] text-gray-500">
                                                Rencana: Rp {{ number_format($rencanaAnggaran, 0, ',', '.') }}
                                            </div>
                                            <div class="mt-1">
                                                <span class="inline-block px-1.5 py-0.5 rounded text-[9px] font-extrabold {{ $serapPercent >= 90 ? 'bg-emerald-100 text-emerald-800' : ($serapPercent > 0 ? 'bg-amber-100 text-amber-800' : 'bg-gray-100 text-gray-600') }}">
                                                    {{ $serapPercent }}% Serap
                                                </span>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4 text-center align-top">
                                            <div class="font-bold text-gray-900">
                                                {{ number_format($realisasiPeserta, 0, ',', '.') }}
                                            </div>
                                            <div class="text-[10px] text-gray-500">
                                                Target: {{ number_format($targetPeserta, 0, ',', '.') }}
                                            </div>
                                            <div class="mt-1">
                                                <span class="inline-block px-1.5 py-0.5 rounded text-[9px] font-extrabold {{ $pesertaPercent >= 100 ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' }}">
                                                    {{ $pesertaPercent }}%
                                                </span>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4 align-top max-w-xs">
                                            <p class="text-gray-800 line-clamp-3 leading-relaxed">
                                                {{ $lapor->deskripsi_hasil ?: 'Belum ada catatan deskripsi hasil.' }}
                                            </p>
                                        </td>
                                        <td class="py-3.5 px-4 align-top max-w-xs">
                                            @if($lapor->kendala_hambatan)
                                                <div class="text-rose-900 bg-rose-50 p-2 rounded-lg border border-rose-200 mb-1 leading-snug">
                                                    <strong class="font-bold">Kendala:</strong> {{ $lapor->kendala_hambatan }}
                                                </div>
                                            @endif
                                            @if($lapor->solusi_tindak_lanjut)
                                                <div class="text-emerald-900 bg-emerald-50 p-2 rounded-lg border border-emerald-200 leading-snug">
                                                    <strong class="font-bold">Solusi:</strong> {{ $lapor->solusi_tindak_lanjut }}
                                                </div>
                                            @endif
                                            @if(! $lapor->kendala_hambatan && ! $lapor->solusi_tindak_lanjut)
                                                <span class="text-gray-400 italic">Tidak ada kendala berarti.</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-center align-top whitespace-nowrap">
                                            <div class="flex flex-col items-center space-y-1.5">
                                                <a href="{{ route('monev.kegiatan.show', $k) }}"
                                                   class="inline-flex items-center px-2 py-1 rounded bg-gray-900 hover:bg-gray-800 text-white text-[10px] font-bold transition">
                                                    Detail LPJ
                                                </a>
                                                @if($lapor->photos->isNotEmpty())
                                                    <span class="text-[10px] text-gray-500 font-semibold">
                                                        📷 {{ $lapor->photos->count() }} Foto
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="py-10 text-center text-gray-500">
                                            Belum ada laporan kegiatan yang tercatat pada filter ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Bagian Kegiatan yang Masih Belum Menyerahkan Laporan -->
                @if($belumLaporKegiatans->isNotEmpty())
                    <div class="bg-amber-50 rounded-2xl border border-amber-200 p-5 shadow-sm">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center space-x-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-ping"></span>
                                <h4 class="text-xs font-black uppercase tracking-wider text-amber-900">
                                    Daftar Kegiatan Belum Menyerahkan Laporan Realisasi ({{ $belumLaporKegiatans->count() }} Kegiatan)
                                </h4>
                            </div>
                            <span class="text-[11px] font-bold text-amber-800">
                                Harap segera melengkapi pelaporan monev
                            </span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                            @foreach($belumLaporKegiatans->take(6) as $bk)
                                <div class="bg-white p-3 rounded-xl border border-amber-200 flex items-center justify-between">
                                    <div class="min-w-0 pr-2">
                                        <div class="text-[10px] font-black text-amber-800 uppercase truncate">
                                            {{ $bk->program->bidang->name ?? '-' }}
                                        </div>
                                        <div class="text-xs font-bold text-gray-900 truncate">{{ $bk->name }}</div>
                                        <div class="text-[10px] text-gray-500">Rp {{ number_format((float) $bk->anggaran_usulan, 0, ',', '.') }}</div>
                                    </div>
                                    <a href="{{ route('monev.kegiatan.lapor', $bk) }}"
                                       class="px-2.5 py-1 bg-amber-600 hover:bg-amber-700 text-white font-bold text-[10px] rounded-lg shrink-0 transition">
                                        Lapor
                                    </a>
                                </div>
                            @endforeach
                        </div>
                        @if($belumLaporKegiatans->count() > 6)
                            <div class="mt-3 text-center">
                                <span class="text-xs text-amber-800 font-semibold">
                                    + {{ $belumLaporKegiatans->count() - 6 }} kegiatan lainnya belum dilaporkan.
                                </span>
                            </div>
                        @endif
                    </div>
                @endif

            </div>

        </div>
    </div>
</x-app-layout>
