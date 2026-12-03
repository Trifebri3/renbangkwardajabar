@extends('layouts.renbang', ['title' => 'Monitoring — RENBANG Management Center', 'breadcrumb' => 'Monitoring'])

@section('content')
<div class="py-5 space-y-6" x-data="{ section: '{{ $subTab }}' }">

    <!-- Header & Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Monitoring Terpadu</h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Pantau perkembangan program, kegiatan, penyerapan anggaran, dan kualitas data secara real-time.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('renbang.reports.create', ['type' => 'Program Monitoring Report', 'period_id' => $activePeriod?->id]) }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition">
                    <svg class="w-4 h-4 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Buat Laporan Monitoring</span>
                </a>
            </div>
        </div>

        <!-- Global Filter Form -->
        <form method="GET" action="{{ route('renbang.monitoring.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 pt-3 border-t border-slate-100">
            <input type="hidden" name="section" :value="section">
            <div>
                <label class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Tahun / Periode</label>
                <select name="period_id" onchange="this.form.submit()" class="w-full rounded-xl border-slate-300 text-xs font-semibold text-slate-700 bg-slate-50 focus:border-teal-600 focus:ring-teal-600">
                    @foreach($periods as $p)
                        <option value="{{ $p->id }}" {{ $activePeriod && $activePeriod->id === $p->id ? 'selected' : '' }}>
                            {{ $p->name }} {{ $p->is_active ? '(Aktif)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Bidang</label>
                <select name="bidang_id" onchange="this.form.submit()" class="w-full rounded-xl border-slate-300 text-xs font-semibold text-slate-700 bg-slate-50 focus:border-teal-600 focus:ring-teal-600">
                    <option value="">Semua Bidang</option>
                    @foreach($snapshot['accessible_bidangs'] as $b)
                        <option value="{{ $b->id }}" {{ $selectedBidangId === $b->id ? 'selected' : '' }}>{{ $b->code }} — {{ $b->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Program</label>
                <select name="program_id" onchange="this.form.submit()" class="w-full rounded-xl border-slate-300 text-xs font-semibold text-slate-700 bg-slate-50 focus:border-teal-600 focus:ring-teal-600">
                    <option value="">Semua Program</option>
                    @foreach($snapshot['programs'] as $pr)
                        <option value="{{ $pr->id }}" {{ $selectedProgramId === $pr->id ? 'selected' : '' }}>{{ \Illuminate\Support\Str::limit($pr->name, 42) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Wilayah</label>
                <select name="wilayah" onchange="this.form.submit()" class="w-full rounded-xl border-slate-300 text-xs font-semibold text-slate-700 bg-slate-50 focus:border-teal-600 focus:ring-teal-600">
                    <option value="">Semua Kabupaten/Kota</option>
                    @foreach($wilayahOptions as $w)
                        <option value="{{ $w }}" {{ $selectedWilayah === $w ? 'selected' : '' }}>{{ $w }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2 px-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold transition">
                    Terapkan
                </button>
                @if($selectedBidangId || $selectedProgramId || $selectedWilayah)
                    <a href="{{ route('renbang.monitoring.index', ['period_id' => $activePeriod?->id]) }}"
                       class="py-2 px-3 rounded-xl border border-slate-300 text-xs font-semibold text-slate-600 hover:bg-slate-100">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Sub-Navigation Pills (5 Subfitur Monitoring) -->
    <div class="flex flex-wrap items-center gap-2 bg-white p-2 rounded-2xl border border-slate-200 shadow-sm">
        @php
            $tabs = [
                'dashboard' => 'Monitoring Dashboard',
                'program' => 'Monitoring Program (' . $snapshot['kpis']['total_program'] . ')',
                'kegiatan' => 'Monitoring Kegiatan (' . $snapshot['kpis']['total_kegiatan'] . ')',
                'anggaran' => 'Monitoring Anggaran',
                'data' => 'Monitoring Data (' . $snapshot['data_metrics']['total_datasets'] . ')',
            ];
        @endphp
        @foreach($tabs as $key => $label)
            <button type="button"
                    @click="section = '{{ $key }}'"
                    :class="section === '{{ $key }}' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition">
                {{ $label }}
            </button>
        @endforeach
    </div>

    <!-- ==================== A. MONITORING DASHBOARD ==================== -->
    <div x-show="section === 'dashboard'" @if($subTab !== 'dashboard') style="display: none;" @endif class="space-y-6">
        <!-- 4 KPI Utama -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Progres Pelaksanaan</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $snapshot['kpis']['persen_progres'] }}%</div>
                <div class="w-full bg-slate-100 h-2 rounded-full mt-2 overflow-hidden">
                    <div class="bg-teal-600 h-2 rounded-full" style="width: {{ min(100, $snapshot['kpis']['persen_progres']) }}%"></div>
                </div>
                <div class="text-[11px] text-slate-500 mt-2">
                    {{ $snapshot['kpis']['sudah_lapor'] }} selesai &bull; {{ $snapshot['kpis']['belum_lapor'] }} berjalan/menunggu
                </div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Penyerapan Anggaran</div>
                <div class="text-2xl font-extrabold text-teal-700 mt-1">{{ $snapshot['kpis']['persen_penyerapan'] }}%</div>
                <div class="text-xs font-semibold text-slate-700 mt-1">
                    Rp {{ number_format($snapshot['kpis']['total_realisasi'], 0, ',', '.') }}
                </div>
                <div class="text-[11px] text-slate-500 mt-1">
                    Sisa: Rp {{ number_format($snapshot['kpis']['sisa_anggaran'], 0, ',', '.') }}
                </div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Capaian Peserta</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ number_format($snapshot['kpis']['realisasi_peserta'], 0, ',', '.') }}</div>
                <div class="text-[11px] text-slate-500 mt-1">
                    Dari target {{ number_format($snapshot['kpis']['target_peserta'], 0, ',', '.') }} peserta ({{ $snapshot['kpis']['persen_peserta'] }}%)
                </div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Kualitas &amp; Kesehatan Data</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $snapshot['data_metrics']['avg_quality_score'] }}%</div>
                <div class="text-[11px] text-slate-500 mt-1">
                    {{ $snapshot['data_metrics']['total_datasets'] }} dataset &bull; {{ number_format($snapshot['data_metrics']['total_rows'], 0, ',', '.') }} baris data
                </div>
            </div>
        </div>

        <!-- Grafik Interaktif (Chart.js) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Progres &amp; Penyerapan per Bidang</h3>
                        <p class="text-[11px] text-slate-500">Perbandingan persentase progres kegiatan dan serapan anggaran.</p>
                    </div>
                </div>
                <div class="h-64">
                    <canvas id="monitoringBidangChart"></canvas>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Perbandingan Antar Periode</h3>
                        <p class="text-[11px] text-slate-500">Usulan anggaran vs realisasi penyerapan lintas periode.</p>
                    </div>
                </div>
                <div class="h-64">
                    <canvas id="monitoringPeriodChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Catatan Monitoring Terbaru -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Catatan Monitoring Terbaru</h3>
                    <p class="text-xs text-slate-500">Klik Detail pada Program atau Kegiatan untuk menambahkan catatan dan tindak lanjut.</p>
                </div>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($snapshot['recent_notes'] as $note)
                    <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs">
                        <div>
                            <div class="font-bold text-slate-900">
                                {{ $note->kegiatan?->name ?? $note->program?->name ?? 'Umum' }}
                            </div>
                            <p class="text-slate-600 mt-0.5">{{ $note->catatan }}</p>
                            @if($note->tindak_lanjut)
                                <p class="text-teal-700 mt-0.5"><strong>Tindak lanjut:</strong> {{ $note->tindak_lanjut }}</p>
                            @endif
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $note->status_keterlambatan === 'terlambat' ? 'bg-red-100 text-red-800' : ($note->status_keterlambatan === 'perhatian' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                                {{ strtoupper(str_replace('_', ' ', $note->status_keterlambatan)) }} ({{ $note->progres_persen }}%)
                            </span>
                            <span class="text-[11px] text-slate-400">{{ $note->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-xs text-slate-400">
                        Belum ada catatan monitoring tercatat. Buka detail Program atau Kegiatan untuk menambahkan catatan pertama.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- ==================== B. MONITORING PROGRAM ==================== -->
    <div x-show="section === 'program'" @if($subTab !== 'program') style="display: none;" @endif class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
            <h3 class="text-sm font-bold text-slate-900">Daftar Monitoring Program</h3>
            <p class="text-xs text-slate-500">Status program, target &amp; realisasi, penanggung jawab, progres, status keterlambatan, dan detail monitoring.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">Program &amp; Bidang</th>
                        <th class="py-3 px-4">Penanggung Jawab</th>
                        <th class="py-3 px-4 text-center">Target / Realisasi Kegiatan</th>
                        <th class="py-3 px-4">Progres</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4">Catatan Masalah</th>
                        <th class="py-3 px-4 text-center">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($snapshot['programs'] as $program)
                        @php
                            $kCount = $program->kegiatans->count();
                            $rCount = $program->kegiatans->filter(fn($k) => $k->laporan !== null)->count();
                            $pct = $kCount > 0 ? round(($rCount / $kCount) * 100) : 0;
                            $latestNote = $programNotes->get($program->id);
                            $delayStatus = $latestNote?->status_keterlambatan ?? ($pct === 100 && $kCount > 0 ? 'selesai' : 'tepat_waktu');
                        @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $program->name }}</div>
                                <div class="text-[11px] text-slate-500">{{ $program->bidang?->name ?? '-' }} &bull; {{ $program->planningPeriod?->name ?? '-' }}</div>
                            </td>
                            <td class="py-3 px-4 text-slate-700">{{ $program->person_in_charge ?: 'Bidang ' . ($program->bidang?->code ?? '-') }}</td>
                            <td class="py-3 px-4 text-center font-semibold text-slate-800">{{ $rCount }} / {{ $kCount }}</td>
                            <td class="py-3 px-4 min-w-[130px]">
                                <div class="flex items-center gap-2">
                                    <div class="flex-1 bg-slate-100 h-2 rounded-full overflow-hidden">
                                        <div class="bg-teal-600 h-2 rounded-full" style="width: {{ $pct }}%"></div>
                                    </div>
                                    <span class="font-bold text-slate-700">{{ $pct }}%</span>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $delayStatus === 'terlambat' ? 'bg-red-100 text-red-800' : ($delayStatus === 'perhatian' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                                    {{ strtoupper(str_replace('_', ' ', $delayStatus)) }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-600 max-w-xs truncate">{{ $latestNote?->catatan ?? 'Tidak ada kendala tercatat' }}</td>
                            <td class="py-3 px-4 text-center">
                                <a href="{{ route('renbang.monitoring.program.show', $program) }}"
                                   class="inline-flex items-center px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-[11px] font-semibold">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-8 text-center text-slate-400">Belum ada program pada filter terpilih.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ==================== C. MONITORING KEGIATAN ==================== -->
    <div x-show="section === 'kegiatan'" @if($subTab !== 'kegiatan') style="display: none;" @endif class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
            <h3 class="text-sm font-bold text-slate-900">Daftar Monitoring Kegiatan</h3>
            <p class="text-xs text-slate-500">Jadwal, lokasi, target vs realisasi peserta, status pelaksanaan, dan dokumentasi kegiatan.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">Kegiatan &amp; Bidang</th>
                        <th class="py-3 px-4">Jadwal &amp; Lokasi</th>
                        <th class="py-3 px-4 text-center">Peserta (Real/Target)</th>
                        <th class="py-3 px-4 text-center">Dokumentasi</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($snapshot['kegiatans'] as $keg)
                        @php
                            $hasLap = $keg->laporan !== null;
                            $photoCount = $keg->laporan?->photos?->count() ?? 0;
                        @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $keg->name }}</div>
                                <div class="text-[11px] text-slate-500">{{ $keg->program?->bidang?->name ?? '-' }} &bull; {{ \Illuminate\Support\Str::limit($keg->program?->name ?? '', 45) }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-medium text-slate-800">{{ $keg->bulan_pelaksanaan ?: ($keg->rencana_pelaksanaan ?: '-') }}</div>
                                <div class="text-[11px] text-slate-500">{{ $keg->kabupaten_nama ?: ($keg->tempat ?: '-') }}</div>
                            </td>
                            <td class="py-3 px-4 text-center font-semibold">
                                {{ number_format((int) ($keg->laporan?->realisasi_peserta ?? 0), 0, ',', '.') }}
                                <span class="text-slate-400">/ {{ number_format((int) $keg->target_peserta, 0, ',', '.') }}</span>
                            </td>
                            <td class="py-3 px-4 text-center text-slate-600">
                                {{ $photoCount > 0 ? $photoCount . ' Foto' : '-' }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $hasLap ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $hasLap ? 'TERLAKSANA' : 'MENUNGGU LAPOR' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <a href="{{ route('renbang.monitoring.kegiatan.show', $keg) }}"
                                   class="inline-flex items-center px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-[11px] font-semibold">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-slate-400">Tidak ada kegiatan ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ==================== D. MONITORING ANGGARAN ==================== -->
    <div x-show="section === 'anggaran'" @if($subTab !== 'anggaran') style="display: none;" @endif class="space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
                <div class="text-[10px] font-bold uppercase text-slate-400">Total Usulan Anggaran</div>
                <div class="text-lg font-extrabold text-slate-900 mt-1">Rp {{ number_format($snapshot['kpis']['total_usulan'], 0, ',', '.') }}</div>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
                <div class="text-[10px] font-bold uppercase text-slate-400">Alokasi Plafon NPHD</div>
                <div class="text-lg font-extrabold text-blue-900 mt-1">Rp {{ number_format($snapshot['kpis']['total_nphd'], 0, ',', '.') }}</div>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
                <div class="text-[10px] font-bold uppercase text-slate-400">Realisasi Penyerapan</div>
                <div class="text-lg font-extrabold text-teal-700 mt-1">Rp {{ number_format($snapshot['kpis']['total_realisasi'], 0, ',', '.') }}</div>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
                <div class="text-[10px] font-bold uppercase text-slate-400">Sisa Anggaran ({{ $snapshot['kpis']['persen_penyerapan'] }}% Serap)</div>
                <div class="text-lg font-extrabold text-amber-700 mt-1">Rp {{ number_format($snapshot['kpis']['sisa_anggaran'], 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-900">Perbandingan Anggaran &amp; Realisasi per Bidang</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">Bidang</th>
                            <th class="py-3 px-4 text-right">Usulan</th>
                            <th class="py-3 px-4 text-right">Alokasi NPHD</th>
                            <th class="py-3 px-4 text-right">Realisasi</th>
                            <th class="py-3 px-4 text-center">% Serap</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($snapshot['bidang_comparison'] as $row)
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 px-4 font-bold text-slate-900">[{{ $row['code'] }}] {{ $row['name'] }}</td>
                                <td class="py-3 px-4 text-right">Rp {{ number_format($row['usulan'], 0, ',', '.') }}</td>
                                <td class="py-3 px-4 text-right text-blue-900 font-semibold">Rp {{ number_format($row['nphd'], 0, ',', '.') }}</td>
                                <td class="py-3 px-4 text-right text-teal-700 font-bold">Rp {{ number_format($row['realisasi'], 0, ',', '.') }}</td>
                                <td class="py-3 px-4 text-center">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $row['serapan_percent'] >= 80 ? 'bg-emerald-100 text-emerald-800' : ($row['serapan_percent'] > 0 ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600') }}">
                                        {{ $row['serapan_percent'] }}%
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ==================== E. MONITORING DATA ==================== -->
    <div x-show="section === 'data'" @if($subTab !== 'data') style="display: none;" @endif class="space-y-6">
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
                <div class="text-[10px] font-bold uppercase text-slate-400">Jumlah Dataset</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $snapshot['data_metrics']['total_datasets'] }}</div>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
                <div class="text-[10px] font-bold uppercase text-slate-400">Total Data Masuk</div>
                <div class="text-2xl font-extrabold text-teal-700 mt-1">{{ number_format($snapshot['data_metrics']['total_rows'], 0, ',', '.') }}</div>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
                <div class="text-[10px] font-bold uppercase text-slate-400">Data Belum Lengkap</div>
                <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ number_format($snapshot['data_metrics']['incomplete_count'], 0, ',', '.') }}</div>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
                <div class="text-[10px] font-bold uppercase text-slate-400">Belum Tervalidasi</div>
                <div class="text-2xl font-extrabold text-red-600 mt-1">{{ $snapshot['data_metrics']['unvalidated_datasets'] }}</div>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
                <div class="text-[10px] font-bold uppercase text-slate-400">Data Duplikat</div>
                <div class="text-2xl font-extrabold text-orange-600 mt-1">{{ number_format($snapshot['data_metrics']['duplicate_rows'], 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Status Pengolahan Dataset</h3>
                    <p class="text-xs text-slate-500">Kelola pembersihan, validasi, dan analisis dataset di menu Evaluasi &amp; Laporan.</p>
                </div>
                <a href="{{ route('renbang.datasets.index') }}" class="px-3.5 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold">
                    Kelola Dataset &rarr;
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">Dataset</th>
                            <th class="py-3 px-4 text-center">Sumber</th>
                            <th class="py-3 px-4 text-center">Baris</th>
                            <th class="py-3 px-4 text-center">Duplikat / Kosong</th>
                            <th class="py-3 px-4 text-center">Skor Kualitas</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($snapshot['datasets'] as $ds)
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 px-4">
                                    <div class="font-bold text-slate-900">{{ $ds->name }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $ds->code }} &bull; v{{ $ds->current_version }} &bull; {{ $ds->category }}</div>
                                </td>
                                <td class="py-3 px-4 text-center uppercase font-semibold text-slate-600">{{ $ds->source_type }}</td>
                                <td class="py-3 px-4 text-center font-bold">{{ number_format($ds->row_count, 0, ',', '.') }}</td>
                                <td class="py-3 px-4 text-center">{{ $ds->duplicate_count }} / {{ $ds->missing_count }}</td>
                                <td class="py-3 px-4 text-center font-bold {{ $ds->quality_score >= 85 ? 'text-emerald-700' : 'text-amber-700' }}">{{ $ds->quality_score }}%</td>
                                <td class="py-3 px-4 text-center">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $ds->status === 'cleaned' || $ds->status === 'published' ? 'bg-emerald-100 text-emerald-800' : ($ds->status === 'validated' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                                        {{ $ds->status }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <a href="{{ route('renbang.datasets.show', $ds) }}" class="text-teal-700 hover:underline font-semibold">Buka</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-8 text-center text-slate-400">Belum ada dataset yang diunggah. Klik "Kelola Dataset" untuk mengunggah Excel/CSV/PDF.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const bidangData = @json($snapshot['bidang_comparison']);
    const periodData = @json($snapshot['period_comparison']);

    const ctxBidang = document.getElementById('monitoringBidangChart');
    if (ctxBidang && typeof Chart !== 'undefined') {
        new Chart(ctxBidang, {
            type: 'bar',
            data: {
                labels: bidangData.map(b => b.code || b.name),
                datasets: [
                    {
                        label: 'Progres Kegiatan (%)',
                        data: bidangData.map(b => b.progres_percent),
                        backgroundColor: '#0F172A',
                        borderRadius: 6,
                    },
                    {
                        label: 'Serapan Anggaran (%)',
                        data: bidangData.map(b => b.serapan_percent),
                        backgroundColor: '#0D9488',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, max: 100 } }
            }
        });
    }

    const ctxPeriod = document.getElementById('monitoringPeriodChart');
    if (ctxPeriod && typeof Chart !== 'undefined') {
        new Chart(ctxPeriod, {
            type: 'line',
            data: {
                labels: periodData.map(p => p.period),
                datasets: [
                    {
                        label: 'Usulan (Juta Rp)',
                        data: periodData.map(p => Math.round(p.usulan / 1000000)),
                        borderColor: '#1E3A8A',
                        backgroundColor: 'rgba(30, 58, 138, 0.1)',
                        fill: true,
                        tension: 0.3,
                    },
                    {
                        label: 'Realisasi (Juta Rp)',
                        data: periodData.map(p => Math.round(p.realisasi / 1000000)),
                        borderColor: '#0D9488',
                        backgroundColor: 'rgba(13, 148, 136, 0.1)',
                        fill: true,
                        tension: 0.3,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true } }
            }
        });
    }
});
</script>
@endpush
