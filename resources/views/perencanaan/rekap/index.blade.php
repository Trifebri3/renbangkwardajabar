<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-2 text-xs text-gray-500 mb-1">
                    <span>Perencanaan</span>
                    <span>/</span>
                    <span class="font-semibold text-gray-800">Rekapitulasi</span>
                </div>
                <div class="flex items-center space-x-3">
                    <h1 class="font-bold text-xl sm:text-2xl text-gray-900 leading-tight">
                        Rekapitulasi Perencanaan
                    </h1>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-100 text-gray-800 border border-gray-300">
                        Readonly Pimpinan & Renbang
                    </span>
                </div>
                <p class="text-xs text-gray-500 mt-1">
                    Dashboard analitik, statistik alokasi anggaran, dan matriks rekapitulasi seluruh program kerja Kwarda Jawa Barat.
                </p>
            </div>

            <div class="flex items-center space-x-2 print:hidden">
                <a href="{{ route('perencanaan.rekap.export-excel', request()->query()) }}"
                   class="inline-flex items-center px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs sm:text-sm font-bold rounded-xl transition shadow-xs">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export Excel
                </a>
                <a href="{{ route('perencanaan.rekap.print', request()->query()) }}" target="_blank"
                   class="inline-flex items-center px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white text-xs sm:text-sm font-bold rounded-xl transition shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Cetak Format PDF
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- ================= 1. KARTU METRIK EKSEKUTIF (5 STAT CARDS) ================= -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-3.5 sm:gap-4">
                <!-- Card 1: Total Anggaran Usulan -->
                <div class="bg-white rounded-2xl p-4.5 border border-gray-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Total Usulan Anggaran</span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-800 border border-gray-200">
                                {{ $summary['total_program'] }} Program
                            </span>
                        </div>
                        <div class="text-base sm:text-lg lg:text-xl font-black text-gray-900 mt-2 truncate" title="Rp {{ number_format($summary['total_anggaran_usulan'], 0, ',', '.') }}">
                            Rp {{ number_format($summary['total_anggaran_usulan'], 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="text-[10px] text-gray-500 mt-2 pt-2 border-t border-gray-100">
                        Total kebutuhan belanja perencanaan
                    </div>
                </div>

                <!-- Card 2: Alokasi Dana NPHD -->
                <div class="bg-white rounded-2xl p-4.5 border border-gray-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Alokasi NPHD</span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-gray-900 text-white">
                                {{ $summary['persen_nphd'] }}% Terpenuhi
                            </span>
                        </div>
                        <div class="text-base sm:text-lg lg:text-xl font-black text-gray-900 mt-2 truncate" title="Rp {{ number_format($summary['total_anggaran_nphd'], 0, ',', '.') }}">
                            Rp {{ number_format($summary['total_anggaran_nphd'], 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="mt-2 pt-2 border-t border-gray-100">
                        <div class="w-full bg-gray-100 rounded-full h-1.5 overflow-hidden">
                            <div class="bg-gray-900 h-1.5 rounded-full" style="width: {{ min(100, $summary['persen_nphd']) }}%"></div>
                        </div>
                        <div class="text-[10px] text-gray-500 mt-1">Dukungan dana hibah Pemprov Jabar</div>
                    </div>
                </div>

                <!-- Card 3: Selisih Non-NPHD -->
                <div class="bg-white rounded-2xl p-4.5 border border-gray-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Kebutuhan Non-NPHD</span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-gray-100 text-gray-700">
                                Mandiri
                            </span>
                        </div>
                        <div class="text-base sm:text-lg lg:text-xl font-black text-gray-900 mt-2 truncate" title="Rp {{ number_format($summary['total_selisih_anggaran'], 0, ',', '.') }}">
                            Rp {{ number_format($summary['total_selisih_anggaran'], 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="text-[10px] text-gray-500 mt-2 pt-2 border-t border-gray-100">
                        Alokasi swakelola, sponsor, &amp; kas
                    </div>
                </div>

                <!-- Card 4: Volume Kegiatan -->
                <div class="bg-white rounded-2xl p-4.5 border border-gray-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Total Kegiatan</span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-800">
                                {{ $summary['total_kegiatan'] }} Rincian
                            </span>
                        </div>
                        <div class="text-base sm:text-lg lg:text-xl font-black text-gray-900 mt-2 truncate">
                            {{ $summary['total_reguler'] }} <span class="text-xs font-normal text-gray-500">Reguler</span> &bull; {{ $summary['total_situasional'] }} <span class="text-xs font-normal text-gray-500">Situasional</span>
                        </div>
                    </div>
                    <div class="text-[10px] text-gray-500 mt-2 pt-2 border-t border-gray-100">
                        Rata-rata: Rp {{ number_format($summary['rata_anggaran_kegiatan'], 0, ',', '.') }} / kegiatan
                    </div>
                </div>

                <!-- Card 5: Sasaran Peserta & Output -->
                <div class="bg-white rounded-2xl p-4.5 border border-gray-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Sasaran Peserta</span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-800">
                                {{ $summary['total_outputs'] }} Output
                            </span>
                        </div>
                        <div class="text-base sm:text-lg lg:text-xl font-black text-gray-900 mt-2 truncate">
                            {{ number_format($summary['total_peserta'], 0, ',', '.') }} <span class="text-xs font-normal text-gray-500">Orang</span>
                        </div>
                    </div>
                    <div class="text-[10px] text-gray-500 mt-2 pt-2 border-t border-gray-100">
                        Biaya: Rp {{ number_format($summary['biaya_per_peserta'], 0, ',', '.') }} / peserta
                    </div>
                </div>
            </div>

            <!-- ================= 2. PANEL VISUAL ANALYTICS (2 GRID COLUMNS) ================= -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                <!-- Kolom Kiri: Komparasi Anggaran Antar Bidang (lg:col-span-7) -->
                <div class="lg:col-span-7 bg-white rounded-2xl p-5 sm:p-6 border border-gray-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-4 border-b border-gray-100 gap-2">
                            <div>
                                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">
                                    Komparasi Alokasi Anggaran Tiap Bidang
                                </h3>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    Perbandingan nilai usulan anggaran belanja dan serapan NPHD per bidang kerja.
                                </p>
                            </div>
                            <span class="text-xs font-bold text-gray-500">
                                {{ count($bidangAnalytics) }} Bidang Terdata
                            </span>
                        </div>

                        <!-- Canvas Grafik Chart.js (Responsive) -->
                        <div class="mt-4" style="position: relative; height: 460px; width: 100%;">
                            <canvas id="bidangBarChart"></canvas>
                        </div>

                        <!-- Breakdown Ranking Bidang -->
                        <div class="mt-5 space-y-3">
                            <div class="text-xs font-bold text-gray-700 uppercase tracking-wider">
                                Rincian Peringkat Anggaran Bidang:
                            </div>

                            <div class="space-y-2.5 max-h-56 overflow-y-auto pr-1">
                                @forelse($bidangAnalytics as $index => $bData)
                                    <div class="p-2.5 rounded-xl border border-gray-100 hover:border-gray-200 hover:bg-gray-50/80 transition">
                                        <div class="flex items-start justify-between gap-3 text-xs">
                                            <div class="flex items-start space-x-2.5 min-w-0">
                                                <span class="w-5 h-5 rounded-full bg-slate-900 text-white font-bold flex items-center justify-center text-[10px] shrink-0 mt-0.5">
                                                    {{ $index + 1 }}
                                                </span>
                                                <div class="min-w-0">
                                                    <a href="{{ route('perencanaan.rekap.index', array_merge(request()->query(), ['bidang_id' => $bData['id']])) }}"
                                                       class="font-bold text-gray-900 hover:text-blue-600 transition block truncate"
                                                       title="{{ $bData['name'] }}">
                                                        {{ $bData['name'] }}
                                                    </a>
                                                    <span class="text-[10px] text-gray-500 font-medium">
                                                        {{ $bData['kegiatan_count'] }} Kegiatan &bull; {{ $bData['program_count'] }} Program
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="text-right shrink-0">
                                                <div class="font-black text-gray-900 text-xs">
                                                    Rp {{ number_format($bData['anggaran_usulan'], 0, ',', '.') }}
                                                </div>
                                                <span class="inline-block text-[10px] font-bold text-slate-600 bg-slate-100 px-1.5 py-0.2 rounded mt-0.5">
                                                    {{ $bData['persentase'] }}% dari Pagu
                                                </span>
                                            </div>
                                        </div>
                                        <!-- Progress bar -->
                                        <div class="w-full bg-gray-100 rounded-full h-1.5 mt-2 overflow-hidden flex">
                                            <div class="bg-slate-900 h-1.5 rounded-full" style="width: {{ min(100, $bData['persentase']) }}%"></div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-xs text-gray-400 italic py-2">Belum ada usulan kegiatan per bidang.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Distribusi Jadwal Bulanan & Status (lg:col-span-5) -->
                <div class="lg:col-span-5 space-y-6">

                    <!-- Kartu Distribusi Waktu (Bulan Pelaksanaan) -->
                    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-gray-200 shadow-sm">
                        <div class="pb-3 border-b border-gray-100">
                            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">
                                Distribusi Jadwal Kegiatan (Bulan)
                            </h3>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Persebaran jadwal pelaksanaan kegiatan sepanjang tahun anggaran.
                            </p>
                        </div>

                        <!-- Canvas Grafik Garis/Batang Chart.js -->
                        <div class="mt-4" style="position: relative; height: 180px; width: 100%;">
                            <canvas id="monthlyActivityChart"></canvas>
                        </div>
                    </div>

                    <!-- Kartu Statistik Status Usulan Membulat & Warna-Warni -->
                    <div class="bg-white rounded-3xl p-5 sm:p-6 border border-gray-200 shadow-sm">
                        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                            <div>
                                <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider">
                                    Proporsi Status Usulan &amp; Dokumen
                                </h3>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    Komposisi verifikasi program kerja dan kelengkapan dokumen TOR.
                                </p>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-gray-100 text-gray-800">
                                {{ $summary['total_program'] }} Program
                            </span>
                        </div>

                        <!-- Diagram Membulat (Doughnut Chart) & Statistik Warna-Warni -->
                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-12 gap-5 items-center">
                            <!-- Donut Chart Membulat di Sisi Kiri -->
                            <div class="sm:col-span-5 flex flex-col items-center justify-center">
                                <div class="relative w-36 h-36">
                                    <canvas id="statusDoughnutChart"></canvas>
                                    <!-- Angka Tengah Membulat -->
                                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                        <span class="text-2xl font-black text-gray-900 leading-none">
                                            {{ $summary['total_program'] }}
                                        </span>
                                        <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                                            Total
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Indikator Warna-Warni Membulat di Sisi Kanan -->
                            <div class="sm:col-span-7 grid grid-cols-2 gap-2.5">
                                <!-- 1. Disetujui (Hijau) -->
                                <div class="p-2.5 rounded-2xl bg-emerald-50/80 border border-emerald-200 flex items-center space-x-2.5">
                                    <div class="w-8 h-8 rounded-full bg-emerald-500 text-white flex items-center justify-center font-black text-xs shrink-0 shadow-sm">
                                        {{ $statusAnalytics['disetujui'] }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-[11px] font-bold text-emerald-950 truncate">Disetujui</div>
                                        <div class="text-[9px] text-emerald-700 truncate">Tervalidasi</div>
                                    </div>
                                </div>

                                <!-- 2. Proses Review (Biru) -->
                                <div class="p-2.5 rounded-2xl bg-sky-50/80 border border-sky-200 flex items-center space-x-2.5">
                                    <div class="w-8 h-8 rounded-full bg-sky-500 text-white flex items-center justify-center font-black text-xs shrink-0 shadow-sm">
                                        {{ $statusAnalytics['review'] }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-[11px] font-bold text-sky-950 truncate">Review</div>
                                        <div class="text-[9px] text-sky-700 truncate">Dalam Telaah</div>
                                    </div>
                                </div>

                                <!-- 3. Perlu Revisi (Oranye/Amber) -->
                                <div class="p-2.5 rounded-2xl bg-amber-50/80 border border-amber-200 flex items-center space-x-2.5">
                                    <div class="w-8 h-8 rounded-full bg-amber-500 text-white flex items-center justify-center font-black text-xs shrink-0 shadow-sm">
                                        {{ $statusAnalytics['revisi'] }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-[11px] font-bold text-amber-950 truncate">Revisi</div>
                                        <div class="text-[9px] text-amber-700 truncate">Perlu Perbaikan</div>
                                    </div>
                                </div>

                                <!-- 4. Draft / Pengisian (Ungu/Violet) -->
                                <div class="p-2.5 rounded-2xl bg-purple-50/80 border border-purple-200 flex items-center space-x-2.5">
                                    <div class="w-8 h-8 rounded-full bg-purple-500 text-white flex items-center justify-center font-black text-xs shrink-0 shadow-sm">
                                        {{ $statusAnalytics['draft'] }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-[11px] font-bold text-purple-950 truncate">Draft</div>
                                        <div class="text-[9px] text-purple-700 truncate">Belum Diajukan</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Progress Membulat Kelengkapan Lampiran TOR -->
                        <div class="mt-4 pt-3 border-t border-gray-100">
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <div class="flex items-center space-x-1.5">
                                    <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                                    <span class="font-bold text-gray-800">Kelengkapan Berkas TOR:</span>
                                </div>
                                <span class="font-black text-teal-700">
                                    {{ $summary['total_has_tor'] }} / {{ $summary['total_kegiatan'] }} Kegiatan ({{ $summary['total_kegiatan'] > 0 ? round(($summary['total_has_tor'] / $summary['total_kegiatan']) * 100) : 0 }}%)
                                </span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden p-0.5 border border-gray-200">
                                <div class="bg-gradient-to-r from-teal-500 to-emerald-500 h-1.5 rounded-full transition-all duration-500"
                                     style="width: {{ $summary['total_kegiatan'] > 0 ? round(($summary['total_has_tor'] / $summary['total_kegiatan']) * 100) : 0 }}%"></div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- ================= 3. KOTAK FILTER & PENCARIAN DINAMIS ================= -->
            <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm print:hidden">
                <form method="GET" action="{{ route('perencanaan.rekap.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end text-sm">
                    <div>
                        <label class="block font-bold text-gray-800 text-xs mb-1.5">Periode Perencanaan</label>
                        <select name="period_id" onchange="this.form.submit()"
                                class="w-full text-sm rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5 bg-white">
                            @foreach($periods as $p)
                                <option value="{{ $p->id }}" {{ $selectedPeriodId == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }} ({{ $p->start_year }}-{{ $p->end_year }}) {{ $p->is_active ? '(Aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-gray-800 text-xs mb-1.5">Pilih Bidang Kerja</label>
                        <select name="bidang_id" onchange="this.form.submit()"
                                class="w-full text-sm rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5 bg-white">
                            <option value="">Semua Bidang Kwarda</option>
                            @foreach($bidangs as $b)
                                <option value="{{ $b->id }}" {{ $selectedBidangId == $b->id ? 'selected' : '' }}>
                                    {{ $b->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-gray-800 text-xs mb-1.5">Sifat / Kategori Kegiatan</label>
                        <select name="kategori" onchange="this.form.submit()"
                                class="w-full text-sm rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5 bg-white">
                            <option value="" {{ empty($kategori) ? 'selected' : '' }}>Semua Jenis Kegiatan</option>
                            <option value="reguler" {{ $kategori === 'reguler' ? 'selected' : '' }}>Hanya Kegiatan Reguler</option>
                            <option value="situasional" {{ $kategori === 'situasional' ? 'selected' : '' }}>Hanya Situasional / Kondisional</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-gray-800 text-xs mb-1.5">Pencarian Nama / Tempat</label>
                        <div class="flex items-center space-x-2">
                            <input type="text" name="q" value="{{ $search }}" placeholder="Cari kegiatan, lokasi, PIC..."
                                   class="w-full text-sm rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5">
                            <button type="submit" class="px-4 py-2.5 bg-gray-900 hover:bg-gray-800 text-white font-bold rounded-xl text-sm transition">
                                Cari
                            </button>
                            @if(!empty($search) || !empty($selectedBidangId) || !empty($kategori))
                                <a href="{{ route('perencanaan.rekap.index', ['period_id' => $selectedPeriodId]) }}"
                                   class="px-3 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl text-xs transition whitespace-nowrap" title="Reset Filter">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </div>
                </form>

                <!-- Status Filter Aktif -->
                @if(!empty($selectedBidang) || !empty($kategori) || !empty($search))
                    <div class="mt-4 pt-3 border-t border-gray-100 flex flex-wrap items-center gap-2 text-xs">
                        <span class="font-bold text-gray-500">Filter Aktif:</span>
                        @if($selectedBidang)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-gray-100 text-gray-800 border border-gray-300">
                                Bidang: {{ $selectedBidang->name }}
                                <a href="{{ route('perencanaan.rekap.index', array_merge(request()->query(), ['bidang_id' => null])) }}" class="ml-1.5 text-gray-500 hover:text-gray-900 font-bold">&times;</a>
                            </span>
                        @endif
                        @if($kategori)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-gray-100 text-gray-800 border border-gray-300">
                                Kategori: {{ $kategori === 'situasional' ? 'Situasional / Kondisional' : 'Reguler' }}
                                <a href="{{ route('perencanaan.rekap.index', array_merge(request()->query(), ['kategori' => null])) }}" class="ml-1.5 text-gray-500 hover:text-gray-900 font-bold">&times;</a>
                            </span>
                        @endif
                        @if($search)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-gray-100 text-gray-800 border border-gray-300">
                                Kata Kunci: "{{ $search }}"
                                <a href="{{ route('perencanaan.rekap.index', array_merge(request()->query(), ['q' => null])) }}" class="ml-1.5 text-gray-500 hover:text-gray-900 font-bold">&times;</a>
                            </span>
                        @endif
                    </div>
                @endif
            </div>

            <!-- ================= 4. TABEL MATRIKS REKAPITULASI ================= -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-200 bg-gray-50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold text-gray-900">
                            Matriks Rekap Perencanaan Kerja &amp; Anggaran
                        </h2>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Rincian jadwal, penanggung jawab, sasaran output, anggaran kegiatan, serta catatan verifikasi Renbang.
                        </p>
                    </div>

                    <!-- Quick Filter Buttons (Pills Cepat) -->
                    <div class="flex items-center space-x-2 text-xs">
                        <a href="{{ route('perencanaan.rekap.index', array_merge(request()->query(), ['kategori' => null])) }}"
                           class="px-3 py-1.5 rounded-xl font-bold transition {{ empty($kategori) ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-50' }}">
                            Semua ({{ $summary['total_kegiatan'] }})
                        </a>
                        <a href="{{ route('perencanaan.rekap.index', array_merge(request()->query(), ['kategori' => 'reguler'])) }}"
                           class="px-3 py-1.5 rounded-xl font-bold transition {{ $kategori === 'reguler' ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-50' }}">
                            Reguler ({{ $summary['total_reguler'] }})
                        </a>
                        <a href="{{ route('perencanaan.rekap.index', array_merge(request()->query(), ['kategori' => 'situasional'])) }}"
                           class="px-3 py-1.5 rounded-xl font-bold transition {{ $kategori === 'situasional' ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-50' }}">
                            Situasional ({{ $summary['total_situasional'] }})
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-gray-100 text-gray-800 uppercase tracking-wider font-bold border-b border-gray-300 text-[11px]">
                                <th scope="col" class="py-3 px-3 w-10 text-center border-r border-gray-200">No</th>
                                <th scope="col" class="py-3 px-3 w-48 border-r border-gray-200">Bidang Pelaksana</th>
                                <th scope="col" class="py-3 px-4 w-64 border-r border-gray-200">Program Kerja &amp; PIC</th>
                                <th scope="col" class="py-3 px-4 w-64 border-r border-gray-200">Rincian Kegiatan</th>
                                <th scope="col" class="py-3 px-3 w-44 border-r border-gray-200">Waktu &amp; Lokasi</th>
                                <th scope="col" class="py-3 px-3 w-48 border-r border-gray-200">Sasaran &amp; Peserta</th>
                                <th scope="col" class="py-3 px-3 w-44 border-r border-gray-200 text-right">Alokasi Anggaran</th>
                                <th scope="col" class="py-3 px-4 w-52">Catatan / Review</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @php $rowNumber = $programs->firstItem() ?? 1; @endphp
                            @forelse($programs as $prog)
                                @php
                                    $kegiatans = $prog->kegiatans;
                                    $kegCount = max(1, $kegiatans->count());
                                @endphp

                                @if($kegiatans->isEmpty())
                                    <tr class="hover:bg-gray-50/70 transition">
                                        <td class="py-3.5 px-3 text-center font-bold text-gray-500 border-r border-gray-200 align-top">
                                            {{ $rowNumber++ }}
                                        </td>
                                        <td class="py-3.5 px-3 border-r border-gray-200 align-top">
                                            <div class="font-bold text-gray-900 text-xs">{{ $prog->bidang?->name ?? '-' }}</div>
                                            <div class="text-[10px] text-gray-500 font-mono mt-0.5">Kode: {{ $prog->bidang?->code ?? '-' }}</div>
                                        </td>
                                        <td class="py-3.5 px-4 border-r border-gray-200 align-top">
                                            <div class="font-bold text-gray-900 text-xs">{{ $prog->name }}</div>
                                            @if($prog->person_in_charge)
                                                <div class="text-[11px] text-gray-600 mt-1">
                                                    <span class="font-semibold text-gray-700">PIC:</span> {{ $prog->person_in_charge }}
                                                </div>
                                            @endif
                                            @if($prog->hasTor())
                                                <div class="mt-1.5">
                                                    <a href="{{ route('perencanaan.program.tor.download', $prog) }}"
                                                       class="inline-flex items-center text-[10px] font-bold text-gray-800 bg-gray-100 hover:bg-gray-200 px-2 py-0.5 rounded border border-gray-300 print:hidden">
                                                        Dokumen TOR Ada
                                                    </a>
                                                </div>
                                            @endif
                                        </td>
                                        <td colspan="4" class="py-3.5 px-4 text-center text-gray-400 italic border-r border-gray-200 align-middle">
                                            Belum ada rincian kegiatan yang ditambahkan untuk program ini.
                                        </td>
                                        <td class="py-3.5 px-4 align-top text-gray-600">
                                            {{ $prog->catatan_review ?: '-' }}
                                        </td>
                                    </tr>
                                @else
                                    @foreach($kegiatans as $kIndex => $keg)
                                        <tr class="hover:bg-gray-50/70 transition {{ $kIndex === 0 ? 'border-t-2 border-gray-300' : '' }}">
                                            @if($kIndex === 0)
                                                <td rowspan="{{ $kegCount }}" class="py-3.5 px-3 text-center font-bold text-gray-500 border-r border-gray-200 align-top bg-white">
                                                    {{ $rowNumber++ }}
                                                </td>
                                                <td rowspan="{{ $kegCount }}" class="py-3.5 px-3 border-r border-gray-200 align-top bg-white">
                                                    <div class="font-bold text-gray-900 text-xs">{{ $prog->bidang?->name ?? '-' }}</div>
                                                    <div class="text-[10px] text-gray-500 font-mono mt-0.5">Kode: {{ $prog->bidang?->code ?? '-' }}</div>
                                                </td>
                                                <td rowspan="{{ $kegCount }}" class="py-3.5 px-4 border-r border-gray-200 align-top bg-white">
                                                    <div class="font-bold text-gray-900 text-xs">{{ $prog->name }}</div>
                                                    @if($prog->person_in_charge)
                                                        <div class="text-[11px] text-gray-600 mt-1">
                                                            <span class="font-semibold text-gray-700">PIC:</span> {{ $prog->person_in_charge }}
                                                        </div>
                                                    @endif
                                                    @if($prog->hasTor())
                                                        <div class="mt-1.5">
                                                            <a href="{{ route('perencanaan.program.tor.download', $prog) }}"
                                                               class="inline-flex items-center text-[10px] font-bold text-gray-800 bg-gray-100 hover:bg-gray-200 px-2 py-0.5 rounded border border-gray-300 print:hidden">
                                                                Dokumen TOR Ada
                                                            </a>
                                                        </div>
                                                    @endif
                                                </td>
                                            @endif

                                            <!-- Rincian Kegiatan -->
                                            <td class="py-3.5 px-4 border-r border-gray-200 align-top">
                                                <div class="font-bold text-gray-900 text-xs">{{ $keg->name }}</div>
                                                @if($keg->is_situasional)
                                                    <div class="mt-1">
                                                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-gray-900 text-white uppercase tracking-wider">
                                                            SITUASIONAL / KONDISIONAL
                                                        </span>
                                                    </div>
                                                @endif
                                                @if($keg->hasTor())
                                                    <div class="mt-1">
                                                        <a href="{{ route('perencanaan.kegiatan.tor.download', $keg) }}"
                                                           class="inline-flex items-center text-[10px] font-medium text-gray-700 hover:underline print:hidden">
                                                            Lampiran TOR Kegiatan
                                                        </a>
                                                    </div>
                                                @endif
                                            </td>

                                            <!-- Waktu & Lokasi -->
                                            <td class="py-3.5 px-3 border-r border-gray-200 align-top">
                                                <div class="font-semibold text-gray-900">
                                                    {{ $keg->bulan_pelaksanaan ?: ($keg->is_situasional ? 'Kondisional / Sewaktu-waktu' : '-') }}
                                                </div>
                                                <div class="text-[11px] text-gray-500 mt-0.5">
                                                    {{ $keg->tempat ?: '-' }}
                                                </div>
                                            </td>

                                            <!-- Sasaran & Peserta -->
                                            <td class="py-3.5 px-3 border-r border-gray-200 align-top">
                                                <div class="font-bold text-gray-900">
                                                    {{ number_format($keg->target_peserta, 0, ',', '.') }} Orang
                                                </div>
                                                @if($keg->outputs->isNotEmpty())
                                                    <div class="mt-1.5 space-y-1">
                                                        @foreach($keg->outputs as $output)
                                                            <div class="text-[11px] text-gray-600 leading-tight">
                                                                &bull; {{ $output->indikator }} ({{ rtrim(rtrim(number_format($output->target, 2, ',', '.'), '0'), ',') }} {{ $output->satuan }})
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </td>

                                            <!-- Anggaran -->
                                            <td class="py-3.5 px-3 border-r border-gray-200 align-top text-right">
                                                @if($keg->is_situasional)
                                                    <div class="text-[10px] font-semibold text-gray-500">Anggaran:</div>
                                                    <div class="font-bold text-gray-900 text-xs">
                                                        Rp {{ number_format($keg->anggaran_usulan, 0, ',', '.') }}
                                                    </div>
                                                @else
                                                    <div class="text-[10px] font-semibold text-gray-500">Usulan:</div>
                                                    <div class="font-bold text-gray-900 text-xs">
                                                        Rp {{ number_format($keg->anggaran_usulan, 0, ',', '.') }}
                                                    </div>
                                                    <div class="text-[10px] text-gray-500 mt-1">
                                                        NPHD: Rp {{ number_format($keg->anggaran_nphd, 0, ',', '.') }}
                                                    </div>
                                                    @if($keg->selisih_anggaran > 0)
                                                        <div class="text-[10px] font-semibold text-gray-700">
                                                            Selisih: Rp {{ number_format($keg->selisih_anggaran, 0, ',', '.') }}
                                                        </div>
                                                    @endif
                                                @endif
                                            </td>

                                            <!-- Catatan / Review -->
                                            <td class="py-3.5 px-4 align-top text-gray-600">
                                                @if($prog->catatan_review)
                                                    <div class="mb-1">
                                                        <span class="font-semibold text-gray-800">Catatan Review:</span>
                                                        <p class="text-[11px] text-gray-600 mt-0.5">{{ $prog->catatan_review }}</p>
                                                    </div>
                                                @endif

                                                @if($keg->keterangan_anggaran)
                                                    <div>
                                                        <span class="font-semibold text-gray-800">Sumber Anggaran:</span>
                                                        <p class="text-[11px] text-gray-500 mt-0.5">{{ $keg->keterangan_anggaran }}</p>
                                                    </div>
                                                @endif

                                                @if(!$prog->catatan_review && !$keg->keterangan_anggaran)
                                                    <span class="text-gray-400">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            @empty
                                <tr>
                                    <td colspan="8" class="py-12 text-center text-gray-400">
                                        <div class="text-base font-bold text-gray-700 mb-1">Belum Ada Data Rekapitulasi</div>
                                        <p class="text-xs text-gray-500">Tidak ada data program atau kegiatan yang sesuai dengan filter yang dipilih.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if($programs->isNotEmpty())
                            <tfoot>
                                <tr class="bg-gray-100 font-bold text-gray-900 border-t-2 border-gray-300 text-xs">
                                    <td colspan="5" class="py-3.5 px-4 text-right uppercase tracking-wider border-r border-gray-200">
                                        Total Keseluruhan:
                                    </td>
                                    <td class="py-3.5 px-3 border-r border-gray-200 font-bold">
                                        {{ number_format($summary['total_peserta'], 0, ',', '.') }} Orang
                                    </td>
                                    <td class="py-3.5 px-3 text-right border-r border-gray-200">
                                        <div class="text-xs font-black text-gray-900">
                                            Rp {{ number_format($summary['total_anggaran_usulan'], 0, ',', '.') }}
                                        </div>
                                        <div class="text-[10px] text-gray-600 font-normal">
                                            NPHD: Rp {{ number_format($summary['total_anggaran_nphd'], 0, ',', '.') }}
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-[11px] text-gray-500 font-normal">
                                        {{ $summary['total_program'] }} Program &bull; {{ $summary['total_kegiatan'] }} Kegiatan
                                    </td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>

                <!-- Pagination Navigasi -->
                @if($programs->hasPages())
                    <div class="px-5 py-4 border-t border-gray-200 bg-gray-50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="text-xs text-gray-600 font-medium">
                            Menampilkan <span class="font-bold text-gray-900">{{ $programs->firstItem() }}</span> sampai <span class="font-bold text-gray-900">{{ $programs->lastItem() }}</span> dari total <span class="font-bold text-gray-900">{{ $programs->total() }}</span> Program Kerja Terdaftar
                        </div>
                        <div>
                            {{ $programs->links() }}
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>

    <!-- ================= 5. SCRIPT INISIALISASI CHART.JS ================= -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const bidangData = @json($bidangAnalytics);
            const monthlyData = @json($monthlyAnalytics);
            const statusData = @json($statusAnalytics);

            // 1. Chart Komparasi Anggaran Bidang (Horizontal Bar Chart)
            const ctxBidang = document.getElementById('bidangBarChart');
            if (ctxBidang && bidangData.length > 0) {
                new Chart(ctxBidang, {
                    type: 'bar',
                    data: {
                        labels: bidangData.map(b => b.display_name || b.short_name || b.name),
                        datasets: [
                            {
                                label: 'Anggaran Usulan (Rp)',
                                data: bidangData.map(b => b.anggaran_usulan),
                                backgroundColor: '#0f172a', // Slate 900
                                borderRadius: 4,
                                barPercentage: 0.85,
                                categoryPercentage: 0.85,
                            },
                            {
                                label: 'Alokasi NPHD (Rp)',
                                data: bidangData.map(b => b.anggaran_nphd),
                                backgroundColor: '#94a3b8', // Slate 400
                                borderRadius: 4,
                                barPercentage: 0.85,
                                categoryPercentage: 0.85,
                            }
                        ]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        layout: {
                            padding: {
                                left: 10,
                                right: 15,
                                top: 5,
                                bottom: 5
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    font: { size: 11, weight: 'bold' },
                                    boxWidth: 12,
                                    color: '#334155'
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    title: function (items) {
                                        const idx = items[0].dataIndex;
                                        return bidangData[idx].name;
                                    },
                                    label: function (context) {
                                        return context.dataset.label + ': Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { color: '#f1f5f9' },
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
                                    autoSkip: false,
                                    font: { size: 10, weight: '600' },
                                    color: '#0f172a'
                                }
                            }
                        }
                    }
                });
            }

            // 2. Chart Distribusi Bulanan Kegiatan (Vertical Bar Chart)
            const ctxMonthly = document.getElementById('monthlyActivityChart');
            if (ctxMonthly && monthlyData.length > 0) {
                new Chart(ctxMonthly, {
                    type: 'bar',
                    data: {
                        labels: monthlyData.map(m => m.month.substring(0, 3)),
                        datasets: [{
                            label: 'Jumlah Kegiatan',
                            data: monthlyData.map(m => m.count),
                            backgroundColor: '#1f2937',
                            borderRadius: 4,
                            barThickness: 16,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    title: function (items) {
                                        const idx = items[0].dataIndex;
                                        return monthlyData[idx].month;
                                    },
                                    label: function (context) {
                                        const idx = context.dataIndex;
                                        const item = monthlyData[idx];
                                        return [
                                            'Kegiatan: ' + item.count,
                                            'Estimasi Anggaran: Rp ' + new Intl.NumberFormat('id-ID').format(item.anggaran)
                                        ];
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { font: { size: 10, weight: 'bold' } }
                            },
                            y: {
                                beginAtZero: true,
                                grid: { color: '#f3f4f6' },
                                ticks: { stepSize: 1, font: { size: 10 } }
                            }
                        }
                    }
                });
            }

            // 3. Chart Status Usulan Program (Doughnut Chart Membulat & Warna-Warni)
            const ctxStatus = document.getElementById('statusDoughnutChart');
            if (ctxStatus) {
                const totalProg = (statusData.disetujui || 0) + (statusData.review || 0) + (statusData.revisi || 0) + (statusData.draft || 0);
                const chartData = totalProg > 0
                    ? [statusData.disetujui || 0, statusData.review || 0, statusData.revisi || 0, statusData.draft || 0]
                    : [0, 0, 0, 1];
                const chartColors = totalProg > 0
                    ? ['#10b981', '#0ea5e9', '#f59e0b', '#8b5cf6']
                    : ['#e5e7eb', '#e5e7eb', '#e5e7eb', '#e5e7eb'];

                new Chart(ctxStatus, {
                    type: 'doughnut',
                    data: {
                        labels: ['Disetujui', 'Proses Review', 'Perlu Revisi', 'Draft / Pengisian'],
                        datasets: [{
                            data: chartData,
                            backgroundColor: chartColors,
                            hoverBackgroundColor: ['#059669', '#0284c7', '#d97706', '#7c3aed'],
                            borderWidth: 2,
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
                                enabled: totalProg > 0,
                                callbacks: {
                                    label: function (context) {
                                        return context.label + ': ' + context.raw + ' Program';
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>
