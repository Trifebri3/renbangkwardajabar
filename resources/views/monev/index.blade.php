<x-app-layout>
    <div class="p-4 sm:p-6 lg:p-8 max-w-7xl mx-auto space-y-6">

        <!-- ================= TOP HEADER & PERIODE SELECTOR ================= -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-white p-6 rounded-3xl border border-gray-200 shadow-sm">
            <div>
                <div class="flex items-center space-x-2">
                    <span class="px-2.5 py-1 text-[11px] font-extrabold uppercase tracking-wider rounded-lg {{ $isMonevPhaseActive ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-amber-100 text-amber-800 border border-amber-300' }}">
                        {{ $isMonevPhaseActive ? 'Fase Monev & Pelaporan Aktif' : 'Fase Monev Ditutup' }}
                    </span>
                    <span class="text-xs text-gray-400 font-bold">•</span>
                    <span class="text-xs font-semibold text-gray-500">Kwarda Jawa Barat</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-gray-900 mt-1 tracking-tight">
                    Monitoring &amp; Evaluasi Pelaksanaan
                </h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">
                    Komparasi realisasi anggaran, peserta, waktu, tempat, dan capaian target kegiatan terhadap perencanaan awal.
                </p>
            </div>

            <!-- Filter Periode & Bidang -->
            <form method="GET" action="{{ route('monev.index') }}" class="flex flex-wrap items-center gap-3">
                @if($filterStatus)
                    <input type="hidden" name="status" value="{{ $filterStatus }}">
                @endif
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-wider text-gray-400 mb-1">Periode Perencanaan</label>
                    <select name="period_id" onchange="this.form.submit()" class="text-xs font-bold rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900 py-2 px-3 bg-gray-50 shadow-xs">
                        @foreach($periods as $p)
                            <option value="{{ $p->id }}" {{ $activePeriod && $activePeriod->id === $p->id ? 'selected' : '' }}>
                                {{ $p->name }} {{ $p->is_active ? '(Aktif)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                @if(auth()->user()->hasRole(['admin', 'staf-renbang', 'pimpinan-kwarda']))
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-wider text-gray-400 mb-1">Filter Bidang</label>
                        <select name="bidang_id" onchange="this.form.submit()" class="text-xs font-bold rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900 py-2 px-3 bg-gray-50 shadow-xs">
                            <option value="">Semua Bidang Kwarda</option>
                            @foreach($accessibleBidangs as $b)
                                <option value="{{ $b->id }}" {{ $selectedBidangId == $b->id ? 'selected' : '' }}>
                                    {{ $b->code }} - {{ $b->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </form>
        </div>

        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-300 rounded-2xl text-emerald-900 text-sm font-semibold flex items-center justify-between">
                <div>{{ session('success') }}</div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 font-bold ml-4">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 bg-rose-50 border border-rose-300 rounded-2xl text-rose-900 text-sm font-semibold flex items-center justify-between">
                <div>{{ session('error') }}</div>
                <button type="button" onclick="this.parentElement.remove()" class="text-rose-700 hover:text-rose-900 font-bold ml-4">&times;</button>
            </div>
        @endif

        <!-- ================= BANNER FASE MONEV UNTUK ADMIN / RENBANG ================= -->
        @if(auth()->user()->can('perencanaan.periode.edit') && $activePeriod)
            <div class="p-5 rounded-3xl border {{ $isMonevPhaseActive ? 'bg-emerald-500/10 border-emerald-300' : 'bg-amber-500/10 border-amber-300' }} flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex items-start space-x-3.5">
                    <div class="w-10 h-10 rounded-2xl {{ $isMonevPhaseActive ? 'bg-emerald-600 text-white' : 'bg-amber-600 text-white' }} flex items-center justify-center font-black shrink-0 text-sm shadow-sm">
                        {{ $isMonevPhaseActive ? 'ON' : 'OFF' }}
                    </div>
                    <div>
                        <div class="text-xs font-black uppercase tracking-wider {{ $isMonevPhaseActive ? 'text-emerald-900' : 'text-amber-900' }}">
                            Kontrol Fase Pelaporan Monev Periode {{ $activePeriod->name }}
                        </div>
                        <p class="text-xs text-gray-600 mt-0.5 max-w-2xl leading-relaxed">
                            {{ $isMonevPhaseActive
                                ? 'Fase pelaporan sedang DIBUKA. Seluruh bidang pelaksana diwajibkan mengisi realisasi kegiatan, capaian output, penyerapan anggaran, dan dokumentasi.'
                                : 'Fase pelaporan sedang DITUTUP. Aktifkan fase ini untuk mewajibkan bidang-bidang menyerahkan laporan realisasi dan evaluasi kegiatan.' }}
                        </p>
                    </div>
                </div>

                <form action="{{ route('perencanaan.periode.toggle-monev', $activePeriod) }}" method="POST" class="shrink-0">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl text-xs font-black tracking-wide transition shadow-sm {{ $isMonevPhaseActive ? 'bg-rose-600 hover:bg-rose-700 text-white' : 'bg-emerald-700 hover:bg-emerald-800 text-white' }}">
                        {{ $isMonevPhaseActive ? 'Tutup Fase Pelaporan' : 'Aktifkan Fase Pelaporan' }}
                    </button>
                </form>
            </div>
        @endif

        <!-- ================= 4 KARTU STATISTIK UTAMA (MEMBULAT & WARNA-WARNI) ================= -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Kartu 1: Total Kegiatan -->
            <div class="bg-gradient-to-br from-slate-900 to-gray-800 text-white p-5 rounded-3xl shadow-sm relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-300">Total Kegiatan</span>
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-white/20 text-white">Target Kerja</span>
                </div>
                <div class="mt-3 text-3xl font-black">{{ number_format($totalKegiatan) }}</div>
                <div class="text-xs text-gray-400 mt-1 font-medium">Kegiatan direncanakan di periode ini</div>
            </div>

            <!-- Kartu 2: Sudah Dilaporkan (Hijau) -->
            <div class="bg-gradient-to-br from-emerald-600 to-teal-700 text-white p-5 rounded-3xl shadow-sm relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-100">Sudah Dilaporkan</span>
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-emerald-950/40 text-emerald-200">{{ $persentaseLapor }}%</span>
                </div>
                <div class="mt-3 text-3xl font-black">{{ number_format($totalSudahLapor) }}</div>
                <div class="text-xs text-emerald-100/80 mt-1 font-medium">Realisasi &amp; dokumentasi terisi</div>
            </div>

            <!-- Kartu 3: Belum Dilaporkan / Wajib Lapor (Merah/Amber) -->
            <div class="bg-gradient-to-br from-amber-500 to-orange-600 text-white p-5 rounded-3xl shadow-sm relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-100">Wajib Lapor</span>
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-amber-950/40 text-amber-200">
                        {{ $totalKegiatan > 0 ? round(($totalBelumLapor / $totalKegiatan) * 100) : 0 }}%
                    </span>
                </div>
                <div class="mt-3 text-3xl font-black">{{ number_format($totalBelumLapor) }}</div>
                <div class="text-xs text-amber-100/80 mt-1 font-medium">Menunggu laporan dari bidang</div>
            </div>

            <!-- Kartu 4: Tingkat Penyerapan Anggaran (Biru/Indigo) -->
            <div class="bg-gradient-to-br from-indigo-600 to-blue-700 text-white p-5 rounded-3xl shadow-sm relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-indigo-100">Penyerapan Anggaran</span>
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-indigo-950/40 text-indigo-200">{{ $persentasePenyerapan }}%</span>
                </div>
                <div class="mt-3 text-3xl font-black">{{ $persentasePenyerapan }}%</div>
                <div class="text-xs text-indigo-100/80 mt-1 font-medium">
                    Rp {{ number_format($totalRealisasiAnggaran / 1000000, 1) }} jt terserap
                </div>
            </div>
        </div>

        <!-- ================= RINGKASAN KEUANGAN & PESERTA KOMPARATIF ================= -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <!-- Box 1: Anggaran Rencana vs Realisasi -->
            <div class="bg-white p-5 sm:p-6 rounded-3xl border border-gray-200 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <span class="text-xs font-black uppercase tracking-wider text-gray-500">Komparasi Anggaran</span>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-gray-100 text-gray-700">Rupiah</span>
                </div>
                <div class="space-y-3">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-gray-500">Anggaran Usulan (Rencana):</span>
                        <span class="font-bold text-gray-900">Rp {{ number_format($totalAnggaranRencana, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-gray-500">Alokasi NPHD Kwarda:</span>
                        <span class="font-bold text-gray-900">Rp {{ number_format($totalAnggaranNphd, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-xs pt-2 border-t border-gray-100">
                        <span class="font-bold text-emerald-800">Realisasi Penyerapan Riil:</span>
                        <span class="font-black text-emerald-700 text-sm">Rp {{ number_format($totalRealisasiAnggaran, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-xs pt-2 border-t border-gray-100 bg-gray-50 p-2.5 rounded-xl">
                        <span class="font-semibold text-gray-600">Sisa / Efisiensi Anggaran:</span>
                        <span class="font-black {{ $totalSisaEfisiensi >= 0 ? 'text-gray-900' : 'text-rose-600' }}">
                            Rp {{ number_format($totalSisaEfisiensi, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Box 2: Komparasi Peserta -->
            <div class="bg-white p-5 sm:p-6 rounded-3xl border border-gray-200 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <span class="text-xs font-black uppercase tracking-wider text-gray-500">Komparasi Target Peserta</span>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-gray-100 text-gray-700">Orang / Jiwa</span>
                </div>
                <div class="space-y-3">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-gray-500">Target Peserta Rencana:</span>
                        <span class="font-bold text-gray-900">{{ number_format($totalTargetPeserta) }} Orang</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-gray-500">Realisasi Peserta Hadir:</span>
                        <span class="font-black text-emerald-700 text-sm">{{ number_format($totalRealisasiPeserta) }} Orang</span>
                    </div>
                    <div class="pt-2">
                        <div class="flex justify-between text-[11px] font-bold text-gray-600 mb-1">
                            <span>Ketercapaian Kehadiran</span>
                            <span>{{ $persentasePeserta }}%</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
                            <div class="bg-emerald-600 h-2.5 rounded-full" style="width: {{ min($persentasePeserta, 100) }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Box 3: Petunjuk & Standar Pelaporan -->
            <div class="bg-white p-5 sm:p-6 rounded-3xl border border-gray-200 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="text-xs font-black uppercase tracking-wider text-gray-500 mb-2">Panduan Pengisian Monev</div>
                    <ul class="text-xs text-gray-600 space-y-2">
                        <li class="flex items-start">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 mt-1.5 mr-2 shrink-0"></span>
                            <span>Pilih kegiatan yang telah selesai dilaksanakan atau masuk jadwal pelaksanaan.</span>
                        </li>
                        <li class="flex items-start">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 mt-1.5 mr-2 shrink-0"></span>
                            <span>Masukkan data realisasi riil (waktu, tempat, penyerapan dana, dan peserta).</span>
                        </li>
                        <li class="flex items-start">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 mt-1.5 mr-2 shrink-0"></span>
                            <span>Lampirkan foto kegiatan (otomatis dikompresi) dan berkas LPJ resmi.</span>
                        </li>
                    </ul>
                </div>
                <div class="mt-4 pt-3 border-t border-gray-100 text-[11px] text-gray-500">
                    Status hijau menandakan kegiatan telah tuntas dilaporkan.
                </div>
            </div>
        </div>

        <!-- ================= MATRIKS PERFORMA PELAPORAN PER BIDANG ================= -->
        <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-5 sm:px-6 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
                <div>
                    <h2 class="text-base font-black text-gray-900">Kepatuhan Pelaporan per Bidang Kwarda</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Pantauan progres penyampaian laporan kegiatan dan penyerapan dana masing-masing bidang.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-gray-100/75 text-gray-600 font-bold border-b border-gray-200 uppercase tracking-wider text-[10px]">
                        <tr>
                            <th class="py-3 px-4">Bidang Pelaksana</th>
                            <th class="py-3 px-4 text-center">Kegiatan</th>
                            <th class="py-3 px-4 text-center">Sudah Lapor</th>
                            <th class="py-3 px-4 text-center">Wajib Lapor</th>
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
                                <td colspan="8" class="py-6 text-center text-gray-500">Tidak ada bidang aktif terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ================= DAFTAR KEGIATAN & FORM CEPAT LAPOR ================= -->
        <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-5 sm:px-6 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-base font-black text-gray-900">Daftar Kegiatan Siap Lapor</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Pilih kegiatan di bawah untuk menyampaikan laporan realisasi atau meninjau evaluasi.</p>
                </div>

                <!-- Filter Tabs: Semua / Wajib Lapor / Sudah Dilaporkan -->
                <div class="inline-flex rounded-xl p-1 bg-gray-100 text-xs font-bold shrink-0 self-start sm:self-auto">
                    <a href="{{ route('monev.index', array_merge(request()->except('status'), ['status' => null])) }}"
                       class="px-3 py-1.5 rounded-lg transition {{ empty($filterStatus) ? 'bg-white text-gray-900 shadow-xs' : 'text-gray-600 hover:text-gray-900' }}">
                        Semua ({{ $totalKegiatan }})
                    </a>
                    <a href="{{ route('monev.index', array_merge(request()->except('status'), ['status' => 'wajib_lapor'])) }}"
                       class="px-3 py-1.5 rounded-lg transition flex items-center space-x-1 {{ $filterStatus === 'wajib_lapor' ? 'bg-amber-500 text-white shadow-xs' : 'text-gray-600 hover:text-gray-900' }}">
                        <span>Wajib Lapor</span>
                        <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $filterStatus === 'wajib_lapor' ? 'bg-white text-amber-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $totalBelumLapor }}
                        </span>
                    </a>
                    <a href="{{ route('monev.index', array_merge(request()->except('status'), ['status' => 'sudah_lapor'])) }}"
                       class="px-3 py-1.5 rounded-lg transition flex items-center space-x-1 {{ $filterStatus === 'sudah_lapor' ? 'bg-emerald-600 text-white shadow-xs' : 'text-gray-600 hover:text-gray-900' }}">
                        <span>Sudah Dilaporkan</span>
                        <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $filterStatus === 'sudah_lapor' ? 'bg-white text-emerald-800' : 'bg-emerald-100 text-emerald-800' }}">
                            {{ $totalSudahLapor }}
                        </span>
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-gray-100/75 text-gray-600 font-bold border-b border-gray-200 uppercase tracking-wider text-[10px]">
                        <tr>
                            <th class="py-3.5 px-4 w-12 text-center">No</th>
                            <th class="py-3.5 px-4">Nama Kegiatan &amp; Program</th>
                            <th class="py-3.5 px-3">Bidang</th>
                            <th class="py-3.5 px-3">Bulan / Waktu</th>
                            <th class="py-3.5 px-3 text-right">Rencana Anggaran</th>
                            <th class="py-3.5 px-3 text-right">Realisasi Anggaran</th>
                            <th class="py-3.5 px-4 text-center">Status Pelaporan</th>
                            <th class="py-3.5 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($displayedKegiatans as $index => $keg)
                            @php
                                $laporan = $keg->laporan;
                                $isReported = $laporan !== null;
                            @endphp
                            <tr class="hover:bg-gray-50 transition {{ $isReported ? 'bg-emerald-50/15' : '' }}">
                                <td class="py-3.5 px-4 text-center text-gray-400 font-bold">{{ $index + 1 }}</td>
                                <td class="py-3.5 px-4">
                                    <div class="font-black text-gray-900 text-sm hover:text-blue-600">
                                        <a href="{{ route('monev.kegiatan.show', $keg) }}">{{ $keg->name }}</a>
                                    </div>
                                    <div class="text-[11px] text-gray-500 mt-0.5">
                                        Program: {{ $keg->program->name }}
                                    </div>
                                    @if($keg->is_multi_lokasi)
                                        <div class="mt-1 flex flex-wrap items-center gap-1">
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-black bg-blue-100 text-blue-900 border border-blue-200">
                                                Multi-Lokasi ({{ $keg->lokasis->count() }} Titik)
                                            </span>
                                            <span class="text-[10px] text-gray-600 font-semibold">{{ $keg->daftar_lokasi }}</span>
                                        </div>
                                    @elseif($keg->tempat)
                                        <div class="text-[10px] text-gray-400 mt-0.5">
                                            Lokasi Rencana: {{ $keg->tempat }}
                                        </div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-3 font-semibold text-gray-700">
                                    <span class="inline-block px-2 py-0.5 rounded bg-gray-100 text-gray-800 text-[10px] font-bold">
                                        {{ $keg->program->bidang->code }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-3">
                                    <span class="font-bold text-gray-900">{{ $keg->bulan_pelaksanaan ?: '-' }}</span>
                                    @if($keg->rencana_pelaksanaan)
                                        <div class="text-[10px] text-gray-400 mt-0.5">{{ $keg->rencana_pelaksanaan }}</div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-3 text-right font-semibold text-gray-800">
                                    Rp {{ number_format($keg->anggaran_usulan, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-3 text-right font-black {{ $isReported ? 'text-emerald-700' : 'text-gray-400' }}">
                                    @if($isReported)
                                        Rp {{ number_format($laporan->realisasi_anggaran, 0, ',', '.') }}
                                        <div class="text-[10px] font-bold text-emerald-800">
                                            ({{ $laporan->persentase_penyerapan_usulan }}%)
                                        </div>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    @if($isReported)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-800 border border-emerald-300">
                                            Sudah Dilaporkan
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-amber-100 text-amber-800 border border-amber-300 animate-pulse">
                                            Wajib Lapor
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        @if($isReported)
                                            <a href="{{ route('monev.kegiatan.show', $keg) }}"
                                               class="px-3 py-1.5 rounded-xl bg-gray-900 hover:bg-gray-800 text-white font-bold text-xs transition shadow-xs">
                                                Lihat Evaluasi
                                            </a>
                                            @if(auth()->user()->canAccessBidang($keg->program->bidang_id))
                                                <a href="{{ route('monev.kegiatan.lapor', $keg) }}"
                                                   class="px-2.5 py-1.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs transition" title="Ubah Laporan">
                                                    Edit
                                                </a>
                                            @endif
                                        @else
                                            @if(auth()->user()->canAccessBidang($keg->program->bidang_id))
                                                <a href="{{ route('monev.kegiatan.lapor', $keg) }}"
                                                   class="px-3 py-1.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs transition shadow-xs">
                                                    Laporkan Kegiatan
                                                </a>
                                            @else
                                                <span class="text-xs text-gray-400 italic">Menunggu Bidang</span>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-12 text-center text-gray-400">
                                    <div class="text-sm font-bold text-gray-600">Tidak ada data kegiatan yang sesuai filter.</div>
                                    <p class="text-xs text-gray-400 mt-1">Pastikan periode terpilih memiliki kegiatan yang telah dibuat pada modul perencanaan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Import Excel Pelaporan Monev -->
        <div x-show="importModalOpen"
             x-cloak
             class="fixed inset-0 z-50 overflow-y-auto"
             style="display: none;">
            <div class="fixed inset-0 bg-black/60 backdrop-blur-xs transition-opacity" @click="importModalOpen = false"></div>
            <div class="flex min-h-screen items-center justify-center p-4">
                <div class="relative w-full max-w-lg bg-white rounded-3xl p-6 sm:p-8 shadow-2xl border border-gray-100 z-10 space-y-5"
                     @click.stop>
                    <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                        <div>
                            <span class="px-2.5 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-200">
                                Pelaporan Realisasi Monev
                            </span>
                            <h3 class="text-lg font-black text-gray-900 mt-1">Import Realisasi &amp; Monev</h3>
                        </div>
                        <button type="button" @click="importModalOpen = false" class="text-gray-400 hover:text-gray-700 p-1 rounded-xl">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form action="{{ route('monev.import-excel') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <div class="bg-emerald-50/70 border border-emerald-200 rounded-2xl p-4 text-xs text-emerald-900 space-y-2">
                            <div class="font-bold text-emerald-950">Petunjuk Pelaporan Massal Monev:</div>
                            <ul class="list-disc list-inside space-y-1 text-emerald-800 text-[11px]">
                                <li>Format file spreadsheet: .xlsx, .xls, atau .csv</li>
                                <li>Pastikan kolom sesuai: ID Kegiatan, Realisasi Peserta, Realisasi Anggaran, Tempat Realisasi, Ringkasan Pelaksanaan, Kendala Hambatan, Rekomendasi Solusi.</li>
                                <li>ID Kegiatan dapat Anda lihat pada template atau download export data Monev saat ini.</li>
                            </ul>
                            <div class="pt-2 border-t border-emerald-200/60">
                                <a href="{{ route('monev.template') }}" class="font-black text-emerald-700 hover:text-emerald-900 underline inline-flex items-center">
                                    Unduh Template Excel Pelaporan Monev
                                </a>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-black uppercase tracking-wider text-gray-700 mb-2">
                                Pilih File Excel / CSV Monev
                            </label>
                            <input type="file"
                                   name="file"
                                   required
                                   accept=".xlsx,.xls,.csv"
                                   class="block w-full text-xs text-gray-700 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-gray-900 file:text-white hover:file:bg-black file:cursor-pointer border border-gray-300 rounded-2xl p-2 bg-gray-50 focus:outline-hidden" />
                        </div>

                        <div class="flex items-center justify-end space-x-2 pt-3 border-t border-gray-100">
                            <button type="button"
                                    @click="importModalOpen = false"
                                    class="px-4 py-2.5 text-xs font-bold text-gray-700 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 rounded-xl transition">
                                Batal
                            </button>
                            <button type="submit"
                                    class="px-5 py-2.5 text-xs font-black text-white bg-emerald-700 hover:bg-emerald-800 rounded-xl shadow-sm transition">
                                Upload &amp; Simpan Monev
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
