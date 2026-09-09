<x-app-layout>
    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <style>
            .custom-jabar-pin {
                background: transparent;
                border: none;
            }
            .custom-jabar-popup .leaflet-popup-content-wrapper {
                border-radius: 18px;
                padding: 6px 10px;
                box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.25), 0 8px 10px -6px rgba(0, 0, 0, 0.2);
                border: 1px solid rgba(226, 232, 240, 0.9);
            }
            .custom-jabar-popup .leaflet-popup-content {
                margin: 4px;
                line-height: 1.4;
            }
            .custom-jabar-popup .leaflet-popup-tip {
                background: #ffffff;
            }
            /* Smooth scrolling for anchor jumps */
            html {
                scroll-behavior: smooth;
            }
        </style>
    @endpush

    <div x-data="{
            accessModalOpen: false,
            photoModalOpen: false,
            activePhotoUrl: '',
            activePhotoCaption: '',
            selectedKabId: '{{ $selectedKabupatenId ?? '' }}',
            bidangView: 'cards',
            filterOpen: false,
            mapFullscreen: false,
            mapLegendOpen: true,
            mapMode: 'perencanaan',
            mapModeIndex: 0,
            setMapMode(mode) {
                this.mapMode = mode;
                if (mode === 'perencanaan') this.mapModeIndex = 0;
                else if (mode === 'realisasi') this.mapModeIndex = 1;
                else if (mode === 'ketercapaian') this.mapModeIndex = 2;
                if (window.setJabarMapMode) {
                    window.setJabarMapMode(mode);
                }
            },
            onSliderDrag() {
                const modes = ['perencanaan', 'realisasi', 'ketercapaian'];
                const target = modes[this.mapModeIndex] || 'perencanaan';
                this.mapMode = target;
                if (window.setJabarMapMode) {
                    window.setJabarMapMode(target);
                }
            },
            get mapModeLabel() {
                if (this.mapMode === 'perencanaan') return 'Perencanaan';
                if (this.mapMode === 'realisasi') return 'Realisasi';
                return 'Ketercapaian';
            },
            toggleMapFullscreen() {
                this.mapFullscreen = !this.mapFullscreen;
                this.$nextTick(() => {
                    if (window.jabarLeafletMap) {
                        setTimeout(() => {
                            window.jabarLeafletMap.invalidateSize();
                        }, 250);
                    }
                });
            },
            togglePresentationMode() {
                $dispatch('toggle-presentation');
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen().catch(() => {});
                } else {
                    document.exitFullscreen().catch(() => {});
                }
            }
         }"
         @open-photo-lightbox.window="activePhotoUrl = $event.detail.url; activePhotoCaption = $event.detail.caption; photoModalOpen = true"
         @keydown.escape.window="if(mapFullscreen) { toggleMapFullscreen(); }"
         class="p-3 sm:p-6 lg:p-8 max-w-7xl mx-auto space-y-5 sm:space-y-6 w-full min-w-0">

        <!-- ================= TOP HEADER & ACTIONS ================= -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 bg-white p-5 sm:p-6 rounded-3xl border border-gray-200 shadow-sm">
            <div>
                <div class="flex items-center space-x-2">
                    <span class="px-2.5 py-1 text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider rounded-lg bg-gray-900 text-white">
                        Executive Suite
                    </span>
                    <span class="text-xs text-gray-400 font-bold">•</span>
                    <span class="text-xs font-semibold text-gray-500">Kwarda Gerakan Pramuka Jawa Barat</span>
                </div>
                <h1 class="text-xl sm:text-2xl lg:text-3xl font-black text-gray-900 mt-1.5 tracking-tight">
                    Dashboard Eksekutif &amp; Peta Jawa Barat
                </h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-1 max-w-3xl leading-relaxed">
                    Rekapitulasi komprehensif perencanaan kerja, evaluasi realisasi monev, persebaran 27 kabupaten/kota, serta indikator laju kinerja berbasis kearifan lokal.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 sm:gap-2.5">
                <!-- Mode Presentasi / Fullscreen Button -->
                <button type="button"
                        @click="togglePresentationMode()"
                        class="inline-flex items-center px-3.5 py-2.5 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white font-bold text-xs rounded-xl shadow-xs transition">
                    <svg class="w-4 h-4 mr-1.5 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span>Mode Presentasi</span>
                </button>

                @if(auth()->user()->hasRole('admin'))
                    <button type="button"
                            @click="accessModalOpen = true"
                            class="inline-flex items-center px-3.5 py-2.5 bg-indigo-50 border border-indigo-200 text-indigo-700 hover:bg-indigo-100 font-bold text-xs rounded-xl transition">
                        <svg class="w-4 h-4 mr-1.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span>Hak Akses</span>
                    </button>
                @endif

                <a href="{{ route('monev.index') }}"
                   class="inline-flex items-center px-3.5 py-2.5 bg-gray-100 border border-gray-200 text-gray-700 hover:bg-gray-200 hover:text-gray-900 font-bold text-xs rounded-xl transition">
                    <svg class="w-4 h-4 mr-1.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Monev</span>
                </a>

                <a href="{{ route('perencanaan.rekap.index') }}"
                   class="inline-flex items-center px-3.5 py-2.5 bg-gray-900 text-white hover:bg-gray-800 font-bold text-xs rounded-xl shadow-xs transition">
                    <svg class="w-4 h-4 mr-1.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Rekap</span>
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-300 rounded-2xl text-emerald-900 text-sm font-semibold flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 font-bold ml-4">&times;</button>
            </div>
        @endif

        <!-- ================= MULTI-FILTER BAR (RESPONSIVE COLLAPSIBLE ON MOBILE) ================= -->
        <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">
            <!-- Mobile Filter Toggle Header -->
            <div class="sm:hidden p-4 bg-gray-50 flex items-center justify-between cursor-pointer border-b border-gray-200"
                 @click="filterOpen = !filterOpen">
                <div class="flex items-center space-x-2">
                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <span class="text-xs font-black text-gray-800 uppercase tracking-wider">Filter Data Eksekutif</span>
                </div>
                <div class="flex items-center space-x-1.5 text-xs text-indigo-600 font-bold">
                    <span x-text="filterOpen ? 'Tutup' : 'Buka Filter'"></span>
                    <svg class="w-4 h-4 transform transition-transform" :class="{ 'rotate-180': filterOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>

            <!-- Filter Body: visible on desktop, toggleable on mobile -->
            <div :class="{ 'hidden sm:block': !filterOpen, 'block': filterOpen }" class="p-4 sm:p-5">
                <form method="GET" action="{{ route('eksekutif.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-3.5 items-end">
                    <!-- Periode Perencanaan -->
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-wider text-gray-500 mb-1">Periode Perencanaan</label>
                        <select name="period_id" class="w-full text-xs font-bold rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900 py-2 px-3 bg-gray-50 shadow-xs">
                            @foreach($periods as $p)
                                <option value="{{ $p->id }}" {{ $selectedPeriodId == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }} {{ $p->is_active ? '(Aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Bidang Pelaksana -->
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-wider text-gray-500 mb-1">Bidang Pelaksana</label>
                        <select name="bidang_id" class="w-full text-xs font-bold rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900 py-2 px-3 bg-gray-50 shadow-xs">
                            <option value="">Semua Bidang ({{ count($allBidangs) }} Bidang)</option>
                            @foreach($allBidangs as $b)
                                <option value="{{ $b->id }}" {{ $selectedBidangId == $b->id ? 'selected' : '' }}>
                                    {{ $b->code }} - {{ $b->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Lokasi Wilayah (27 Kab/Kota) -->
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-wider text-gray-500 mb-1">Wilayah Kab/Kota</label>
                        <select name="kabupaten_id" class="w-full text-xs font-bold rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900 py-2 px-3 bg-gray-50 shadow-xs">
                            <option value="">Seluruh Jawa Barat (27 Wilayah)</option>
                            @foreach($kabupatenMapData as $kab)
                                <option value="{{ $kab['id'] }}" {{ $selectedKabupatenId == $kab['id'] ? 'selected' : '' }}>
                                    {{ $kab['nama'] }} ({{ $kab['kegiatan_count'] }} Kegiatan)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status Realisasi / Monev -->
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-wider text-gray-500 mb-1">Status Laporan Monev</label>
                        <select name="status_realisasi" class="w-full text-xs font-bold rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900 py-2 px-3 bg-gray-50 shadow-xs">
                            <option value="">Semua Status Realisasi</option>
                            <option value="sudah_lapor" {{ $selectedRealisasi === 'sudah_lapor' ? 'selected' : '' }}>Sudah Dilaporkan ({{ $totalSudahLapor }})</option>
                            <option value="belum_lapor" {{ $selectedRealisasi === 'belum_lapor' ? 'selected' : '' }}>Belum Dilaporkan ({{ $totalBelumLapor }})</option>
                        </select>
                    </div>

                    <!-- Action Filter Buttons -->
                    <div class="flex items-center space-x-2">
                        <button type="submit" class="flex-1 inline-flex justify-center items-center px-4 py-2 bg-gray-900 hover:bg-black text-white text-xs font-bold rounded-xl shadow-xs transition">
                            <svg class="w-4 h-4 mr-1.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                            </svg>
                            <span>Filter Data</span>
                        </button>
                        @if($selectedBidangId || $selectedKabupatenId || $selectedRealisasi || ($activePeriod && $selectedPeriodId != $periods->where('is_active', true)->first()?->id))
                            <a href="{{ route('eksekutif.index') }}" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 hover:text-gray-900 text-xs font-bold rounded-xl transition" title="Reset Filter">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- ================= HERO PERFORMANCE: INDIKATOR KINERJA SUNDA ================= -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-5 items-stretch">
            <!-- Main Performance Index (IKK Kwarda) with Animated Sundanese Indicator -->
            <div class="lg:col-span-2 relative overflow-hidden rounded-3xl p-5 sm:p-7 text-white shadow-xl border flex flex-col justify-between"
                 @if($ikkStatus['code'] === 'lumpat')
                    style="background: linear-gradient(135deg, #064e3b 0%, #0f766e 50%, #047857 100%); border-color: rgba(16, 185, 129, 0.4);"
                 @elseif($ikkStatus['code'] === 'lempang')
                    style="background: linear-gradient(135deg, #451a03 0%, #78350f 50%, #854d0e 100%); border-color: rgba(245, 158, 11, 0.4);"
                 @else
                    style="background: linear-gradient(135deg, #4c0519 0%, #881337 50%, #9f1239 100%); border-color: rgba(239, 68, 68, 0.4);"
                 @endif
            >
                <!-- Decorative background elements -->
                <div class="absolute -right-8 -bottom-8 w-44 h-44 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>

                <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-white/15">
                    <div>
                        <div class="flex items-center space-x-2">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black tracking-wider uppercase bg-white/20 text-white backdrop-blur-xs">
                                Indikator Kinerja Kwarda (IKK)
                            </span>
                            <span class="text-xs text-white/60">•</span>
                            <span class="text-xs text-white/80 font-medium">Periode: {{ $activePeriod ? $activePeriod->name : '-' }}</span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-black mt-2 tracking-tight text-white">
                            Laju Kinerja Organisasi
                        </h2>
                    </div>

                    <!-- Animated Sunda GIF & Badge (Carefully Sized, Never Overflows) -->
                    <div class="flex items-center space-x-3 bg-black/35 backdrop-blur-md p-2.5 sm:p-3 rounded-2xl border border-white/25 shadow-lg shrink-0">
                        <div class="relative shrink-0 flex items-center justify-center bg-white/15 rounded-2xl border border-white/40 p-1" style="width: 76px; height: 76px; min-width: 76px; min-height: 76px;">
                            <img src="{{ asset('animasi/' . $ikkStatus['code'] . '.gif') }}"
                                 alt="{{ $ikkStatus['title'] }}"
                                 style="width: 68px; height: 68px; max-width: 68px; max-height: 68px; object-fit: contain;"
                                 class="rounded-xl">
                            <span class="absolute -bottom-1 -right-1 flex h-3.5 w-3.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-emerald-500 border border-white"></span>
                            </span>
                        </div>
                        <div class="min-w-0">
                            <div class="text-[9px] font-black uppercase tracking-widest text-white/75 mb-0.5">Maskot Kinerja</div>
                            <div class="px-2.5 py-0.5 rounded-lg font-black text-xs sm:text-sm tracking-wider uppercase inline-flex items-center space-x-1 border border-white/30 shadow-xs {{ $ikkStatus['badge_class'] }}">
                                <span>{{ $ikkStatus['title'] }}</span>
                            </div>
                            <div class="text-[10px] sm:text-[11px] font-bold text-white/90 mt-1 max-w-[150px] sm:max-w-[170px] leading-tight">
                                {{ $ikkStatus['subtitle'] }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Score & Details -->
                <div class="relative z-10 grid grid-cols-1 sm:grid-cols-4 gap-3 sm:gap-4 mt-5 sm:mt-6 items-center">
                    <div class="sm:col-span-1 bg-black/25 backdrop-blur-xs p-3.5 sm:p-4 rounded-2xl border border-white/10 text-center">
                        <div class="text-[10px] uppercase font-bold text-white/80">Skor Komposit</div>
                        <div class="text-3xl sm:text-4xl font-black mt-1 text-white">{{ $skorIkk }}<span class="text-lg sm:text-xl text-white/80">%</span></div>
                        <div class="text-[10px] text-white/90 font-medium mt-1">{{ $ikkStatus['subtitle'] }}</div>
                    </div>

                    <div class="sm:col-span-3 grid grid-cols-1 sm:grid-cols-3 gap-2.5 sm:gap-3">
                        <!-- Komponen 1: Pelaporan Kegiatan -->
                        <div class="bg-white/15 backdrop-blur-xs p-3 sm:p-3.5 rounded-2xl border border-white/15">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-bold uppercase text-white/90">Laporan Monev</span>
                                <span class="text-xs font-black text-white">{{ $persenLapor }}%</span>
                            </div>
                            <div class="w-full bg-black/20 rounded-full h-2 mt-2 overflow-hidden">
                                <div class="bg-white h-2 rounded-full" style="width: {{ min($persenLapor, 100) }}%"></div>
                            </div>
                            <div class="text-[10px] text-white/90 mt-1.5 font-medium">
                                {{ $totalSudahLapor }} dari {{ $totalKegiatan }} Kegiatan
                            </div>
                        </div>

                        <!-- Komponen 2: Penyerapan Anggaran -->
                        <div class="bg-white/15 backdrop-blur-xs p-3 sm:p-3.5 rounded-2xl border border-white/15">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-bold uppercase text-white/90">Serap Anggaran</span>
                                <span class="text-xs font-black text-white">{{ $persenPenyerapanUsulan }}%</span>
                            </div>
                            <div class="w-full bg-black/20 rounded-full h-2 mt-2 overflow-hidden">
                                <div class="bg-white h-2 rounded-full" style="width: {{ min($persenPenyerapanUsulan, 100) }}%"></div>
                            </div>
                            <div class="text-[10px] text-white/90 mt-1.5 font-medium">
                                Status: <span class="font-bold">{{ $penyerapanStatus['title'] }}</span>
                            </div>
                        </div>

                        <!-- Komponen 3: Partisipasi Peserta -->
                        <div class="bg-white/15 backdrop-blur-xs p-3 sm:p-3.5 rounded-2xl border border-white/15">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-bold uppercase text-white/90">Capaian Peserta</span>
                                <span class="text-xs font-black text-white">{{ $persenPeserta }}%</span>
                            </div>
                            <div class="w-full bg-black/20 rounded-full h-2 mt-2 overflow-hidden">
                                <div class="bg-white h-2 rounded-full" style="width: {{ min($persenPeserta, 100) }}%"></div>
                            </div>
                            <div class="text-[10px] text-white/90 mt-1.5 font-medium">
                                {{ number_format($totalRealisasiPeserta, 0, ',', '.') }} Peserta
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Legend & Panduan Indikator Sunda -->
            <div class="bg-white p-5 sm:p-6 rounded-3xl border border-gray-200 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xs font-black text-gray-900 uppercase tracking-wider">
                            Kategori Indikator Kinerja Sunda
                        </h3>
                        <span class="text-[10px] font-bold text-gray-400">Standar Renbang</span>
                    </div>

                    <div class="space-y-2.5 sm:space-y-3">
                        <!-- LUMPAT -->
                        <div class="p-2.5 sm:p-3 rounded-2xl border border-emerald-200 bg-emerald-50/50 flex items-center space-x-3">
                            <div class="relative shrink-0 flex items-center justify-center bg-white rounded-xl border border-emerald-300 shadow-xs p-0.5" style="width: 48px; height: 48px; min-width: 48px; min-height: 48px;">
                                <img src="{{ asset('animasi/lumpat.gif') }}" alt="Lumpat" style="width: 42px; height: 42px; max-width: 42px; max-height: 42px; object-fit: contain;">
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-1.5">
                                        <span class="px-2 py-0.5 rounded-md bg-emerald-500 text-white font-black text-[10px]">LUMPAT</span>
                                        <span class="text-xs font-bold text-emerald-950">&ge; 80%</span>
                                    </div>
                                    <span class="text-[10px] font-semibold text-emerald-700">Melaju Kencang</span>
                                </div>
                                <p class="text-[11px] text-emerald-800/80 mt-0.5 leading-snug">
                                    Target output tercapai tepat waktu, realisasi anggaran efektif dan terdokumentasi penuh.
                                </p>
                            </div>
                        </div>

                        <!-- LEMPANG -->
                        <div class="p-2.5 sm:p-3 rounded-2xl border border-amber-200 bg-amber-50/50 flex items-center space-x-3">
                            <div class="relative shrink-0 flex items-center justify-center bg-white rounded-xl border border-amber-300 shadow-xs p-0.5" style="width: 48px; height: 48px; min-width: 48px; min-height: 48px;">
                                <img src="{{ asset('animasi/lempang.gif') }}" alt="Lempang" style="width: 42px; height: 42px; max-width: 42px; max-height: 42px; object-fit: contain;">
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-1.5">
                                        <span class="px-2 py-0.5 rounded-md bg-amber-500 text-white font-black text-[10px]">LEMPANG</span>
                                        <span class="text-xs font-bold text-amber-950">50% - 79%</span>
                                    </div>
                                    <span class="text-[10px] font-semibold text-amber-700">Stabil Terkendali</span>
                                </div>
                                <p class="text-[11px] text-amber-800/80 mt-0.5 leading-snug">
                                    Sebagian besar kegiatan berjalan sesuai perencanaan, butuh pengawalan realisasi akhir.
                                </p>
                            </div>
                        </div>

                        <!-- NGORONDANG -->
                        <div class="p-2.5 sm:p-3 rounded-2xl border border-rose-200 bg-rose-50/50 flex items-center space-x-3">
                            <div class="relative shrink-0 flex items-center justify-center bg-white rounded-xl border border-rose-300 shadow-xs p-0.5" style="width: 48px; height: 48px; min-width: 48px; min-height: 48px;">
                                <img src="{{ asset('animasi/ngorondang.gif') }}" alt="Ngorondang" style="width: 42px; height: 42px; max-width: 42px; max-height: 42px; object-fit: contain;">
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-1.5">
                                        <span class="px-2 py-0.5 rounded-md bg-rose-600 text-white font-black text-[10px]">NGORONDANG</span>
                                        <span class="text-xs font-bold text-rose-950">&lt; 50%</span>
                                    </div>
                                    <span class="text-[10px] font-semibold text-rose-700">Perlu Akselerasi</span>
                                </div>
                                <p class="text-[11px] text-rose-800/80 mt-0.5 leading-snug">
                                    Terdapat keterlambatan pelaporan atau kendala serapan, memerlukan atensi pimpinan.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-[11px] text-gray-500">
                    <span>Formula: 40% Monev + 40% Serapan + 20% Peserta</span>
                </div>
            </div>
        </div>

        <!-- ================= REKAPAN KESELURUHAN (METRIC STATS GRID: 2 COLS ON MOBILE, 4 ON DESKTOP) ================= -->
        <div id="rekapSection" class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 w-full">
            <!-- Card 1: Total Usulan -->
            <div class="bg-white p-4 sm:p-5 rounded-3xl border border-gray-200 shadow-sm relative overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-[9px] sm:text-[10px] font-black uppercase tracking-wider text-gray-400">Total Usulan</span>
                        <span class="p-1.5 sm:p-2 rounded-xl bg-gray-100 text-gray-700">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </span>
                    </div>
                    <div class="text-base sm:text-xl font-black text-gray-900 mt-2 truncate" title="Rp {{ number_format($totalUsulanAnggaran, 0, ',', '.') }}">
                        Rp {{ number_format($totalUsulanAnggaran, 0, ',', '.') }}
                    </div>
                </div>
                <div class="text-[10px] sm:text-[11px] text-gray-500 font-medium mt-1.5">
                    {{ $totalKegiatan }} Kegiatan Terdaftar
                </div>
            </div>

            <!-- Card 2: Total NPHD Fiksasi -->
            <div class="bg-white p-4 sm:p-5 rounded-3xl border border-gray-200 shadow-sm relative overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-[9px] sm:text-[10px] font-black uppercase tracking-wider text-indigo-500">Plafon Hibah (NPHD)</span>
                        <span class="p-1.5 sm:p-2 rounded-xl bg-indigo-50 text-indigo-600">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </span>
                    </div>
                    <div class="text-base sm:text-xl font-black text-indigo-950 mt-2 truncate" title="Rp {{ number_format($totalNphdAnggaran, 0, ',', '.') }}">
                        Rp {{ number_format($totalNphdAnggaran, 0, ',', '.') }}
                    </div>
                </div>
                <div class="text-[10px] sm:text-[11px] text-indigo-700/80 font-medium mt-1.5">
                    Persetujuan Pemprov Jabar
                </div>
            </div>

            <!-- Card 3: Realisasi Anggaran Monev -->
            <div class="bg-white p-4 sm:p-5 rounded-3xl border border-gray-200 shadow-sm relative overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-[9px] sm:text-[10px] font-black uppercase tracking-wider text-emerald-600">Realisasi Serap</span>
                        <span class="p-1.5 sm:p-2 rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                        </span>
                    </div>
                    <div class="text-base sm:text-xl font-black text-emerald-950 mt-2 truncate" title="Rp {{ number_format($totalRealisasiAnggaran, 0, ',', '.') }}">
                        Rp {{ number_format($totalRealisasiAnggaran, 0, ',', '.') }}
                    </div>
                </div>
                <div class="flex items-center space-x-1 mt-1.5 text-[10px] sm:text-[11px]">
                    <span class="font-extrabold text-emerald-700">{{ $persenPenyerapanUsulan }}%</span>
                    <span class="text-gray-400">terserap</span>
                </div>
            </div>

            <!-- Card 4: Sisa Efisiensi Anggaran -->
            <div class="bg-white p-4 sm:p-5 rounded-3xl border border-gray-200 shadow-sm relative overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-[9px] sm:text-[10px] font-black uppercase tracking-wider text-amber-600">Sisa Efisiensi</span>
                        <span class="p-1.5 sm:p-2 rounded-xl bg-amber-50 text-amber-600">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                    </div>
                    <div class="text-base sm:text-xl font-black text-amber-950 mt-2 truncate" title="Rp {{ number_format($totalSisaEfisiensi, 0, ',', '.') }}">
                        Rp {{ number_format($totalSisaEfisiensi, 0, ',', '.') }}
                    </div>
                </div>
                <div class="text-[10px] sm:text-[11px] text-amber-700/80 font-medium mt-1.5">
                    Saldo efisiensi terkelola
                </div>
            </div>
        </div>

        <!-- ================= PETA SPASIAL INTERAKTIF JAWA BARAT ================= -->
        <div id="jabarMapCard"
             :class="mapFullscreen ? 'fixed inset-0 z-[9999] w-screen h-screen bg-slate-950 p-0 m-0 rounded-none border-none shadow-none flex flex-col' : 'bg-white p-4 sm:p-6 rounded-3xl border border-gray-200 shadow-sm space-y-4 relative'"
        >
            <!-- Card Header (Hidden when map is fullscreen) -->
            <div x-show="!mapFullscreen" class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <div>
                    <div class="flex items-center space-x-2">
                        <span class="px-2 py-0.5 text-[10px] font-black uppercase tracking-wider rounded-md bg-blue-100 text-blue-800 border border-blue-200">
                            Geospasial 27 Kab / Kota
                        </span>
                        <span class="text-xs text-gray-400">•</span>
                        <span class="text-xs font-semibold text-gray-500">Provinsi Jawa Barat</span>
                    </div>
                    <h2 class="text-xl font-black text-gray-900 mt-1">
                        Peta Persebaran Kegiatan &amp; Kinerja Wilayah
                    </h2>
                    <p class="text-xs text-gray-500">
                        Klik batas wilayah kabupaten atau pin marker untuk melihat rincian kegiatan, anggaran, realisasi monev, dan galeri foto dokumentasi.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button"
                            @click="toggleMapFullscreen()"
                            class="inline-flex items-center px-3.5 py-2 bg-gray-900 hover:bg-black text-white text-xs font-black rounded-xl shadow-xs transition space-x-1.5">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                        </svg>
                        <span>Layar Penuh Peta</span>
                    </button>
                </div>
            </div>

            <!-- Map Container (Takes 100vh when fullscreen) -->
            <div class="relative w-full overflow-hidden transition-all duration-300"
                 :class="mapFullscreen ? 'h-screen w-screen rounded-none border-none' : 'h-[500px] sm:h-[560px] rounded-2xl border border-gray-200 shadow-sm'"
                 style="z-index: 10;">
                <div id="jabarMap" style="height: 100%; width: 100%; position: relative; z-index: 1;"></div>

                <!-- FLOATING CONTROL & FILTER BAR (Mengambang di Atas Peta) -->
                <div class="absolute top-3 inset-x-3 sm:top-4 sm:inset-x-5 z-[999] pointer-events-none">
                    <div class="pointer-events-auto bg-white/95 backdrop-blur-md p-2.5 sm:p-3 rounded-2xl shadow-xl border border-gray-200/90 flex flex-wrap items-center justify-between gap-2.5 text-xs">
                        <!-- Left Group: Badge & INTERACTIVE SLIDER (Perencanaan, Realisasi, Ketercapaian) -->
                        <div class="flex flex-wrap items-center gap-2 sm:gap-3 min-w-0">
                            <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-lg bg-gray-900 text-white font-black text-[10px] tracking-wider uppercase shrink-0">
                                PETA JABAR
                            </span>

                            <!-- SLIDER INDIKATOR PETA: PERENCANAAN | REALISASI | KETERCAPAIAN -->
                            <div class="flex items-center bg-slate-900 p-1 rounded-xl shadow-inner border border-slate-700/80 shrink-0 gap-1.5">
                                <div class="flex items-center space-x-1">
                                    <button type="button"
                                            id="btnMapModePerencanaan"
                                            @click="setMapMode('perencanaan')"
                                            :class="mapMode === 'perencanaan' ? 'bg-blue-600 text-white shadow-xs font-black' : 'text-slate-400 hover:text-white font-bold'"
                                            class="px-2.5 py-1 rounded-lg text-[10px] sm:text-[11px] uppercase tracking-wider transition duration-150">
                                        Perencanaan
                                    </button>
                                    <button type="button"
                                            id="btnMapModeRealisasi"
                                            @click="setMapMode('realisasi')"
                                            :class="mapMode === 'realisasi' ? 'bg-indigo-600 text-white shadow-xs font-black' : 'text-slate-400 hover:text-white font-bold'"
                                            class="px-2.5 py-1 rounded-lg text-[10px] sm:text-[11px] uppercase tracking-wider transition duration-150">
                                        Realisasi
                                    </button>
                                    <button type="button"
                                            id="btnMapModeKetercapaian"
                                            @click="setMapMode('ketercapaian')"
                                            :class="mapMode === 'ketercapaian' ? 'bg-emerald-600 text-white shadow-xs font-black' : 'text-slate-400 hover:text-white font-bold'"
                                            class="px-2.5 py-1 rounded-lg text-[10px] sm:text-[11px] uppercase tracking-wider transition duration-150">
                                        Ketercapaian
                                    </button>
                                </div>

                                <!-- Drag / Range Slider -->
                                <div class="hidden xl:flex items-center space-x-1.5 pl-2 pr-1 border-l border-slate-700">
                                    <input type="range"
                                           min="0"
                                           max="2"
                                           step="1"
                                           x-model.number="mapModeIndex"
                                           @input="onSliderDrag()"
                                           class="w-14 h-1.5 bg-slate-700 rounded-lg appearance-none cursor-pointer accent-emerald-400"
                                           title="Geser slider: 0 = Perencanaan, 1 = Realisasi, 2 = Ketercapaian">
                                    <span class="text-[9px] font-black uppercase px-1.5 py-0.5 rounded-md"
                                          :class="{
                                              'bg-blue-900 text-blue-200 border border-blue-700': mapMode === 'perencanaan',
                                              'bg-indigo-900 text-indigo-200 border border-indigo-700': mapMode === 'realisasi',
                                              'bg-emerald-900 text-emerald-200 border border-emerald-700': mapMode === 'ketercapaian'
                                          }"
                                          x-text="mapModeLabel"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Right Group: Navigation, Filters, Fullscreen -->
                        <div class="flex flex-wrap items-center gap-2 sm:gap-2.5 shrink-0">
                            <!-- Fokus Lokasi (27 Kab/Kota) -->
                            <div class="flex items-center space-x-1.5">
                                <label for="mapFloatingJumpSelect" class="text-[11px] font-bold text-gray-600 hidden md:inline">Wilayah:</label>
                                <select id="mapFloatingJumpSelect" class="text-xs font-bold rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900 py-1.5 px-2.5 bg-gray-50 shadow-xs max-w-[140px] sm:max-w-[160px]">
                                    <option value="">-- Fokus Kab/Kota --</option>
                                    @foreach($kabupatenMapData as $kab)
                                        <option value="{{ $kab['id'] }}" data-lat="{{ $kab['lat'] }}" data-lng="{{ $kab['lng'] }}">
                                            {{ $kab['nama'] }} ({{ $kab['kegiatan_count'] }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Filter Bidang Dropdown Mengambang -->
                            <div class="flex items-center space-x-1.5">
                                <label for="mapFloatingBidangFilter" class="text-[11px] font-bold text-gray-600 hidden md:inline">Bidang:</label>
                                <select id="mapFloatingBidangFilter" class="text-xs font-bold rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900 py-1.5 px-2.5 bg-gray-50 shadow-xs max-w-[120px] sm:max-w-[150px]">
                                    <option value="">Semua Bidang</option>
                                    @foreach($allBidangs as $b)
                                        <option value="{{ $b->id }}">{{ $b->code }} - {{ $b->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Status Filter Quick Pills Mengambang -->
                            <div class="hidden sm:inline-flex items-center p-0.5 bg-gray-100 rounded-xl border border-gray-200 shrink-0">
                                <button type="button"
                                        id="filterStatusAll"
                                        class="px-2 py-1 rounded-lg text-[10px] font-extrabold transition bg-white text-gray-900 shadow-xs">
                                    Semua
                                </button>
                                <button type="button"
                                        id="filterStatusLumpat"
                                        class="px-2 py-1 rounded-lg text-[10px] font-bold transition text-emerald-700 hover:text-emerald-900">
                                    Lumpat
                                </button>
                                <button type="button"
                                        id="filterStatusLempang"
                                        class="px-2 py-1 rounded-lg text-[10px] font-bold transition text-amber-700 hover:text-amber-900">
                                    Lempang
                                </button>
                                <button type="button"
                                        id="filterStatusNgorondang"
                                        class="px-2 py-1 rounded-lg text-[10px] font-bold transition text-rose-700 hover:text-rose-900">
                                    Ngorondang
                                </button>
                            </div>

                            <!-- Reset Button -->
                            <button type="button"
                                    id="btnResetMapFloating"
                                    class="px-2.5 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition flex items-center space-x-1"
                                    title="Reset Tampilan &amp; Filter Peta">
                                <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                <span>Reset</span>
                            </button>

                            <!-- Toggle Fullscreen Button -->
                            <button type="button"
                                    @click="toggleMapFullscreen()"
                                    :class="mapFullscreen ? 'bg-rose-600 hover:bg-rose-700 text-white' : 'bg-gray-900 hover:bg-black text-white'"
                                    class="inline-flex items-center px-3 py-1.5 rounded-xl font-bold text-xs transition shadow-xs space-x-1.5">
                                <template x-if="!mapFullscreen">
                                    <span class="flex items-center space-x-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                                        </svg>
                                        <span>Layar Penuh</span>
                                    </span>
                                </template>
                                <template x-if="mapFullscreen">
                                    <span class="flex items-center space-x-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                        <span>Tutup (ESC)</span>
                                    </span>
                                </template>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- FLOATING LEGENDA DI KIRI BAWAH -->
                <div class="absolute bottom-3 left-3 sm:bottom-4 sm:left-4 z-[999] pointer-events-auto">
                    <div class="bg-white/95 backdrop-blur-md p-2.5 sm:p-3 rounded-2xl border border-gray-200 shadow-xl text-[10px] sm:text-[11px] space-y-1 max-w-[220px]">
                        <div class="flex items-center justify-between pb-1 border-b border-gray-100">
                            <span class="font-black text-gray-900 uppercase tracking-wider text-[9px]">
                                <span x-show="mapMode === 'perencanaan'">Legenda: Pagu Usulan</span>
                                <span x-show="mapMode === 'realisasi'">Legenda: Realisasi</span>
                                <span x-show="mapMode === 'ketercapaian'">Legenda: Kinerja Kwarda</span>
                            </span>
                            <button type="button" @click="mapLegendOpen = !mapLegendOpen" class="text-gray-400 hover:text-gray-700 text-[10px] font-bold px-1">
                                <span x-text="mapLegendOpen ? '−' : '+'"></span>
                            </button>
                        </div>
                        <div x-show="mapLegendOpen" class="space-y-1 pt-0.5">
                            <!-- Legenda Perencanaan -->
                            <template x-if="mapMode === 'perencanaan'">
                                <div class="space-y-1">
                                    <div class="flex items-center space-x-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#1e3a8a] inline-block border border-white shadow-xs shrink-0"></span>
                                        <span class="text-gray-700 font-semibold truncate">&ge; Rp 500 Juta</span>
                                    </div>
                                    <div class="flex items-center space-x-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#2563eb] inline-block border border-white shadow-xs shrink-0"></span>
                                        <span class="text-gray-700 font-semibold truncate">Rp 200 - 500 Jt</span>
                                    </div>
                                    <div class="flex items-center space-x-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#0284c7] inline-block border border-white shadow-xs shrink-0"></span>
                                        <span class="text-gray-700 font-semibold truncate">Rp 50 - 200 Jt</span>
                                    </div>
                                    <div class="flex items-center space-x-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#38bdf8] inline-block border border-white shadow-xs shrink-0"></span>
                                        <span class="text-gray-700 font-semibold truncate">&lt; Rp 50 Juta</span>
                                    </div>
                                    <div class="flex items-center space-x-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-slate-300 inline-block border border-white shadow-xs shrink-0"></span>
                                        <span class="text-gray-500 truncate">Nol / Belum Ada</span>
                                    </div>
                                </div>
                            </template>

                            <!-- Legenda Realisasi -->
                            <template x-if="mapMode === 'realisasi'">
                                <div class="space-y-1">
                                    <div class="flex items-center space-x-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#4c1d95] inline-block border border-white shadow-xs shrink-0"></span>
                                        <span class="text-gray-700 font-semibold truncate">&ge; Rp 200 Juta</span>
                                    </div>
                                    <div class="flex items-center space-x-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#6d28d9] inline-block border border-white shadow-xs shrink-0"></span>
                                        <span class="text-gray-700 font-semibold truncate">Rp 100 - 200 Jt</span>
                                    </div>
                                    <div class="flex items-center space-x-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#8b5cf6] inline-block border border-white shadow-xs shrink-0"></span>
                                        <span class="text-gray-700 font-semibold truncate">Rp 30 - 100 Jt</span>
                                    </div>
                                    <div class="flex items-center space-x-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#c4b5fd] inline-block border border-white shadow-xs shrink-0"></span>
                                        <span class="text-gray-700 font-semibold truncate">&lt; Rp 30 Juta</span>
                                    </div>
                                    <div class="flex items-center space-x-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-slate-300 inline-block border border-white shadow-xs shrink-0"></span>
                                        <span class="text-gray-500 truncate">Belum Dilaporkan</span>
                                    </div>
                                </div>
                            </template>

                            <!-- Legenda Ketercapaian -->
                            <template x-if="mapMode === 'ketercapaian'">
                                <div class="space-y-1">
                                    <div class="flex items-center space-x-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block border border-white shadow-xs shrink-0"></span>
                                        <span class="text-gray-700 font-semibold truncate">LUMPAT (&ge; 80%)</span>
                                    </div>
                                    <div class="flex items-center space-x-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500 inline-block border border-white shadow-xs shrink-0"></span>
                                        <span class="text-gray-700 font-semibold truncate">LEMPANG (50-79%)</span>
                                    </div>
                                    <div class="flex items-center space-x-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-rose-500 inline-block border border-white shadow-xs shrink-0"></span>
                                        <span class="text-gray-700 font-semibold truncate">NGORONDANG (&lt; 50%)</span>
                                    </div>
                                    <div class="flex items-center space-x-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-gray-400 inline-block border border-white shadow-xs shrink-0"></span>
                                        <span class="text-gray-500 truncate">Belum Ada Data</span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- FLOATING LIVE STATS PILL DI KANAN BAWAH -->
                <div class="absolute bottom-3 right-3 sm:bottom-4 sm:right-4 z-[999] pointer-events-auto hidden md:flex items-center space-x-3 bg-slate-900/95 text-white backdrop-blur-md px-3.5 py-2 rounded-2xl border border-slate-700 shadow-xl text-xs font-semibold">
                    <span class="flex items-center space-x-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>27 Kab / Kota Jabar</span>
                    </span>
                    <span class="text-slate-500">•</span>
                    <template x-if="mapMode === 'perencanaan'">
                        <span class="text-blue-300 font-bold">Usulan: Rp 4,67 M &bull; 50 Kegiatan Terencana</span>
                    </template>
                    <template x-if="mapMode === 'realisasi'">
                        <span class="text-indigo-300 font-bold">Realisasi: Rp {{ number_format($totalRealisasiAnggaran, 0, ',', '.') }} ({{ $totalSudahLapor }} Kegiatan)</span>
                    </template>
                    <template x-if="mapMode === 'ketercapaian'">
                        <span class="text-emerald-400 font-extrabold">Serapan: {{ $persenPenyerapanUsulan }}% &bull; {{ $sundaPerformanceSummary['lumpat'] ?? 0 }} Kab/Kota Lumpat</span>
                    </template>
                </div>
            </div>
        </div>

        <!-- ================= LAJU KINERJA & ANIMASI PER BIDANG ================= -->
        <div id="bidangSection" class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-4 sm:p-6 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center space-x-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-gray-100 text-gray-700">
                            Evaluasi Multi-Bidang
                        </span>
                        <span class="text-xs text-gray-400 font-bold">•</span>
                        <span class="text-xs text-gray-500 font-semibold">{{ count($bidangPerformances) }} Bidang Terdaftar</span>
                    </div>
                    <h2 class="text-xl font-black text-gray-900 mt-1">
                        Laju Kinerja &amp; Animasi per Bidang Pelaksana
                    </h2>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Pantau kecepatan pelaksanaan, serapan anggaran, dan maskot kinerja Sunda (Lumpat / Lempang / Ngorondang) masing-masing bidang.
                    </p>
                </div>

                <!-- View Mode Switcher -->
                <div class="inline-flex items-center p-1 bg-gray-100 rounded-2xl border border-gray-200 shrink-0 self-start sm:self-auto">
                    <button type="button"
                            @click="bidangView = 'cards'"
                            :class="bidangView === 'cards' ? 'bg-white text-gray-900 shadow-xs font-black' : 'text-gray-600 font-bold hover:text-gray-900'"
                            class="inline-flex items-center px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-xl text-xs transition">
                        <svg class="w-4 h-4 mr-1.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <span>Kartu Animasi</span>
                    </button>
                    <button type="button"
                            @click="bidangView = 'table'"
                            :class="bidangView === 'table' ? 'bg-white text-gray-900 shadow-xs font-black' : 'text-gray-600 font-bold hover:text-gray-900'"
                            class="inline-flex items-center px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-xl text-xs transition">
                        <svg class="w-4 h-4 mr-1.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                        <span>Tabel Matriks</span>
                    </button>
                </div>
            </div>

            <!-- 1. TAMPILAN KARTU ANIMASI PER BIDANG -->
            <div x-show="bidangView === 'cards'" class="p-4 sm:p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-5">
                    @forelse($bidangPerformances as $item)
                        @php
                            $hasKeg = $item['kegiatans_count'] > 0;
                            $code = $item['status']['code'] ?? 'ngorondang';
                        @endphp
                        <div class="relative overflow-hidden rounded-3xl border transition-all duration-200 p-4 sm:p-5 flex flex-col justify-between shadow-xs hover:shadow-md
                            @if($hasKeg && $code === 'lumpat')
                                bg-gradient-to-br from-emerald-50/70 via-white to-teal-50/40 border-emerald-300
                            @elseif($hasKeg && $code === 'lempang')
                                bg-gradient-to-br from-amber-50/70 via-white to-yellow-50/40 border-amber-300
                            @elseif($hasKeg && $code === 'ngorondang')
                                bg-gradient-to-br from-rose-50/70 via-white to-red-50/40 border-rose-300
                            @else
                                bg-gray-50/60 border-gray-200 opacity-80
                            @endif
                        ">
                            <div>
                                <!-- Header Card: Bidang Badge & Scout Mascot GIF -->
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="inline-flex items-center space-x-1.5 px-2.5 py-0.5 rounded-lg text-[10px] font-black tracking-wider uppercase bg-gray-900 text-white">
                                            <span>{{ $item['bidang']->code }}</span>
                                        </div>
                                        <h3 class="text-xs sm:text-sm font-extrabold text-gray-900 mt-1.5 leading-snug line-clamp-2" title="{{ $item['bidang']->name }}">
                                            {{ $item['bidang']->name }}
                                        </h3>
                                    </div>

                                    <!-- Scout Animated GIF (Carefully Constrained Dimensions) -->
                                    <div class="shrink-0 text-center">
                                        @if($hasKeg)
                                            <div class="relative group flex items-center justify-center bg-white rounded-2xl border-2 shadow-xs p-1"
                                                 style="width: 64px; height: 64px; min-width: 64px; min-height: 64px;
                                                 @if($code === 'lumpat') border-color: #10b981;
                                                 @elseif($code === 'lempang') border-color: #f59e0b;
                                                 @else border-color: #ef4444; @endif">
                                                <img src="{{ asset('animasi/' . $code . '.gif') }}"
                                                     alt="{{ $item['status']['title'] }}"
                                                     style="width: 54px; height: 54px; max-width: 54px; max-height: 54px; object-fit: contain;"
                                                     class="transition-transform group-hover:scale-105">
                                            </div>
                                        @else
                                            <div class="rounded-2xl bg-gray-100 border-2 border-dashed border-gray-300 flex items-center justify-center text-gray-400 text-[10px] font-bold"
                                                 style="width: 64px; height: 64px; min-width: 64px; min-height: 64px;">
                                                Nihil
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Status Badge & Skor -->
                                <div class="mt-3.5 pt-3 border-t border-gray-200/70 flex items-center justify-between">
                                    @if($hasKeg)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-xl text-[11px] font-black uppercase tracking-wider shadow-xs {{ $item['status']['badge_class'] }}">
                                            {{ $item['status']['title'] }}
                                        </span>
                                        <span class="text-xs font-black text-gray-900">
                                            Skor: <span class="text-sm font-black">{{ $item['skor'] }}%</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-xl text-[10px] font-bold bg-gray-200 text-gray-600">
                                            Belum Ada Kegiatan
                                        </span>
                                        <span class="text-xs text-gray-400 font-semibold">-</span>
                                    @endif
                                </div>

                                <!-- Progress Bars -->
                                <div class="space-y-2 mt-3 text-xs">
                                    <!-- Pelaporan Monev -->
                                    <div>
                                        <div class="flex items-center justify-between text-[10px] sm:text-[11px] font-bold text-gray-600 mb-1">
                                            <span>Monev Terlapor</span>
                                            <span class="text-gray-900">{{ $item['reported_count'] }} / {{ $item['kegiatans_count'] }} ({{ $item['progress_percent'] }}%)</span>
                                        </div>
                                        <div class="w-full bg-gray-200/80 rounded-full h-2 overflow-hidden">
                                            <div class="h-2 rounded-full @if($item['progress_percent'] >= 80) bg-emerald-500 @elseif($item['progress_percent'] >= 50) bg-amber-500 @else bg-rose-500 @endif" style="width: {{ min($item['progress_percent'], 100) }}%"></div>
                                        </div>
                                    </div>

                                    <!-- Serap Anggaran -->
                                    <div>
                                        <div class="flex items-center justify-between text-[10px] sm:text-[11px] font-bold text-gray-600 mb-1">
                                            <span>Serapan Anggaran</span>
                                            <span class="text-gray-900">{{ $item['penyerapan_percent'] }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-200/80 rounded-full h-2 overflow-hidden">
                                            <div class="h-2 rounded-full @if($item['penyerapan_percent'] >= 80) bg-emerald-500 @elseif($item['penyerapan_percent'] >= 50) bg-amber-500 @else bg-rose-500 @endif" style="width: {{ min($item['penyerapan_percent'], 100) }}%"></div>
                                        </div>
                                        <div class="flex items-center justify-between text-[9px] sm:text-[10px] text-gray-500 mt-1 truncate">
                                            <span>Realisasi: Rp {{ number_format($item['realisasi'], 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Footer Action -->
                            <div class="mt-4 pt-3 border-t border-gray-200/70 flex items-center justify-between text-xs">
                                @if($hasKeg)
                                    <a href="{{ route('eksekutif.index', ['bidang_id' => $item['bidang']->id]) }}"
                                       class="inline-flex items-center text-[10px] sm:text-[11px] font-bold text-gray-900 hover:text-black group">
                                        <span>Filter Peta Bidang Ini</span>
                                        <svg class="w-3.5 h-3.5 ml-1 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </a>
                                @else
                                    <span class="text-[10px] text-gray-400 italic">Tidak ada kegiatan</span>
                                @endif
                                <a href="{{ route('monev.index', ['bidang_id' => $item['bidang']->id]) }}"
                                   class="text-[10px] font-semibold text-gray-500 hover:text-gray-800 underline">
                                    Laporan Monev
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-3 text-center py-10 text-gray-500">
                            Tidak ada data bidang.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- 2. TAMPILAN TABEL MATRIKS LENGKAP -->
            <div x-show="bidangView === 'table'" class="overflow-x-auto w-full">
                <table class="w-full text-left text-xs border-collapse min-w-[700px]">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-[10px] sm:text-[11px] font-black uppercase tracking-wider text-gray-600">
                            <th class="py-3 px-3 sm:px-4 text-center w-10">No</th>
                            <th class="py-3 px-3 sm:px-4">Bidang Pelaksana</th>
                            <th class="py-3 px-2 sm:px-3 text-center">Kegiatan</th>
                            <th class="py-3 px-2 sm:px-3 text-center">Monev Lapor</th>
                            <th class="py-3 px-3 sm:px-4 text-right">Usulan Anggaran</th>
                            <th class="py-3 px-3 sm:px-4 text-right">Realisasi Serap</th>
                            <th class="py-3 px-2 sm:px-3 text-center">Penyerapan</th>
                            <th class="py-3 px-3 sm:px-4 text-center">Maskot &amp; Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($bidangPerformances as $index => $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-3 px-3 sm:px-4 text-center font-bold text-gray-400">
                                    {{ $index + 1 }}
                                </td>
                                <td class="py-3 px-3 sm:px-4">
                                    <div class="font-extrabold text-gray-900">{{ $item['bidang']->code }}</div>
                                    <div class="text-[10px] sm:text-[11px] text-gray-500">{{ $item['bidang']->name }}</div>
                                </td>
                                <td class="py-3 px-2 sm:px-3 text-center font-bold text-gray-800">
                                    {{ $item['kegiatans_count'] }}
                                </td>
                                <td class="py-3 px-2 sm:px-3 text-center">
                                    @if($item['kegiatans_count'] > 0)
                                        <div class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $item['reported_count'] === $item['kegiatans_count'] ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                            {{ $item['reported_count'] }}/{{ $item['kegiatans_count'] }} ({{ $item['progress_percent'] }}%)
                                        </div>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 sm:px-4 text-right font-medium text-gray-700">
                                    Rp {{ number_format($item['usulan'], 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-3 sm:px-4 text-right font-extrabold text-gray-900">
                                    Rp {{ number_format($item['realisasi'], 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-2 sm:px-3 text-center">
                                    @if($item['usulan'] > 0)
                                        <span class="font-black {{ $item['penyerapan_percent'] >= 80 ? 'text-emerald-700' : ($item['penyerapan_percent'] >= 50 ? 'text-amber-700' : 'text-rose-700') }}">
                                            {{ $item['penyerapan_percent'] }}%
                                        </span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 sm:px-4 text-center">
                                    @if($item['kegiatans_count'] > 0)
                                        <div class="inline-flex items-center space-x-2 px-2.5 py-1 rounded-xl text-[10px] sm:text-[11px] font-black uppercase shadow-xs border border-black/5 {{ $item['status']['badge_class'] }}">
                                            <img src="{{ asset('animasi/' . $item['status']['code'] . '.gif') }}"
                                                 alt="{{ $item['status']['title'] }}"
                                                 style="width: 32px; height: 32px; max-width: 32px; max-height: 32px; object-fit: contain;"
                                                 class="rounded-lg bg-white border border-white shadow-xs shrink-0 p-0.5" />
                                            <div class="text-left leading-tight">
                                                <div>{{ $item['status']['title'] }}</div>
                                                <div class="text-[9px] opacity-90 font-bold">Skor: {{ $item['skor'] }}%</div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-[10px] font-bold text-gray-400">Nihil Kegiatan</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-8 text-center text-gray-500 font-semibold">
                                    Tidak ada data bidang yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ================= FLOATING PRESENTER HUD (ACTIVE IN PRESENTATION MODE) ================= -->
        <div x-show="presentationMode"
             x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-10"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="fixed bottom-6 inset-x-0 z-50 flex justify-center pointer-events-none px-4">
            <div class="pointer-events-auto bg-gray-950/95 backdrop-blur-md border border-white/20 px-4 py-2.5 sm:px-6 sm:py-3 rounded-2xl shadow-2xl flex flex-wrap items-center justify-center gap-3 sm:gap-4 text-white text-xs font-bold">
                <div class="flex items-center space-x-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="text-white font-extrabold uppercase tracking-wider text-[11px]">Mode Presentasi</span>
                </div>
                <span class="text-gray-600 hidden sm:inline">|</span>
                <button type="button" @click="document.getElementById('jabarMapCard')?.scrollIntoView({ behavior: 'smooth' })" class="hover:text-emerald-400 transition text-[11px] text-gray-300">
                    Peta Jabar
                </button>
                <button type="button" @click="document.getElementById('bidangSection')?.scrollIntoView({ behavior: 'smooth' })" class="hover:text-emerald-400 transition text-[11px] text-gray-300">
                    Laju Bidang
                </button>
                <button type="button" @click="document.getElementById('rekapSection')?.scrollIntoView({ behavior: 'smooth' })" class="hover:text-emerald-400 transition text-[11px] text-gray-300">
                    Rekap Finansial
                </button>
                <span class="text-gray-600">|</span>
                <button type="button"
                        @click="$dispatch('exit-presentation'); if(document.fullscreenElement) document.exitFullscreen().catch(()=>{});"
                        class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded-lg transition text-[10px] sm:text-[11px] font-black shadow-xs">
                    Keluar (ESC)
                </button>
            </div>
        </div>

        <!-- ================= MODAL ATUR HAK AKSES (ADMIN ONLY) ================= -->
        @if(auth()->user()->hasRole('admin'))
            <div x-show="accessModalOpen"
                 x-cloak
                 class="fixed inset-0 z-50 overflow-y-auto"
                 aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div x-show="accessModalOpen"
                         x-transition:enter="ease-out duration-300"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="ease-in duration-200"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="fixed inset-0 bg-gray-900/60 backdrop-blur-xs transition-opacity"
                         @click="accessModalOpen = false"></div>

                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                    <div x-show="accessModalOpen"
                         x-transition:enter="ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                         x-transition:leave="ease-in duration-200"
                         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                         class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-200">

                        <form method="POST" action="{{ route('eksekutif.access.update') }}">
                            @csrf
                            <div class="p-6 border-b border-gray-200 flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="p-2.5 bg-indigo-50 rounded-2xl text-indigo-600 border border-indigo-200">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-base font-black text-gray-900">
                                            Atur Hak Akses Dashboard
                                        </h3>
                                        <p class="text-xs text-gray-500">
                                            Tentukan peran pengguna yang diizinkan mengakses menu ini.
                                        </p>
                                    </div>
                                </div>
                                <button type="button" @click="accessModalOpen = false" class="text-gray-400 hover:text-gray-600 font-bold text-xl">&times;</button>
                            </div>

                            <div class="p-6 space-y-4 max-h-[60vh] overflow-y-auto">
                                <div class="p-3.5 bg-blue-50 border border-blue-200 rounded-2xl text-blue-900 text-xs">
                                    <div class="font-bold">Informasi Kebijakan Akses:</div>
                                    <div class="mt-0.5 leading-relaxed text-blue-800">
                                        Peran terpilih akan mendapatkan izin <code>dashboard.eksekutif.view</code> sehingga dapat melihat data keuangan, rekapitulasi, dan peta spasial Jawa Barat.
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <label class="block text-xs font-black uppercase tracking-wider text-gray-500">
                                        Pilih Peran / Role (Multi-Pilih):
                                    </label>
                                    <div class="space-y-2">
                                        @foreach($allRoles as $role)
                                            <label class="flex items-center justify-between p-3 rounded-2xl border transition cursor-pointer {{ in_array($role->id, $allowedRoleIds) ? 'bg-indigo-50/50 border-indigo-300' : 'bg-gray-50 border-gray-200 hover:bg-gray-100' }}">
                                                <div class="flex items-center space-x-3">
                                                    <input type="checkbox"
                                                           name="role_ids[]"
                                                           value="{{ $role->id }}"
                                                           {{ in_array($role->id, $allowedRoleIds) ? 'checked' : '' }}
                                                           {{ $role->slug === 'admin' ? 'checked disabled' : '' }}
                                                           class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 h-4 w-4">
                                                    <div>
                                                        <div class="text-xs font-bold text-gray-900">{{ $role->name }}</div>
                                                        <div class="text-[10px] text-gray-500">Slug: {{ $role->slug }}</div>
                                                    </div>
                                                </div>
                                                @if($role->slug === 'admin')
                                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-gray-200 text-gray-700">Akses Mutlak</span>
                                                @endif
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="p-5 border-t border-gray-200 bg-gray-50/80 flex items-center justify-end space-x-2.5 rounded-b-3xl">
                                <button type="button" @click="accessModalOpen = false" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-100 text-xs font-bold rounded-xl transition">
                                    Batal
                                </button>
                                <button type="submit" class="px-5 py-2 bg-gray-900 hover:bg-black text-white text-xs font-bold rounded-xl shadow-xs transition">
                                    Simpan Hak Akses
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif

        <!-- ================= MODAL LIGHTBOX FOTO DOKUMENTASI KEGIATAN ================= -->
        <div x-show="photoModalOpen"
             x-cloak
             class="fixed inset-0 z-50 overflow-y-auto"
             @keydown.escape.window="photoModalOpen = false">
            <div class="flex items-center justify-center min-h-screen px-4 py-6 text-center">
                <div class="fixed inset-0 bg-black/85 backdrop-blur-md transition-opacity"
                     @click="photoModalOpen = false"></div>

                <div class="relative bg-gray-900 rounded-3xl overflow-hidden shadow-2xl max-w-3xl w-full border border-gray-800 text-left z-10">
                    <div class="p-4 border-b border-gray-800 flex items-center justify-between text-white">
                        <div class="text-xs font-bold text-gray-300 truncate" x-text="activePhotoCaption || 'Foto Dokumentasi Kegiatan'"></div>
                        <button type="button"
                                @click="photoModalOpen = false"
                                class="p-1.5 rounded-xl bg-gray-800 hover:bg-gray-700 text-gray-300 hover:text-white transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="p-4 bg-black flex items-center justify-center max-h-[75vh] overflow-hidden">
                        <img :src="activePhotoUrl"
                             :alt="activePhotoCaption"
                             class="max-h-[70vh] w-auto max-w-full object-contain rounded-xl shadow-lg">
                    </div>
                    <div class="p-4 bg-gray-950 border-t border-gray-800 flex items-center justify-between">
                        <span class="text-[11px] text-gray-400" x-text="activePhotoCaption"></span>
                        <a :href="activePhotoUrl"
                           target="_blank"
                           download
                           class="inline-flex items-center px-3 py-1.5 rounded-lg bg-gray-800 hover:bg-gray-700 text-white text-xs font-semibold transition">
                            <svg class="w-3.5 h-3.5 mr-1.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            <span>Buka Asli</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- ================= LEAFLET JS SCRIPT WITH GEOJSON CHOROPLETH & PHOTO GALLERY ================= -->
    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            // Global helper to trigger Alpine Lightbox Modal
            window.openPhotoLightbox = function(url, caption) {
                window.dispatchEvent(new CustomEvent('open-photo-lightbox', {
                    detail: { url, caption }
                }));
            };

            function initializeJabarMap() {
                if (typeof L === 'undefined') {
                    setTimeout(initializeJabarMap, 100);
                    return;
                }

                const mapContainer = document.getElementById('jabarMap');
                if (!mapContainer || mapContainer._leaflet_id) return;

                // Data Spasial Jawa Barat dari Controller
                const rawKabData = @json($kabupatenMapData);
                const kabupatenData = Array.isArray(rawKabData) ? rawKabData : Object.values(rawKabData || {});
                const kabMap = {};
                kabupatenData.forEach(function(k) {
                    kabMap[k.id] = k;
                });

                // Inisialisasi Peta Leaflet berpusat di Jawa Barat (Bandung Lat: -6.9175, Lng: 107.6191)
                const map = L.map('jabarMap', {
                    center: [-6.9175, 107.6191],
                    zoom: 8.5,
                    zoomControl: false,
                    minZoom: 7,
                    maxZoom: 14
                });

                // Tambahkan kontrol zoom di kanan bawah agar tidak bertabrakan dengan bilah navigasi mengambang di atas
                L.control.zoom({ position: 'bottomright' }).addTo(map);

                // Simpan instance peta ke window global agar dapat diakses oleh Alpine saat toggle full screen
                window.jabarLeafletMap = map;

                // Base Map Tile: OpenStreetMap Standard (Gratis, detail, dan tanpa watermark)
                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                    maxZoom: 19
                }).addTo(map);

                // Invalidate size after layout stabilizes
                setTimeout(function() {
                    map.invalidateSize();
                }, 300);

                window.addEventListener('resize', function() {
                    map.invalidateSize();
                });
                window.addEventListener('toggle-presentation', function() {
                    setTimeout(function() {
                        map.invalidateSize();
                    }, 300);
                });
                window.addEventListener('exit-presentation', function() {
                    setTimeout(function() {
                        map.invalidateSize();
                    }, 300);
                });

                const polygonLayers = {};
                const markers = {};
                let geojsonLayer;

                // Konfigurasi Popup yang Luas & AutoPan Aman (Bebas Tabrakan di Batas Atas)
                const popupOptions = {
                    maxWidth: 320,
                    minWidth: 260,
                    autoPan: true,
                    autoPanPaddingTopLeft: [50, 110], // Jarak lega 110px dari batas atas agar popup tidak pernah terpotong
                    autoPanPaddingBottomRight: [50, 50],
                    keepInView: true,
                    closeButton: true,
                    className: 'custom-jabar-popup'
                };

                let currentMapMode = 'perencanaan';

                function formatRupiah(num) {
                    return new Intl.NumberFormat('id-ID').format(num || 0);
                }

                function getKabColor(kab, mode = currentMapMode) {
                    if (!kab || kab.kegiatan_count === 0) return '#cbd5e1'; // soft neutral grey

                    if (mode === 'perencanaan') {
                        const usulan = kab.usulan || 0;
                        if (usulan >= 300000000) return '#1d4ed8'; // deep blue 700
                        if (usulan >= 150000000) return '#2563eb'; // blue 600
                        if (usulan > 0) return '#3b82f6'; // blue 500
                        return '#93c5fd';
                    }

                    if (mode === 'realisasi') {
                        const reported = kab.reported_count || 0;
                        const realisasi = kab.realisasi || 0;
                        if (reported >= 2 || realisasi >= 150000000) return '#4338ca'; // deep indigo 700
                        if (reported >= 1 || realisasi > 0) return '#6366f1'; // indigo 500
                        return '#a5b4fc'; // indigo 300
                    }

                    // Mode: ketercapaian (Mascot Performance Status)
                    if (!kab.status) return '#94a3b8';
                    return kab.status.color; // #10b981 (Lumpat), #f59e0b (Lempang), #ef4444 (Ngorondang)
                }

                function createMarkerIcon(kab, mode = currentMapMode) {
                    const color = getKabColor(kab, mode);
                    let label = '0';
                    let width = 26;
                    let height = 26;

                    if (mode === 'perencanaan') {
                        label = kab.kegiatan_count > 0 ? String(kab.kegiatan_count) : '0';
                        width = 26;
                        height = 26;
                    } else if (mode === 'realisasi') {
                        label = kab.reported_count > 0 ? String(kab.reported_count) : '0';
                        width = 26;
                        height = 26;
                    } else if (mode === 'ketercapaian') {
                        if (kab.kegiatan_count > 0) {
                            const pct = kab.persen_serapan ?? Math.round((kab.reported_count / kab.kegiatan_count) * 100);
                            label = pct + '%';
                            width = 34;
                            height = 24;
                        } else {
                            label = '0%';
                            width = 28;
                            height = 24;
                        }
                    }

                    return L.divIcon({
                        className: 'custom-jabar-pin',
                        html: `
                            <div style="position: relative; width: ${width}px; height: ${height}px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                                <div style="position: absolute; width: 100%; height: 100%; border-radius: 9999px; background-color: ${color}; opacity: 0.35;"></div>
                                <div style="position: relative; width: ${width - 4}px; height: ${height - 4}px; border-radius: 9999px; background-color: ${color}; border: 2px solid #ffffff; box-shadow: 0 2px 5px rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center; color: white; font-size: ${mode === 'ketercapaian' ? '8px' : '9px'}; font-weight: 900; line-height: 1; padding: 0 2px;">
                                    ${label}
                                </div>
                            </div>
                        `,
                        iconSize: [width, height],
                        iconAnchor: [Math.round(width / 2), Math.round(height / 2)],
                        popupAnchor: [0, -Math.round(height / 2)]
                    });
                }

                function style(feature) {
                    const kab = kabMap[feature.id];
                    const hasKegiatan = kab && kab.kegiatan_count > 0;
                    return {
                        fillColor: getKabColor(kab, currentMapMode),
                        weight: hasKegiatan ? 2.5 : 1.5,
                        opacity: 1,
                        color: '#ffffff', // batas putih bersih antar wilayah
                        dashArray: '',
                        fillOpacity: hasKegiatan ? 0.68 : 0.42
                    };
                }

                function highlightFeature(e) {
                    const layer = e.target;
                    layer.setStyle({
                        weight: 3.5,
                        color: '#0f172a',
                        fillOpacity: 0.88
                    });
                    if (!L.Browser.ie && !L.Browser.opera && !L.Browser.edge) {
                        layer.bringToFront();
                    }
                }

                function resetHighlight(e) {
                    if (geojsonLayer) {
                        geojsonLayer.resetStyle(e.target);
                    }
                }

                function createPopupHtml(kab, mode = currentMapMode) {
                    let markerColor = getKabColor(kab, mode);

                    // Mode Badge Tag & Summary Grid
                    let modeBadgeHtml = '';
                    let statsGridHtml = '';

                    if (mode === 'perencanaan') {
                        modeBadgeHtml = `<span style="font-size: 9px; font-weight: 900; padding: 2px 7px; border-radius: 6px; background-color: #1d4ed8; color: white; text-transform: uppercase;">PERENCANAAN</span>`;
                        statsGridHtml = `
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 5px; margin-top: 6px; font-size: 11px;">
                                <div style="background: #eff6ff; padding: 4px 7px; border-radius: 8px; border: 1px solid #bfdbfe;">
                                    <div style="font-size: 8.5px; color: #1e40af; font-weight: 800; text-transform: uppercase;">Target Kegiatan</div>
                                    <div style="font-weight: 900; color: #1e3a8a; margin-top: 1px;">${kab.kegiatan_count} Kegiatan</div>
                                </div>
                                <div style="background: #eff6ff; padding: 4px 7px; border-radius: 8px; border: 1px solid #bfdbfe;">
                                    <div style="font-size: 8.5px; color: #1e40af; font-weight: 800; text-transform: uppercase;">Target Peserta</div>
                                    <div style="font-weight: 900; color: #1e3a8a; margin-top: 1px;">${formatRupiah(kab.target_peserta || 0)} Org</div>
                                </div>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 5px; margin-top: 5px; font-size: 11px;">
                                <div style="background: #f8fafc; padding: 4px 7px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                    <div style="font-size: 8.5px; color: #64748b; font-weight: 700; text-transform: uppercase;">Pagu Usulan</div>
                                    <div style="font-weight: 900; color: #0f172a; margin-top: 1px;">Rp ${formatRupiah(kab.usulan)}</div>
                                </div>
                                <div style="background: #f8fafc; padding: 4px 7px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                    <div style="font-size: 8.5px; color: #64748b; font-weight: 700; text-transform: uppercase;">Pagu NPHD</div>
                                    <div style="font-weight: 900; color: #0f172a; margin-top: 1px;">Rp ${formatRupiah(kab.nphd || 0)}</div>
                                </div>
                            </div>
                        `;
                    } else if (mode === 'realisasi') {
                        modeBadgeHtml = `<span style="font-size: 9px; font-weight: 900; padding: 2px 7px; border-radius: 6px; background-color: #4338ca; color: white; text-transform: uppercase;">REALISASI MONEV</span>`;
                        statsGridHtml = `
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 5px; margin-top: 6px; font-size: 11px;">
                                <div style="background: #eef2ff; padding: 4px 7px; border-radius: 8px; border: 1px solid #c7d2fe;">
                                    <div style="font-size: 8.5px; color: #3730a3; font-weight: 800; text-transform: uppercase;">Kegiatan Lapor</div>
                                    <div style="font-weight: 900; color: #312e81; margin-top: 1px;">${kab.reported_count} / ${kab.kegiatan_count}</div>
                                </div>
                                <div style="background: #eef2ff; padding: 4px 7px; border-radius: 8px; border: 1px solid #c7d2fe;">
                                    <div style="font-size: 8.5px; color: #3730a3; font-weight: 800; text-transform: uppercase;">Hadir Peserta</div>
                                    <div style="font-weight: 900; color: #312e81; margin-top: 1px;">${formatRupiah(kab.realisasi_peserta || 0)} Org</div>
                                </div>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 5px; margin-top: 5px; font-size: 11px;">
                                <div style="background: #f8fafc; padding: 4px 7px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                    <div style="font-size: 8.5px; color: #64748b; font-weight: 700; text-transform: uppercase;">Realisasi Belanja</div>
                                    <div style="font-weight: 900; color: #047857; margin-top: 1px;">Rp ${formatRupiah(kab.realisasi || 0)}</div>
                                </div>
                                <div style="background: #f8fafc; padding: 4px 7px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                    <div style="font-size: 8.5px; color: #64748b; font-weight: 700; text-transform: uppercase;">Sisa Efisiensi</div>
                                    <div style="font-weight: 900; color: #b45309; margin-top: 1px;">Rp ${formatRupiah(kab.sisa_anggaran || 0)}</div>
                                </div>
                            </div>
                        `;
                    } else {
                        // Ketercapaian
                        const statusLabel = kab.kegiatan_count > 0 && kab.status ? kab.status.title : 'Belum Ada Kegiatan';
                        modeBadgeHtml = `<span style="font-size: 9px; font-weight: 900; padding: 2px 7px; border-radius: 6px; background-color: ${markerColor}; color: white; text-transform: uppercase;">${statusLabel}</span>`;
                        statsGridHtml = `
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 5px; margin-top: 6px; font-size: 11px;">
                                <div style="background: #ecfdf5; padding: 4px 7px; border-radius: 8px; border: 1px solid #a7f3d0;">
                                    <div style="font-size: 8.5px; color: #065f46; font-weight: 800; text-transform: uppercase;">Serapan Anggaran</div>
                                    <div style="font-weight: 900; color: #047857; margin-top: 1px;">${kab.persen_serapan || 0}%</div>
                                </div>
                                <div style="background: #ecfdf5; padding: 4px 7px; border-radius: 8px; border: 1px solid #a7f3d0;">
                                    <div style="font-size: 8.5px; color: #065f46; font-weight: 800; text-transform: uppercase;">Pelaporan Monev</div>
                                    <div style="font-weight: 900; color: #047857; margin-top: 1px;">${kab.persen_lapor || (kab.kegiatan_count > 0 ? Math.round((kab.reported_count / kab.kegiatan_count) * 100) : 0)}%</div>
                                </div>
                            </div>
                            <div style="margin-top: 5px; font-size: 11px; background: #f8fafc; padding: 4px 7px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="font-size: 8.5px; color: #64748b; font-weight: 700; text-transform: uppercase;">Indeks Kinerja Sunda:</span>
                                    <span style="font-weight: 900; color: ${markerColor};">${statusLabel}</span>
                                </div>
                            </div>
                        `;
                    }

                    // Buat Popup HTML yang Kaya Informasi & Foto Dokumentasi
                    let kegiatanListHtml = '';
                    if (kab.kegiatans && kab.kegiatans.length > 0) {
                        kegiatanListHtml = `
                            <div style="margin-top: 8px; border-top: 1px solid #e2e8f0; padding-top: 6px; max-height: 190px; overflow-y: auto;">
                                <div style="font-size: 10px; font-weight: 800; text-transform: uppercase; color: #64748b; margin-bottom: 5px;">
                                    Daftar Kegiatan (${kab.kegiatans.length}):
                                </div>
                                ${kab.kegiatans.map(k => {
                                    let photosSnippet = '';
                                    if (k.photos && k.photos.length > 0) {
                                        photosSnippet = `
                                            <div style="margin-top: 5px; padding-top: 4px; border-top: 1px dashed #e2e8f0;">
                                                <div style="font-size: 9px; font-weight: 800; text-transform: uppercase; color: #475569; margin-bottom: 3px;">
                                                    Dokumentasi (${k.photos.length}):
                                                </div>
                                                <div style="display: flex; gap: 5px; overflow-x: auto; padding-bottom: 3px;">
                                                    ${k.photos.map(p => `
                                                        <div style="position: relative; flex-shrink: 0;">
                                                            <img src="${p.url}"
                                                                 alt="${p.caption}"
                                                                 title="${p.caption} (Klik untuk perbesar)"
                                                                 onclick="window.openPhotoLightbox('${p.url}', '${p.caption.replace(/'/g, "\\'")}')"
                                                                 style="width: 60px; height: 44px; object-fit: cover; border-radius: 6px; border: 1.5px solid #cbd5e1; cursor: pointer; transition: all 0.2s;"
                                                                 onmouseover="this.style.borderColor='#0284c7'; this.style.transform='scale(1.05)'"
                                                                 onmouseout="this.style.borderColor='#cbd5e1'; this.style.transform='scale(1)'"
                                                            />
                                                        </div>
                                                    `).join('')}
                                                </div>
                                            </div>
                                        `;
                                    } else if (k.is_reported) {
                                        photosSnippet = `
                                            <div style="margin-top: 3px; font-size: 9px; color: #94a3b8; font-style: italic;">
                                                Belum ada foto dokumentasi diunggah.
                                            </div>
                                        `;
                                    }

                                    let infoMetricHtml = '';
                                    if (mode === 'perencanaan') {
                                        infoMetricHtml = `
                                            <div style="font-size: 9.5px; color: #475569; margin-top: 2px;">
                                                Pagu Usulan: <span style="font-weight: 800; color: #1e3a8a;">Rp ${formatRupiah(k.usulan || 0)}</span> • Target: <span style="font-weight: 700;">${formatRupiah(k.target_peserta || 0)} org</span>
                                            </div>
                                        `;
                                    } else if (mode === 'realisasi') {
                                        infoMetricHtml = `
                                            <div style="font-size: 9.5px; color: #475569; margin-top: 2px;">
                                                Realisasi: <span style="font-weight: 800; color: #047857;">Rp ${formatRupiah(k.realisasi || 0)}</span> • Hadir: <span style="font-weight: 700;">${formatRupiah(k.realisasi_peserta || 0)} org</span>
                                            </div>
                                        `;
                                    } else {
                                        const kSerapan = (k.usulan > 0 && k.realisasi > 0) ? Math.min(100, Math.round((k.realisasi / k.usulan) * 100)) : 0;
                                        infoMetricHtml = `
                                            <div style="font-size: 9.5px; color: #475569; margin-top: 2px;">
                                                Serapan: <span style="font-weight: 800; color: #047857;">${kSerapan}%</span> • Usulan: Rp ${formatRupiah(k.usulan || 0)}
                                            </div>
                                        `;
                                    }

                                    let multiBadge = '';
                                    if (k.is_multi_lokasi) {
                                        multiBadge = `<span style="display: inline-block; font-size: 8.5px; font-weight: 800; background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; border-radius: 4px; padding: 0 4px; margin-right: 3px;">Multi-Titik</span>`;
                                    }

                                    return `
                                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 6px 8px; margin-bottom: 5px; box-shadow: 0 1px 2px rgba(0,0,0,0.03);">
                                            <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 4px;">
                                                <a href="${k.url}" target="_blank" style="color: #0f172a; font-weight: 800; font-size: 11px; text-decoration: underline; line-height: 1.3;">
                                                    [${k.bidang}] ${k.name}
                                                </a>
                                                <span style="font-size: 9px; font-weight: 800; padding: 1px 5px; border-radius: 4px; white-space: nowrap; ${k.is_reported ? 'background: #d1fae5; color: #065f46;' : 'background: #fee2e2; color: #991b1b;'}">
                                                    ${k.is_reported ? 'Lapor' : 'Belum'}
                                                </span>
                                            </div>
                                            <div style="font-size: 10px; color: #64748b; margin-top: 2px;">
                                                ${multiBadge}Lokasi: <span style="font-weight: 600; color: #334155;">${k.tempat || '-'}</span>
                                            </div>
                                            ${infoMetricHtml}
                                            ${photosSnippet}
                                        </div>
                                    `;
                                }).join('')}
                            </div>
                        `;
                    } else {
                        kegiatanListHtml = `
                            <div style="margin-top: 8px; font-size: 11px; color: #94a3b8; font-style: italic; text-align: center; padding: 6px; background: #f8fafc; border-radius: 8px;">
                                Belum ada kegiatan terdaftar di wilayah ini.
                            </div>
                        `;
                    }

                    let mascotSnippet = '';
                    if (kab.status && kab.status.gif) {
                        mascotSnippet = `<img src="${kab.status.gif}" alt="${kab.status.title}" style="width: 32px; height: 32px; max-width: 32px; max-height: 32px; object-fit: contain; border-radius: 8px; border: 1.5px solid ${markerColor}; background: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.1); flex-shrink: 0;" />`;
                    }

                    return `
                        <div style="font-family: inherit; width: 285px; max-width: 310px; padding: 2px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e2e8f0; padding-bottom: 5px;">
                                <div style="display: flex; align-items: center; gap: 7px; min-width: 0;">
                                    ${mascotSnippet}
                                    <div style="font-size: 13px; font-weight: 900; color: #0f172a; line-height: 1.2;">${kab.nama}</div>
                                </div>
                                ${modeBadgeHtml}
                            </div>
                            ${statsGridHtml}
                            ${kegiatanListHtml}
                        </div>
                    `;
                }

                function zoomToKab(kabId) {
                    if (polygonLayers[kabId]) {
                        map.fitBounds(polygonLayers[kabId].getBounds(), {
                            paddingTopLeft: [50, 120], // Clearance lega di bagian atas
                            paddingBottomRight: [50, 50],
                            maxZoom: 10
                        });
                        polygonLayers[kabId].openPopup();
                    } else if (markers[kabId]) {
                        const m = markers[kabId];
                        map.setView(m.getLatLng(), 10);
                        m.openPopup();
                    }
                }

                // 1. Fetch & Render Choropleth Polygon Boundaries
                fetch('{{ asset('geojson/jawa-barat.geojson') }}')
                    .then(function(res) {
                        return res.json();
                    })
                    .then(function(geojsonData) {
                        geojsonLayer = L.geoJSON(geojsonData, {
                            style: style,
                            onEachFeature: function(feature, layer) {
                                const kab = kabMap[feature.id];
                                if (kab) {
                                    const popupHtml = createPopupHtml(kab, currentMapMode);
                                    layer.bindPopup(popupHtml, popupOptions);

                                    layer.on({
                                        mouseover: highlightFeature,
                                        mouseout: resetHighlight,
                                        click: function(e) {
                                            map.fitBounds(layer.getBounds(), {
                                                paddingTopLeft: [50, 120],
                                                paddingBottomRight: [50, 50],
                                                maxZoom: 10
                                            });
                                            layer.openPopup();
                                        }
                                    });

                                    polygonLayers[kab.id] = layer;
                                }
                            }
                        }).addTo(map);

                        // Fit map bounds to West Java polygons
                        map.fitBounds(geojsonLayer.getBounds(), { padding: [15, 15] });

                        // Check initial selected kabupaten from query params
                        const initialKabId = '{{ $selectedKabupatenId ?? '' }}';
                        if (initialKabId && polygonLayers[initialKabId]) {
                            setTimeout(function() {
                                zoomToKab(initialKabId);
                                const jumpSelect = document.getElementById('mapFloatingJumpSelect');
                                if (jumpSelect) jumpSelect.value = initialKabId;
                            }, 500);
                        }
                    })
                    .catch(function(err) {
                        console.error('Failed to load Jawa Barat GeoJSON:', err);
                    });

                // 2. Render Pin Badges at Centroids for high visibility
                kabupatenData.forEach(function(kab) {
                    const customIcon = createMarkerIcon(kab, currentMapMode);
                    const marker = L.marker([kab.lat, kab.lng], { icon: customIcon }).addTo(map);
                    const popupHtml = createPopupHtml(kab, currentMapMode);
                    marker.bindPopup(popupHtml, popupOptions);

                    marker.on('click', function() {
                        zoomToKab(kab.id);
                    });

                    markers[kab.id] = marker;
                });

                // 3. Setup Floating Controls: Fokus Lokasi & Reset
                const floatingJumpSelect = document.getElementById('mapFloatingJumpSelect');
                if (floatingJumpSelect) {
                    floatingJumpSelect.addEventListener('change', function() {
                        const targetId = this.value;
                        if (!targetId) return;
                        zoomToKab(targetId);
                    });
                }

                // 4. Live Client-Side Filtering & Multi-Mode Slider Synchronization
                let currentBidangFilter = '';
                let currentStatusFilter = 'all';

                function applyMapFilters() {
                    let totalVisibleKegiatan = 0;

                    kabupatenData.forEach(function(kab) {
                        let filteredKegs = kab.kegiatans || [];
                        if (currentBidangFilter) {
                            filteredKegs = filteredKegs.filter(k => String(k.bidang_id) === String(currentBidangFilter));
                        }

                        const count = filteredKegs.length;
                        totalVisibleKegiatan += count;
                        const reported = filteredKegs.filter(k => k.is_reported).length;
                        const filteredUsulan = filteredKegs.reduce((acc, k) => acc + (Number(k.usulan) || 0), 0);
                        const filteredNphd = filteredKegs.reduce((acc, k) => acc + (Number(k.nphd) || 0), 0);
                        const filteredRealisasi = filteredKegs.reduce((acc, k) => acc + (Number(k.realisasi) || 0), 0);
                        const filteredTarget = filteredKegs.reduce((acc, k) => acc + (Number(k.target_peserta) || 0), 0);
                        const filteredHadir = filteredKegs.reduce((acc, k) => acc + (Number(k.realisasi_peserta) || 0), 0);
                        const filteredSisa = Math.max(0, filteredUsulan - filteredRealisasi);
                        const skor = count > 0 ? Math.round((reported / count) * 100) : 0;
                        const serapan = filteredUsulan > 0 ? Math.min(100, Math.round((filteredRealisasi / filteredUsulan) * 100)) : 0;

                        let statusCode = 'none';
                        let statusTitle = 'Belum Ada Kegiatan';
                        let statusColor = '#cbd5e1';
                        let statusGif = '';

                        if (count > 0) {
                            if (skor >= 80) {
                                statusCode = 'lumpat';
                                statusTitle = 'Lumpat (≥ 80%)';
                                statusColor = '#10b981';
                                statusGif = '{{ asset('animasi/lumpat.gif') }}';
                            } else if (skor >= 50) {
                                statusCode = 'lempang';
                                statusTitle = 'Lempang (50-79%)';
                                statusColor = '#f59e0b';
                                statusGif = '{{ asset('animasi/lempang.gif') }}';
                            } else {
                                statusCode = 'ngorondang';
                                statusTitle = 'Ngorondang (< 50%)';
                                statusColor = '#ef4444';
                                statusGif = '{{ asset('animasi/ngorondang.gif') }}';
                            }
                        }

                        let isStatusMatch = (currentStatusFilter === 'all') || (statusCode === currentStatusFilter);

                        const dynamicKab = Object.assign({}, kab, {
                            kegiatan_count: count,
                            reported_count: reported,
                            usulan: filteredUsulan,
                            nphd: filteredNphd,
                            realisasi: filteredRealisasi,
                            target_peserta: filteredTarget,
                            realisasi_peserta: filteredHadir,
                            sisa_anggaran: filteredSisa,
                            persen_serapan: serapan,
                            persen_lapor: skor,
                            kegiatans: filteredKegs,
                            status: count > 0 ? { code: statusCode, title: statusTitle, color: statusColor, gif: statusGif } : null
                        });

                        const modeColor = getKabColor(dynamicKab, currentMapMode);

                        // Update Polygon Style
                        if (polygonLayers[kab.id]) {
                            if (isStatusMatch) {
                                polygonLayers[kab.id].setStyle({
                                    fillColor: modeColor,
                                    fillOpacity: count > 0 ? 0.72 : 0.35,
                                    weight: count > 0 ? 2.5 : 1,
                                    opacity: 1
                                });
                            } else {
                                polygonLayers[kab.id].setStyle({
                                    fillColor: '#e2e8f0',
                                    fillOpacity: 0.12,
                                    weight: 0.8,
                                    opacity: 0.3
                                });
                            }
                            polygonLayers[kab.id].setPopupContent(createPopupHtml(dynamicKab, currentMapMode));
                        }

                        // Update Pin Marker
                        if (markers[kab.id]) {
                            if (isStatusMatch && (count > 0 || currentStatusFilter === 'all')) {
                                markers[kab.id].setOpacity(1);
                                markers[kab.id].setIcon(createMarkerIcon(dynamicKab, currentMapMode));
                                markers[kab.id].setPopupContent(createPopupHtml(dynamicKab, currentMapMode));
                            } else {
                                markers[kab.id].setOpacity(0.12);
                            }
                        }
                    });

                    const badge = document.getElementById('floatingKegiatanCountBadge');
                    if (badge) {
                        badge.textContent = totalVisibleKegiatan + ' Kegiatan';
                    }
                }

                // Global map mode changer called by Alpine slider
                window.setJabarMapMode = function(newMode) {
                    currentMapMode = newMode;
                    applyMapFilters();
                };

                // Floating Bidang Filter Listener
                const floatingBidangSelect = document.getElementById('mapFloatingBidangFilter');
                if (floatingBidangSelect) {
                    floatingBidangSelect.addEventListener('change', function() {
                        currentBidangFilter = this.value;
                        applyMapFilters();
                    });
                }

                // Status Filter Button Quick Toggles
                const statusBtns = {
                    all: document.getElementById('filterStatusAll'),
                    lumpat: document.getElementById('filterStatusLumpat'),
                    lempang: document.getElementById('filterStatusLempang'),
                    ngorondang: document.getElementById('filterStatusNgorondang')
                };

                function setStatusActive(key) {
                    currentStatusFilter = key;
                    Object.keys(statusBtns).forEach(k => {
                        const btn = statusBtns[k];
                        if (!btn) return;
                        if (k === key) {
                            btn.className = 'px-2 py-1 rounded-lg text-[10px] font-black transition bg-white text-gray-900 shadow-xs';
                        } else {
                            btn.className = 'px-2 py-1 rounded-lg text-[10px] font-bold transition text-gray-600 hover:text-gray-900';
                        }
                    });
                    applyMapFilters();
                }

                Object.keys(statusBtns).forEach(k => {
                    const btn = statusBtns[k];
                    if (btn) {
                        btn.addEventListener('click', () => setStatusActive(k));
                    }
                });

                // Reset Button Listener
                const btnResetFloating = document.getElementById('btnResetMapFloating');
                if (btnResetFloating) {
                    btnResetFloating.addEventListener('click', function() {
                        currentBidangFilter = '';
                        currentStatusFilter = 'all';
                        if (floatingBidangSelect) floatingBidangSelect.value = '';
                        if (floatingJumpSelect) floatingJumpSelect.value = '';
                        setStatusActive('all');
                        if (geojsonLayer) {
                            map.fitBounds(geojsonLayer.getBounds(), { padding: [15, 15] });
                        } else {
                            map.setView([-6.9175, 107.6191], 8.5);
                        }
                        map.closePopup();
                    });
                }
            }

            document.addEventListener('DOMContentLoaded', initializeJabarMap);
            if (document.readyState === 'complete' || document.readyState === 'interactive') {
                setTimeout(initializeJabarMap, 200);
            }
        </script>
    @endpush
</x-app-layout>
