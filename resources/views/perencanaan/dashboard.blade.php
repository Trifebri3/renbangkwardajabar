<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-black text-xl sm:text-2xl text-gray-900 tracking-tight leading-tight">
                    Ringkasan Perencanaan Per Bidang
                </h1>
                <p class="text-xs text-gray-500 mt-1">
                    Rekapitulasi usulan program kerja, rincian kegiatan, alokasi pagu NPHD, dan status fiksasi Kwarda Jawa Barat
                </p>
            </div>

            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('perencanaan.dashboard') }}" class="flex items-center gap-2">
                    <label for="period_id" class="text-xs font-bold text-gray-700">Periode:</label>
                    <select name="period_id" id="period_id" onchange="this.form.submit()"
                        class="text-xs font-bold rounded-xl border-gray-300 focus:border-gray-500 focus:ring-0 py-2 px-3 bg-white text-gray-900 shadow-sm">
                        @foreach($periods as $p)
                            <option value="{{ $p->id }}" {{ optional($selectedPeriod)->id == $p->id ? 'selected' : '' }}>
                                {{ $p->name }} ({{ $p->start_year }}-{{ $p->end_year }}) {{ $p->is_active ? '(Aktif)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </form>

                @can('perencanaan.program.create')
                    <a href="{{ route('perencanaan.program.create') }}"
                        class="inline-flex items-center justify-center px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white text-xs font-bold rounded-xl transition shadow-sm">
                        <span class="text-sm font-bold mr-1.5">+</span> Tambah Program
                    </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-bold flex items-center justify-between shadow-sm">
                    <span>{{ session('success') }}</span>
                    <button type="button" @click="$el.parentElement.remove()" class="text-emerald-500 hover:text-emerald-900 font-black ml-4">&times;</button>
                </div>
            @endif

            <!-- ================= BANNER FASE AKTIF (NPHD & TARGET) ================= -->
            @if($isNphdPhaseActive)
                <div class="p-4 sm:p-5 rounded-3xl bg-gradient-to-r from-amber-500 via-amber-600 to-amber-700 text-white shadow-lg border border-amber-400">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <div class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-white/20 text-white backdrop-blur-sm">
                                Fase Aktif: Wajib Update Pagu NPHD
                            </div>
                            <h2 class="text-lg font-black text-white mt-1.5">
                                Penyesuaian Anggaran Definitif NPHD Sedang Berjalan
                            </h2>
                            <p class="text-xs text-amber-100 mt-1 max-w-2xl">
                                Seluruh bidang pelaksana wajib memutakhirkan nominal alokasi NPHD pada setiap kegiatan non-situasional sesuai pagu definitif.
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <div class="bg-white/10 backdrop-blur-sm rounded-2xl px-4 py-2 border border-white/20 text-center">
                                <div class="text-[10px] font-bold text-amber-200 uppercase tracking-wider">Perlu Update</div>
                                <div class="text-xl font-black text-white">{{ $nphdStats['perlu_update'] }} <span class="text-xs font-normal">Kegiatan</span></div>
                            </div>
                            <div class="bg-white/10 backdrop-blur-sm rounded-2xl px-4 py-2 border border-white/20 text-center">
                                <div class="text-[10px] font-bold text-emerald-200 uppercase tracking-wider">Terfiksasi</div>
                                <div class="text-xl font-black text-white">{{ $nphdStats['terisi'] }} <span class="text-xs font-normal">Kegiatan</span></div>
                            </div>
                            <a href="{{ route('perencanaan.program.index', ['filter_nphd' => 'need_update', 'period_id' => optional($selectedPeriod)->id]) }}"
                               class="inline-flex items-center px-4 py-2.5 bg-white text-amber-900 hover:bg-amber-50 text-xs font-black rounded-xl transition shadow-md whitespace-nowrap">
                                Update NPHD Sekarang &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            @if($isTargetPhaseActive)
                <div class="p-4 sm:p-5 rounded-3xl bg-gradient-to-r from-sky-600 via-blue-600 to-indigo-700 text-white shadow-lg border border-sky-400">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <div class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-white/20 text-white backdrop-blur-sm">
                                Fase Aktif: Wajib Pengisian Target Capaian
                            </div>
                            <h2 class="text-lg font-black text-white mt-1.5">
                                Fiksasi Target Output &amp; Sasaran Peserta Diwajibkan
                            </h2>
                            <p class="text-xs text-sky-100 mt-1 max-w-2xl">
                                Seluruh kegiatan wajib melengkapi indikator output kuantitatif, satuan, target volume, serta sasaran peserta yang terukur.
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <div class="bg-white/10 backdrop-blur-sm rounded-2xl px-4 py-2 border border-white/20 text-center">
                                <div class="text-[10px] font-bold text-sky-200 uppercase tracking-wider">Perlu Target</div>
                                <div class="text-xl font-black text-white">{{ $targetStats['perlu_update'] }} <span class="text-xs font-normal">Kegiatan</span></div>
                            </div>
                            <div class="bg-white/10 backdrop-blur-sm rounded-2xl px-4 py-2 border border-white/20 text-center">
                                <div class="text-[10px] font-bold text-emerald-200 uppercase tracking-wider">Lengkap</div>
                                <div class="text-xl font-black text-white">{{ $targetStats['lengkap'] }} <span class="text-xs font-normal">Kegiatan</span></div>
                            </div>
                            <a href="{{ route('perencanaan.program.index', ['filter_target' => 'need_update', 'period_id' => optional($selectedPeriod)->id]) }}"
                               class="inline-flex items-center px-4 py-2.5 bg-white text-blue-900 hover:bg-blue-50 text-xs font-black rounded-xl transition shadow-md whitespace-nowrap">
                                Lengkapi Target &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <!-- ================= 1. KARTU STATISTIK MEMBULAT & BERWARNA ================= -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Card 1: Total Program & Kegiatan -->
                <div class="bg-white rounded-3xl p-5 border border-gray-200 shadow-sm hover:shadow-md transition flex flex-col justify-between relative overflow-hidden">
                    <div class="absolute -top-6 -right-6 w-24 h-24 bg-indigo-50 rounded-full pointer-events-none"></div>
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-black text-gray-500 uppercase tracking-wider">Volume Perencanaan</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black bg-indigo-50 text-indigo-700 border border-indigo-200">
                                {{ $summary['total_bidang'] }} Bidang
                            </span>
                        </div>
                        <div class="mt-3 flex items-baseline gap-2">
                            <span class="text-3xl font-black text-gray-900 leading-none">
                                {{ number_format($summary['total_program']) }}
                            </span>
                            <span class="text-xs font-bold text-gray-500">Program</span>
                            <span class="text-gray-300 font-bold">&bull;</span>
                            <span class="text-xl font-extrabold text-indigo-600 leading-none">
                                {{ number_format($summary['total_kegiatan']) }}
                            </span>
                            <span class="text-xs font-bold text-gray-500">Kegiatan</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-[11px] text-gray-500">
                        <span>Status Usulan Aktif</span>
                        <span class="font-bold text-gray-800">{{ $statusStats['disetujui'] }} Disetujui</span>
                    </div>
                </div>

                <!-- Card 2: Total Anggaran Usulan -->
                <div class="bg-white rounded-3xl p-5 border border-gray-200 shadow-sm hover:shadow-md transition flex flex-col justify-between relative overflow-hidden">
                    <div class="absolute -top-6 -right-6 w-24 h-24 bg-blue-50 rounded-full pointer-events-none"></div>
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-black text-gray-500 uppercase tracking-wider">Total Usulan Riil</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black bg-blue-50 text-blue-700 border border-blue-200">
                                Belanja Bidang
                            </span>
                        </div>
                        <div class="mt-3 text-2xl lg:text-3xl font-black text-gray-900 leading-tight">
                            Rp {{ number_format($summary['total_usulan'], 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-[11px] text-gray-500">
                        <span>Kebutuhan Riil Pelaksanaan</span>
                        <span class="font-bold text-blue-700">100% Usulan</span>
                    </div>
                </div>

                <!-- Card 3: Plafon Bantuan NPHD -->
                <div class="bg-white rounded-3xl p-5 border border-gray-200 shadow-sm hover:shadow-md transition flex flex-col justify-between relative overflow-hidden">
                    <div class="absolute -top-6 -right-6 w-24 h-24 bg-emerald-50 rounded-full pointer-events-none"></div>
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-black text-gray-500 uppercase tracking-wider">Alokasi Hibah NPHD</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800 border border-emerald-300">
                                {{ $persenNphd }}% Tercover
                            </span>
                        </div>
                        <div class="mt-3 text-2xl lg:text-3xl font-black text-emerald-700 leading-tight">
                            Rp {{ number_format($summary['total_nphd'], 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-gray-100">
                        <div class="w-full bg-gray-100 rounded-full h-2 overflow-hidden">
                            <div class="bg-emerald-500 h-2 rounded-full transition-all duration-500" style="width: {{ min(100, $persenNphd) }}%"></div>
                        </div>
                        <div class="flex justify-between text-[10px] text-gray-500 font-bold mt-1">
                            <span>Dukungan Pemprov Jabar</span>
                            <span>{{ $persenNphd }}%</span>
                        </div>
                    </div>
                </div>

                <!-- Card 4: Total Selisih Anggaran -->
                <div class="bg-white rounded-3xl p-5 border border-gray-200 shadow-sm hover:shadow-md transition flex flex-col justify-between relative overflow-hidden">
                    <div class="absolute -top-6 -right-6 w-24 h-24 bg-amber-50 rounded-full pointer-events-none"></div>
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-black text-gray-500 uppercase tracking-wider">Selisih Non-NPHD</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-800 border border-amber-300">
                                {{ $persenSelisih }}% Swadaya
                            </span>
                        </div>
                        <div class="mt-3 text-2xl lg:text-3xl font-black text-amber-700 leading-tight">
                            Rp {{ number_format($summary['total_selisih'], 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-[11px] text-gray-500">
                        <span>Sumber: Swakelola &amp; Sponsor</span>
                        <span class="font-bold text-amber-700">Mandiri</span>
                    </div>
                </div>
            </div>

            <!-- ================= 2. PANEL STATISTIK MEMBULAT & ANALITIK (EASY & PLEASANT TO UNDERSTAND) ================= -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                <!-- Donut Chart 1: Komposisi Anggaran & Sumber Dana (lg:col-span-6) -->
                <div class="lg:col-span-6 bg-white rounded-3xl p-5 sm:p-6 border border-gray-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                            <div>
                                <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider">
                                    Proporsi Sumber Pendanaan
                                </h3>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    Perbandingan porsi bantuan dana hibah NPHD vs kebutuhan swadaya/sponsor.
                                </p>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-emerald-50 text-emerald-800 border border-emerald-200">
                                {{ $persenNphd }}% NPHD
                            </span>
                        </div>

                        <!-- Doughnut Chart & Detail Metrik -->
                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-12 gap-5 items-center">
                            <!-- Sisi Kiri: Doughnut Chart Membulat -->
                            <div class="sm:col-span-5 flex flex-col items-center justify-center">
                                <div class="relative w-40 h-40">
                                    <canvas id="budgetDoughnutChart"></canvas>
                                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                        <span class="text-2xl font-black text-gray-900 leading-none">
                                            {{ $persenNphd }}%
                                        </span>
                                        <span class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider mt-1">
                                            NPHD
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Sisi Kanan: Indikator Bulat Berwarna -->
                            <div class="sm:col-span-7 space-y-2.5">
                                <!-- Bantuan NPHD -->
                                <div class="p-3 rounded-2xl bg-emerald-50/80 border border-emerald-200 flex items-center justify-between">
                                    <div class="flex items-center space-x-2.5">
                                        <div class="w-3.5 h-3.5 rounded-full bg-emerald-500 flex-shrink-0"></div>
                                        <div>
                                            <div class="text-[11px] font-black text-emerald-950">Bantuan Hibah NPHD</div>
                                            <div class="text-xs font-extrabold text-emerald-700">
                                                Rp {{ number_format($summary['total_nphd'], 0, ',', '.') }}
                                            </div>
                                        </div>
                                    </div>
                                    <span class="text-xs font-black text-emerald-800 bg-white px-2.5 py-1 rounded-full shadow-sm">
                                        {{ $persenNphd }}%
                                    </span>
                                </div>

                                <!-- Selisih Swadaya -->
                                <div class="p-3 rounded-2xl bg-amber-50/80 border border-amber-200 flex items-center justify-between">
                                    <div class="flex items-center space-x-2.5">
                                        <div class="w-3.5 h-3.5 rounded-full bg-amber-500 flex-shrink-0"></div>
                                        <div>
                                            <div class="text-[11px] font-black text-amber-950">Swadaya, Sponsor &amp; Kas</div>
                                            <div class="text-xs font-extrabold text-amber-700">
                                                Rp {{ number_format($summary['total_selisih'], 0, ',', '.') }}
                                            </div>
                                        </div>
                                    </div>
                                    <span class="text-xs font-black text-amber-800 bg-white px-2.5 py-1 rounded-full shadow-sm">
                                        {{ $persenSelisih }}%
                                    </span>
                                </div>

                                <!-- Total Usulan -->
                                <div class="p-3 rounded-2xl bg-gray-50 border border-gray-200 flex items-center justify-between">
                                    <div class="flex items-center space-x-2.5">
                                        <div class="w-3.5 h-3.5 rounded-full bg-gray-900 flex-shrink-0"></div>
                                        <div>
                                            <div class="text-[11px] font-black text-gray-900">Total Kebutuhan Belanja</div>
                                            <div class="text-xs font-bold text-gray-700">
                                                Rp {{ number_format($summary['total_usulan'], 0, ',', '.') }}
                                            </div>
                                        </div>
                                    </div>
                                    <span class="text-xs font-black text-gray-900 bg-white px-2.5 py-1 rounded-full shadow-sm">
                                        100%
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Donut Chart 2: Kesiapan Data Perencanaan & Status Fiksasi (lg:col-span-6) -->
                <div class="lg:col-span-6 bg-white rounded-3xl p-5 sm:p-6 border border-gray-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                            <div>
                                <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider">
                                    Kesiapan &amp; Fiksasi Rincian Kegiatan
                                </h3>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    Monitoring kepatuhan pemutakhiran NPHD, target output, dan jenis kegiatan.
                                </p>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-indigo-50 text-indigo-800 border border-indigo-200">
                                {{ $summary['total_kegiatan'] }} Kegiatan
                            </span>
                        </div>

                        <!-- Doughnut Chart & Detail Metrik -->
                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-12 gap-5 items-center">
                            <!-- Sisi Kiri: Doughnut Chart Membulat -->
                            <div class="sm:col-span-5 flex flex-col items-center justify-center">
                                <div class="relative w-40 h-40">
                                    <canvas id="readinessDoughnutChart"></canvas>
                                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                        <span class="text-2xl font-black text-gray-900 leading-none">
                                            {{ $summary['total_kegiatan'] }}
                                        </span>
                                        <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wider mt-1">
                                            Kegiatan
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Sisi Kanan: Indikator Bulat Berwarna -->
                            <div class="sm:col-span-7 grid grid-cols-2 gap-2.5">
                                <!-- NPHD Terfiksasi (Hijau) -->
                                <div class="p-2.5 rounded-2xl bg-emerald-50/80 border border-emerald-200 flex flex-col justify-between">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-2.5 h-2.5 rounded-full bg-emerald-500 flex-shrink-0"></div>
                                        <span class="text-[10px] font-black text-emerald-950">NPHD Terisi</span>
                                    </div>
                                    <div class="text-lg font-black text-emerald-700 mt-1">
                                        {{ $nphdStats['terisi'] }}
                                        <span class="text-[10px] font-normal text-gray-500">Kegiatan</span>
                                    </div>
                                </div>

                                <!-- Wajib Update NPHD (Kuning/Amber) -->
                                <div class="p-2.5 rounded-2xl bg-amber-50/80 border border-amber-200 flex flex-col justify-between">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-2.5 h-2.5 rounded-full bg-amber-500 flex-shrink-0"></div>
                                        <span class="text-[10px] font-black text-amber-950">Perlu NPHD</span>
                                    </div>
                                    <div class="text-lg font-black text-amber-700 mt-1">
                                        {{ $nphdStats['perlu_update'] }}
                                        <span class="text-[10px] font-normal text-gray-500">Kegiatan</span>
                                    </div>
                                </div>

                                <!-- Target Lengkap (Biru) -->
                                <div class="p-2.5 rounded-2xl bg-sky-50/80 border border-sky-200 flex flex-col justify-between">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-2.5 h-2.5 rounded-full bg-sky-500 flex-shrink-0"></div>
                                        <span class="text-[10px] font-black text-sky-950">Target Lengkap</span>
                                    </div>
                                    <div class="text-lg font-black text-sky-700 mt-1">
                                        {{ $targetStats['lengkap'] }}
                                        <span class="text-[10px] font-normal text-gray-500">Kegiatan</span>
                                    </div>
                                </div>

                                <!-- Situasional (Ungu) -->
                                <div class="p-2.5 rounded-2xl bg-purple-50/80 border border-purple-200 flex flex-col justify-between">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-2.5 h-2.5 rounded-full bg-purple-500 flex-shrink-0"></div>
                                        <span class="text-[10px] font-black text-purple-950">Situasional</span>
                                    </div>
                                    <div class="text-lg font-black text-purple-700 mt-1">
                                        {{ $nphdStats['situasional'] }}
                                        <span class="text-[10px] font-normal text-gray-500">Kegiatan</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- ================= 3. GRAFIK KOMPARASI ALOKASI BIDANG (HORIZONTAL BAR) ================= -->
            @if(count($bidangChartData) > 0)
                <div class="bg-white rounded-3xl p-5 sm:p-6 border border-gray-200 shadow-sm">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-4 border-b border-gray-100 gap-2">
                        <div>
                            <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider">
                                Komparasi Anggaran Antar Bidang Pelaksana
                            </h3>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Visualisasi perbandingan usulan belanja riil dan alokasi pagu NPHD yang dialokasikan per bidang kerja.
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-gray-100 text-gray-800">
                                {{ count($bidangChartData) }} Bidang Aktif
                            </span>
                        </div>
                    </div>

                    <div class="mt-4" style="position: relative; height: 260px; width: 100%;">
                        <canvas id="bidangComparisonChart"></canvas>
                    </div>
                </div>
            @endif

            <!-- ================= 4. TABEL RINGKASAN BIDANG: JELAS, TEGAS, BERWARNA ================= -->
            <div class="bg-white rounded-3xl border border-gray-200 overflow-hidden shadow-sm">
                <div class="p-5 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-gray-50/50">
                    <div>
                        <h2 class="text-sm font-black text-gray-900 uppercase tracking-wider">
                            Data Perencanaan Bidang Pelaksana
                        </h2>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Pilih tombol "Buka Program" untuk meninjau atau melengkapi rincian kegiatan dan status fiksasi bidang terkait.
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('perencanaan.program.index', ['period_id' => optional($selectedPeriod)->id]) }}"
                           class="inline-flex items-center px-3.5 py-2 text-xs font-bold text-gray-900 bg-white hover:bg-gray-100 rounded-xl border border-gray-300 transition shadow-sm">
                            Lihat Semua Program &rarr;
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-gray-700 border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-gray-800 font-black border-b border-gray-300 text-[11px] uppercase tracking-wider">
                                <th class="py-3.5 px-3 w-10 text-center border-r border-gray-200">No</th>
                                <th class="py-3.5 px-4 border-r border-gray-200">Nama Bidang Pelaksana</th>
                                <th class="py-3.5 px-3 text-center border-r border-gray-200">Program</th>
                                <th class="py-3.5 px-3 text-center border-r border-gray-200">Kegiatan</th>
                                <th class="py-3.5 px-3 text-right border-r border-gray-200">Anggaran Usulan</th>
                                <th class="py-3.5 px-3 text-right border-r border-gray-200">Bantuan NPHD</th>
                                <th class="py-3.5 px-3 text-right border-r border-gray-200">Selisih</th>
                                <th class="py-3.5 px-3 text-center border-r border-gray-200">Status Progres</th>
                                <th class="py-3.5 px-3 text-center w-36">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($bidangMatrix as $index => $item)
                                @php
                                    $b = $item['bidang'];
                                    $m = $item['metrics'];
                                    $needsNphd = $item['needs_nphd'] ?? 0;
                                    $needsTarget = $item['needs_target'] ?? 0;
                                    $hasProg = $m['total_program'] > 0;
                                    $hasKeg = $m['total_kegiatan'] > 0;
                                @endphp
                                <tr class="hover:bg-gray-50/80 transition">
                                    <td class="py-4 px-3 text-center text-gray-400 font-bold border-r border-gray-200">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="py-4 px-4 border-r border-gray-200">
                                        <div class="font-black text-gray-900 text-sm">{{ $b->name }}</div>
                                        @if($b->code)
                                            <div class="text-[10px] text-gray-500 font-mono mt-0.5">Kode: {{ $b->code }}</div>
                                        @endif
                                    </td>
                                    <td class="py-4 px-3 text-center border-r border-gray-200">
                                        @if($m['total_program'] > 0)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-black bg-indigo-50 text-indigo-800 border border-indigo-200">
                                                {{ $m['total_program'] }}
                                            </span>
                                        @else
                                            <span class="text-gray-400 font-bold">0</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-3 text-center border-r border-gray-200">
                                        @if($m['total_kegiatan'] > 0)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-black bg-blue-50 text-blue-800 border border-blue-200">
                                                {{ $m['total_kegiatan'] }}
                                            </span>
                                        @else
                                            <span class="text-gray-400 font-bold">0</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-3 text-right font-black text-gray-900 border-r border-gray-200 whitespace-nowrap">
                                        Rp {{ number_format($m['total_usulan'], 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 px-3 text-right font-black border-r border-gray-200 whitespace-nowrap">
                                        @if($m['total_nphd'] > 0)
                                            <span class="text-emerald-700">Rp {{ number_format($m['total_nphd'], 0, ',', '.') }}</span>
                                        @elseif($hasKeg && $isNphdPhaseActive)
                                            <span class="text-amber-600 font-bold">Rp 0 (Belum Terisi)</span>
                                        @else
                                            <span class="text-gray-400 font-medium">Rp 0</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-3 text-right font-bold text-gray-600 border-r border-gray-200 whitespace-nowrap">
                                        Rp {{ number_format($m['selisih'], 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 px-3 text-center border-r border-gray-200">
                                        @if(!$hasProg)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold bg-gray-100 text-gray-600 border border-gray-200">
                                                Belum Mengisi
                                            </span>
                                        @elseif($isNphdPhaseActive && $needsNphd > 0)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-black bg-amber-500 text-white shadow-sm">
                                                Wajib Update NPHD ({{ $needsNphd }})
                                            </span>
                                        @elseif($isTargetPhaseActive && $needsTarget > 0)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-black bg-sky-600 text-white shadow-sm">
                                                Wajib Isi Target ({{ $needsTarget }})
                                            </span>
                                        @elseif($hasKeg)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-black bg-emerald-600 text-white shadow-sm">
                                                Sudah Diisi
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-800 border border-blue-200">
                                                Program Terdaftar
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-3 text-center whitespace-nowrap">
                                        <a href="{{ route('perencanaan.program.index', ['bidang_id' => $b->id, 'period_id' => optional($selectedPeriod)->id]) }}"
                                           class="inline-flex items-center justify-center px-3.5 py-1.5 text-xs font-bold text-white bg-gray-900 hover:bg-gray-800 rounded-xl transition shadow-sm">
                                            Buka Program &rarr;
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="py-12 text-center text-gray-400 text-sm">
                                        Belum ada bidang terdaftar yang dapat diakses oleh akun Anda.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- ================= 5. INISIALISASI GRAFIK CHART.JS (MEMBULAT & RESPONSIF) ================= -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const totalNphd = {{ $summary['total_nphd'] }};
            const totalSelisih = {{ $summary['total_selisih'] }};
            const totalUsulan = {{ $summary['total_usulan'] }};

            const nphdTerisi = {{ $nphdStats['terisi'] }};
            const nphdPerlu = {{ $nphdStats['perlu_update'] }};
            const targetLengkap = {{ $targetStats['lengkap'] }};
            const situasional = {{ $nphdStats['situasional'] }};
            const totalKegiatan = {{ $summary['total_kegiatan'] }};

            const bidangChartData = @json($bidangChartData);

            // 1. Chart Komposisi Sumber Dana (Doughnut Chart Membulat)
            const ctxBudget = document.getElementById('budgetDoughnutChart');
            if (ctxBudget) {
                const hasBudget = totalUsulan > 0;
                new Chart(ctxBudget, {
                    type: 'doughnut',
                    data: {
                        labels: ['Bantuan NPHD', 'Selisih Swadaya / Kas'],
                        datasets: [{
                            data: hasBudget ? [totalNphd, totalSelisih] : [0, 1],
                            backgroundColor: hasBudget ? ['#10b981', '#f59e0b'] : ['#e5e7eb', '#e5e7eb'],
                            hoverBackgroundColor: hasBudget ? ['#059669', '#d97706'] : ['#d1d5db', '#d1d5db'],
                            borderWidth: 3,
                            borderColor: '#ffffff',
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '72%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                enabled: hasBudget,
                                callbacks: {
                                    label: function (context) {
                                        return context.label + ': Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // 2. Chart Kesiapan & Fiksasi Data (Doughnut Chart Membulat)
            const ctxReadiness = document.getElementById('readinessDoughnutChart');
            if (ctxReadiness) {
                const hasKegiatan = totalKegiatan > 0;
                new Chart(ctxReadiness, {
                    type: 'doughnut',
                    data: {
                        labels: ['NPHD Terisi', 'Perlu Update NPHD', 'Target Lengkap', 'Situasional'],
                        datasets: [{
                            data: hasKegiatan ? [nphdTerisi, nphdPerlu, targetLengkap, situasional] : [0, 0, 0, 1],
                            backgroundColor: hasKegiatan ? ['#10b981', '#f59e0b', '#0ea5e9', '#8b5cf6'] : ['#e5e7eb', '#e5e7eb', '#e5e7eb', '#e5e7eb'],
                            hoverBackgroundColor: hasKegiatan ? ['#059669', '#d97706', '#0284c7', '#7c3aed'] : ['#d1d5db', '#d1d5db', '#d1d5db', '#d1d5db'],
                            borderWidth: 3,
                            borderColor: '#ffffff',
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '72%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                enabled: hasKegiatan,
                                callbacks: {
                                    label: function (context) {
                                        return context.label + ': ' + context.raw + ' Kegiatan';
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // 3. Chart Komparasi Antar Bidang (Horizontal Bar Chart)
            const ctxBidang = document.getElementById('bidangComparisonChart');
            if (ctxBidang && bidangChartData.length > 0) {
                new Chart(ctxBidang, {
                    type: 'bar',
                    data: {
                        labels: bidangChartData.map(b => b.code ? b.code + ' - ' + b.name : b.name),
                        datasets: [
                            {
                                label: 'Anggaran Usulan Riil (Rp)',
                                data: bidangChartData.map(b => b.usulan),
                                backgroundColor: '#0ea5e9',
                                borderRadius: 8,
                                barThickness: 14,
                            },
                            {
                                label: 'Alokasi Pagu NPHD (Rp)',
                                data: bidangChartData.map(b => b.nphd),
                                backgroundColor: '#10b981',
                                borderRadius: 8,
                                barThickness: 14,
                            }
                        ]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    font: { size: 11, weight: 'bold' },
                                    boxWidth: 12,
                                    color: '#374151'
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        return context.dataset.label + ': Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { color: '#f3f4f6' },
                                ticks: {
                                    font: { size: 10 },
                                    callback: function (val) {
                                        return 'Rp ' + (val >= 1000000 ? (val / 1000000) + ' Jt' : val);
                                    }
                                }
                            },
                            y: {
                                grid: { display: false },
                                ticks: {
                                    font: { size: 10, weight: 'bold' },
                                    color: '#111827'
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>
