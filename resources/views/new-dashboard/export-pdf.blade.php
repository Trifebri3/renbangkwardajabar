<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $exportType === 'perencanaan' ? 'Laporan Perencanaan Program & Anggaran' : ($exportType === 'evaluasi' ? 'Laporan Evaluasi Realisasi' : 'Laporan Monitoring Pelaksanaan') }} - Kwarda Jawa Barat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Format Cetak Dokumen PDF Resmi */
        @page {
            size: A4 landscape;
            margin: 8mm 10mm 10mm 10mm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #111827;
            background-color: #f3f4f6;
            margin: 0;
            padding: 0;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .page-sheet {
            background-color: #ffffff;
            width: 100%;
            max-width: 297mm;
            min-height: 210mm;
            margin: 20px auto;
            padding: 14mm 16mm;
            box-sizing: border-box;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
        }

        .kop-border-top {
            border-top: 3px solid #111827;
        }

        .kop-border-bottom {
            border-top: 1px solid #111827;
            margin-top: 2px;
        }

        table.doc-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8pt;
            line-height: 1.3;
        }

        table.doc-table th {
            background-color: #f3f4f6 !important;
            color: #111827;
            border: 1px solid #374151;
            padding: 6px 6px;
            text-align: center;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }

        table.doc-table td {
            border: 1px solid #4b5563;
            padding: 5px 6px;
            vertical-align: top;
        }

        table.summary-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
        }

        table.summary-table td {
            border: 1px solid #9ca3af;
            padding: 6px 10px;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: #ffffff !important;
                color: #000000 !important;
            }

            .page-sheet {
                box-shadow: none !important;
                margin: 0 !important;
                padding: 0 !important;
                max-width: 100% !important;
                width: 100% !important;
                min-height: auto !important;
            }

            table.doc-table {
                page-break-inside: auto;
            }

            table.doc-table tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

            table.doc-table thead {
                display: table-header-group;
            }

            table.doc-table tfoot {
                display: table-footer-group;
            }

            .signature-block {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>

    <!-- ================= TOP TOOLBAR (TIDAK TERCETAK DI PDF) ================= -->
    <div class="no-print bg-gray-900 text-white px-6 py-3 sticky top-0 z-50 shadow-md border-b border-gray-700">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center space-x-3">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-bold bg-emerald-500 text-white">
                    Format Dokumen PDF
                </span>
                <span class="text-xs text-gray-300">
                    {{ $exportType === 'perencanaan' ? 'Dokumen Perencanaan Program & Anggaran' : ($exportType === 'evaluasi' ? 'Dokumen Evaluasi Realisasi Laporan' : 'Dokumen Monitoring & Serapan Anggaran') }}
                </span>
            </div>

            <div class="flex items-center space-x-2">
                <!-- Tipe PDF Switcher -->
                <a href="{{ route('new-dashboard.export-pdf', array_merge(request()->query(), ['type' => 'perencanaan'])) }}"
                   class="px-2.5 py-1.5 rounded-lg text-xs font-bold transition {{ $exportType === 'perencanaan' ? 'bg-indigo-600 text-white' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' }}">
                    Format Perencanaan
                </a>
                <a href="{{ route('new-dashboard.export-pdf', array_merge(request()->query(), ['type' => 'monitoring'])) }}"
                   class="px-2.5 py-1.5 rounded-lg text-xs font-bold transition {{ $exportType === 'monitoring' ? 'bg-emerald-500 text-gray-950' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' }}">
                    Format Monitoring
                </a>
                <a href="{{ route('new-dashboard.export-pdf', array_merge(request()->query(), ['type' => 'evaluasi'])) }}"
                   class="px-2.5 py-1.5 rounded-lg text-xs font-bold transition {{ $exportType === 'evaluasi' ? 'bg-amber-500 text-gray-950' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' }}">
                    Format Evaluasi
                </a>

                <a href="{{ route('new-dashboard', request()->query()) }}"
                   class="inline-flex items-center px-3 py-1.5 rounded-lg border border-gray-600 bg-gray-800 hover:bg-gray-700 text-xs font-medium text-gray-200 transition">
                    &larr; Kembali
                </a>

                <button type="button" onclick="window.print()"
                        class="inline-flex items-center px-4 py-1.5 rounded-lg bg-white hover:bg-gray-100 text-gray-900 text-xs font-bold transition shadow">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Cetak / Simpan PDF
                </button>
            </div>
        </div>
        <div class="max-w-7xl mx-auto mt-2 pt-2 border-t border-gray-800 text-[11px] text-gray-400">
            Petunjuk: Pada kotak dialog cetak browser, pilih Destination: <strong>"Save as PDF"</strong> / "Simpan sebagai PDF" dan Layout: <strong>"Landscape"</strong>.
        </div>
    </div>

    <!-- ================= LEMBAR DOKUMEN CETAK (A4 LANDSCAPE) ================= -->
    <div class="page-sheet">

        <!-- KOP SURAT RESMI -->
        <div class="flex items-center justify-between pb-3">
            <div class="w-24 flex justify-center">
                <img src="{{ asset('logo.png') }}" alt="Logo Kwarda Jabar" style="max-height: 75px; width: auto; object-fit: contain;">
            </div>

            <div class="flex-1 text-center px-4">
                <h2 class="text-xs font-bold uppercase tracking-wider text-gray-800 leading-tight">
                    Gerakan Pramuka
                </h2>
                <h1 class="text-base font-black uppercase tracking-wide text-gray-900 leading-tight">
                    Kwartir Daerah Jawa Barat
                </h1>
                <h3 class="text-xs font-bold uppercase text-gray-800 tracking-wider">
                    Badan Perencanaan dan Pengembangan (Renbang)
                </h3>
                <p class="text-[9pt] text-gray-600 mt-0.5 leading-tight">
                    Sekretariat: Jl. Cikutra No. 276A, Neglasari, Kec. Cibeunying Kaler, Kota Bandung, Jawa Barat 40124
                </p>
            </div>

            <div class="w-24 flex justify-center">
                <!-- Spasi penyeimbang logo -->
            </div>
        </div>

        <div class="kop-border-top"></div>
        <div class="kop-border-bottom mb-4"></div>

        <!-- JUDUL LAPORAN & METADATA -->
        <div class="text-center mb-5">
            <h2 class="text-sm font-black uppercase tracking-wider text-gray-900">
                @if($exportType === 'perencanaan')
                    LAPORAN PERENCANAAN PROGRAM KERJA DAN ANGGARAN
                @elseif($exportType === 'evaluasi')
                    LAPORAN EVALUASI REALISASI PROGRAM DAN KEGIATAN
                @else
                    LAPORAN MONITORING PELAKSANAAN DAN PENYERAPAN ANGGARAN
                @endif
            </h2>
            <p class="text-[10pt] font-semibold text-gray-700 mt-1">
                Tahun Perencanaan: {{ $activePeriod?->name ?? 'Semua Periode' }}
                @if($selectedBidangId)
                    &bull; Bidang: {{ $accessibleBidangs->firstWhere('id', (int) $selectedBidangId)?->name ?? 'Terpilih' }}
                @else
                    &bull; Seluruh Bidang Kwartir Daerah Jawa Barat
                @endif
            </p>
            <p class="text-[8pt] text-gray-500 mt-0.5">
                Tanggal Cetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB &bull; Sistem Terpadu RENBANG Kwarda Jabar
            </p>
        </div>

        <!-- RINGKASAN EKSEKUTIF METRIK (SUMMARY STATS TABLE) -->
        <div class="mb-5">
            <table class="summary-table">
                <tr class="bg-gray-100 font-bold text-[9pt]">
                    <td class="text-center w-1/4">Total Kegiatan Terencana</td>
                    <td class="text-center w-1/4">Usulan Anggaran</td>
                    <td class="text-center w-1/4">Plafon Definitif NPHD</td>
                    <td class="text-center w-1/4">
                        {{ $exportType === 'evaluasi' ? 'Realisasi Penyerapan' : 'Target Peserta' }}
                    </td>
                </tr>
                <tr class="text-center font-bold text-[10pt]">
                    <td>
                        {{ $totalKegiatan }} Kegiatan
                        <div class="text-[8pt] font-normal text-gray-500">
                            {{ $totalProgram }} Program Kerja ({{ $totalReguler }} Reg, {{ $totalSituasional }} Sit)
                        </div>
                    </td>
                    <td>
                        Rp {{ number_format($totalAnggaranUsulan, 0, ',', '.') }}
                        <div class="text-[8pt] font-normal text-gray-600">
                            Rata-rata: Rp {{ $totalKegiatan > 0 ? number_format($totalAnggaranUsulan / $totalKegiatan, 0, ',', '.') : 0 }}
                        </div>
                    </td>
                    <td class="text-indigo-900">
                        Rp {{ number_format($totalAnggaranNphd, 0, ',', '.') }}
                        <div class="text-[8pt] font-normal {{ $totalSelisihAnggaran >= 0 ? 'text-amber-700' : 'text-emerald-700' }}">
                            Selisih: Rp {{ number_format($totalSelisihAnggaran, 0, ',', '.') }}
                        </div>
                    </td>
                    <td>
                        @if($exportType === 'evaluasi')
                            <span class="text-emerald-800">Rp {{ number_format($totalRealisasiAnggaran, 0, ',', '.') }}</span>
                            <div class="text-[8pt] font-normal text-gray-600">
                                Serap: {{ $persentasePenyerapan }}%
                            </div>
                        @else
                            {{ number_format($totalTargetPeserta, 0, ',', '.') }} Orang
                            <div class="text-[8pt] font-normal text-gray-600">
                                Realisasi: {{ number_format($totalRealisasiPeserta, 0, ',', '.') }} ({{ $persentasePeserta }}%)
                            </div>
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        <!-- ================= TABEL DATA UTAMA BERDASARKAN TIPE ================= -->
        @if($exportType === 'perencanaan')
            <!-- TABEL PERENCANAAN PROGRAM & ANGGARAN -->
            <div class="mb-5">
                <div class="text-[9pt] font-black uppercase tracking-wider text-gray-800 mb-2">
                    Matriks Perencanaan Program Kerja dan Alokasi Plafon NPHD
                </div>
                <table class="doc-table">
                    <thead>
                        <tr>
                            <th class="w-7">No</th>
                            <th class="w-36">Bidang Pelaksana</th>
                            <th class="w-44">Nama Program &amp; Kegiatan</th>
                            <th class="w-16 text-center">Jenis</th>
                            <th class="w-32">Jadwal &amp; Lokasi</th>
                            <th class="w-20 text-center">Target Peserta</th>
                            <th class="w-28 text-right">Usulan Anggaran</th>
                            <th class="w-28 text-right">Alokasi NPHD</th>
                            <th class="w-28 text-right">Selisih / Gap</th>
                            <th class="w-20 text-center">Status NPHD</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($perencanaanKegiatans as $idx => $k)
                            @php
                                $usulan = (float) $k->anggaran_usulan;
                                $nphd = (float) $k->anggaran_nphd;
                                $gap = $usulan - $nphd;
                            @endphp
                            <tr>
                                <td class="text-center font-bold">{{ $idx + 1 }}</td>
                                <td>
                                    <strong>{{ $k->program->bidang->name ?? '-' }}</strong>
                                </td>
                                <td>
                                    <strong>{{ $k->name }}</strong>
                                    <div class="text-[7pt] text-gray-600">{{ $k->program->name ?? '-' }}</div>
                                </td>
                                <td class="text-center">
                                    {{ $k->is_situasional ? 'Situasional' : 'Reguler' }}
                                </td>
                                <td>
                                    <div>{{ $k->bulan_pelaksanaan ?: ($k->rencana_pelaksanaan ?: '-') }}</div>
                                    <div class="text-[7pt] text-gray-600">{{ $k->kabupaten_nama ?: ($k->tempat ?: '-') }}</div>
                                </td>
                                <td class="text-center font-bold">
                                    {{ number_format((int) $k->target_peserta, 0, ',', '.') }}
                                </td>
                                <td class="text-right">
                                    Rp {{ number_format($usulan, 0, ',', '.') }}
                                </td>
                                <td class="text-right font-semibold text-indigo-900">
                                    Rp {{ number_format($nphd, 0, ',', '.') }}
                                </td>
                                <td class="text-right font-bold {{ $gap >= 0 ? 'text-amber-800' : 'text-emerald-800' }}">
                                    Rp {{ number_format($gap, 0, ',', '.') }}
                                </td>
                                <td class="text-center font-bold">
                                    {{ $k->is_situasional ? 'SITUASIONAL' : ($nphd > 0 ? 'DEFINITIF' : 'BELUM INPUT') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-6 text-gray-500">
                                    Tidak ada data perencanaan pada filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="bg-gray-100 font-bold">
                            <td colspan="5" class="text-right py-2 px-3 uppercase">Total Rekapitulasi:</td>
                            <td class="text-center">{{ number_format($totalTargetPeserta, 0, ',', '.') }}</td>
                            <td class="text-right">Rp {{ number_format($totalAnggaranUsulan, 0, ',', '.') }}</td>
                            <td class="text-right text-indigo-900">Rp {{ number_format($totalAnggaranNphd, 0, ',', '.') }}</td>
                            <td class="text-right {{ $totalSelisihAnggaran >= 0 ? 'text-amber-800' : 'text-emerald-800' }}">
                                Rp {{ number_format($totalSelisihAnggaran, 0, ',', '.') }}
                            </td>
                            <td class="text-center">-</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @elseif($exportType === 'evaluasi')
            <!-- TABEL EVALUASI REALISASI LAPORAN -->
            <div class="mb-5">
                <div class="text-[9pt] font-black uppercase tracking-wider text-gray-800 mb-2">
                    Matriks Evaluasi Realisasi, Capaian Output, Kendala &amp; Tindak Lanjut
                </div>
                <table class="doc-table">
                    <thead>
                        <tr>
                            <th class="w-7">No</th>
                            <th class="w-32">Bidang &amp; Program</th>
                            <th class="w-40">Nama Kegiatan</th>
                            <th class="w-28">Waktu &amp; Tempat</th>
                            <th class="w-28 text-right">Rencana &bull; Realisasi Anggaran</th>
                            <th class="w-20 text-center">Peserta Riil</th>
                            <th>Deskripsi Capaian Hasil</th>
                            <th class="w-48">Kendala &amp; Tindak Lanjut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($evaluasiKegiatans as $idx => $k)
                            @php
                                $lapor = $k->laporan;
                                $rencanaAnggaran = (float) $k->anggaran_usulan;
                                $realisasiAnggaran = (float) ($lapor?->realisasi_anggaran ?? 0);
                                $serapPercent = $rencanaAnggaran > 0 ? round(($realisasiAnggaran / $rencanaAnggaran) * 100, 1) : 0;
                            @endphp
                            <tr>
                                <td class="text-center font-bold">{{ $idx + 1 }}</td>
                                <td>
                                    <strong>{{ $k->program->bidang->name ?? '-' }}</strong>
                                    <div class="text-[7pt] text-gray-600">{{ $k->program->name ?? '-' }}</div>
                                </td>
                                <td>
                                    <strong>{{ $k->name }}</strong>
                                    @if($k->is_situasional)
                                        <div class="text-[7pt] text-purple-700 font-bold">[Situasional]</div>
                                    @endif
                                </td>
                                <td>
                                    <div>{{ $lapor->realisasi_waktu_deskripsi ?: ($k->bulan_pelaksanaan ?: '-') }}</div>
                                    <div class="text-[7pt] text-gray-600">{{ $lapor->realisasi_tempat ?: ($k->kabupaten_nama ?: $k->tempat) }}</div>
                                </td>
                                <td class="text-right">
                                    <div class="font-bold text-emerald-800">Rp {{ number_format($realisasiAnggaran, 0, ',', '.') }}</div>
                                    <div class="text-[7pt] text-gray-600">Usulan: Rp {{ number_format($rencanaAnggaran, 0, ',', '.') }}</div>
                                    <div class="text-[7pt] font-bold text-gray-700">({{ $serapPercent }}% Serap)</div>
                                </td>
                                <td class="text-center">
                                    <div class="font-bold">{{ number_format((int) ($lapor?->realisasi_peserta ?? 0), 0, ',', '.') }}</div>
                                    <div class="text-[7pt] text-gray-600">Target: {{ number_format((int) $k->target_peserta, 0, ',', '.') }}</div>
                                </td>
                                <td>
                                    {{ $lapor->deskripsi_hasil ?: 'Terlaksana sesuai perencanaan.' }}
                                </td>
                                <td>
                                    @if($lapor->kendala_hambatan)
                                        <div><strong>Kendala:</strong> {{ $lapor->kendala_hambatan }}</div>
                                    @endif
                                    @if($lapor->solusi_tindak_lanjut)
                                        <div class="mt-1"><strong>Tindak Lanjut:</strong> {{ $lapor->solusi_tindak_lanjut }}</div>
                                    @endif
                                    @if(! $lapor->kendala_hambatan && ! $lapor->solusi_tindak_lanjut)
                                        <span class="text-gray-500 italic">Tidak ada kendala.</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-6 text-gray-500">
                                    Belum ada data laporan realisasi kegiatan yang diserahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <!-- TABEL MONITORING PELAKSANAAN & PENYERAPAN -->
            <div class="mb-5">
                <div class="text-[9pt] font-black uppercase tracking-wider text-gray-800 mb-2">
                    Matriks Monitoring Pelaksanaan Kegiatan &amp; Penyerapan Anggaran
                </div>
                <table class="doc-table">
                    <thead>
                        <tr>
                            <th class="w-7">No</th>
                            <th class="w-36">Bidang Pelaksana</th>
                            <th class="w-44">Nama Kegiatan</th>
                            <th class="w-20 text-center">Jenis</th>
                            <th class="w-32">Jadwal &amp; Lokasi</th>
                            <th class="w-20 text-center">Target Peserta</th>
                            <th class="w-28 text-right">Anggaran Usulan</th>
                            <th class="w-28 text-right">Alokasi NPHD</th>
                            <th class="w-28 text-right">Realisasi Serap</th>
                            <th class="w-24 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($monitoringKegiatans as $idx => $k)
                            @php
                                $hasLapor = $k->laporan !== null;
                                $realisasi = (float) ($k->laporan?->realisasi_anggaran ?? 0);
                            @endphp
                            <tr>
                                <td class="text-center font-bold">{{ $idx + 1 }}</td>
                                <td>
                                    <strong>{{ $k->program->bidang->name ?? '-' }}</strong>
                                    <div class="text-[7pt] text-gray-600">{{ $k->program->name ?? '-' }}</div>
                                </td>
                                <td>
                                    <strong>{{ $k->name }}</strong>
                                </td>
                                <td class="text-center">
                                    {{ $k->is_situasional ? 'Situasional' : 'Reguler' }}
                                </td>
                                <td>
                                    <div>{{ $k->bulan_pelaksanaan ?: ($k->rencana_pelaksanaan ?: '-') }}</div>
                                    <div class="text-[7pt] text-gray-600">{{ $k->kabupaten_nama ?: ($k->tempat ?: '-') }}</div>
                                </td>
                                <td class="text-center font-bold">
                                    {{ number_format((int) $k->target_peserta, 0, ',', '.') }}
                                </td>
                                <td class="text-right">
                                    Rp {{ number_format((float) $k->anggaran_usulan, 0, ',', '.') }}
                                </td>
                                <td class="text-right font-semibold text-emerald-800">
                                    Rp {{ number_format((float) $k->anggaran_nphd, 0, ',', '.') }}
                                </td>
                                <td class="text-right font-bold {{ $realisasi > 0 ? 'text-emerald-900' : 'text-gray-400' }}">
                                    {{ $realisasi > 0 ? 'Rp '.number_format($realisasi, 0, ',', '.') : '-' }}
                                </td>
                                <td class="text-center font-bold">
                                    {{ $hasLapor ? 'TERLAKSANA' : 'MENUNGGU' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-6 text-gray-500">
                                    Tidak ada data kegiatan dalam pemantauan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif

        <!-- REKAPITULASI PROGRES PER BIDANG -->
        <div class="mb-6">
            <div class="text-[9pt] font-black uppercase tracking-wider text-gray-800 mb-2">
                Ringkasan Alokasi &amp; Kepatuhan per Bidang Pelaksana
            </div>
            <table class="doc-table">
                <thead>
                    <tr>
                        <th class="w-10">No</th>
                        <th>Bidang Pelaksana</th>
                        <th class="w-20 text-center">Program</th>
                        <th class="w-20 text-center">Kegiatan</th>
                        <th class="w-28 text-right">Usulan Anggaran</th>
                        <th class="w-28 text-right">Alokasi NPHD</th>
                        <th class="w-24 text-center">Sudah Lapor</th>
                        <th class="w-28 text-right">Realisasi Serapan</th>
                        <th class="w-20 text-center">% Serap</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bidangMatrix as $idx => $m)
                        <tr>
                            <td class="text-center font-bold">{{ $idx + 1 }}</td>
                            <td class="font-bold">
                                [{{ $m['bidang']->code }}] {{ $m['bidang']->name }}
                            </td>
                            <td class="text-center font-bold">{{ $m['programs_count'] }}</td>
                            <td class="text-center font-bold">{{ $m['kegiatans_count'] }}</td>
                            <td class="text-right">Rp {{ number_format($m['rencana_anggaran'], 0, ',', '.') }}</td>
                            <td class="text-right text-indigo-900 font-semibold">Rp {{ number_format($m['alokasi_nphd'], 0, ',', '.') }}</td>
                            <td class="text-center font-bold text-emerald-800">{{ $m['reported_count'] }}</td>
                            <td class="text-right font-bold text-emerald-800">Rp {{ number_format($m['realisasi_anggaran'], 0, ',', '.') }}</td>
                            <td class="text-center font-bold">{{ $m['penyerapan_percent'] }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- ================= LEMBAR PENGESAHAN TANDA TANGAN ================= -->
        <div class="signature-block mt-8 pt-4">
            <div class="flex items-start justify-between text-center text-[9pt]">
                <div class="w-72">
                    <p class="text-gray-600">Disiapkan oleh,</p>
                    <p class="font-bold text-gray-900 mt-0.5">Badan Perencanaan &amp; Pengembangan</p>
                    <p class="text-[8pt] text-gray-500">Kwarda Gerakan Pramuka Jabar</p>
                    <div class="h-20"></div>
                    <p class="font-bold underline text-gray-900">( .................................................... )</p>
                    <p class="text-[8pt] text-gray-600">NTA. Gerakan Pramuka</p>
                </div>

                <div class="w-72">
                    <p class="text-gray-600">Bandung, {{ now()->translatedFormat('d F Y') }}</p>
                    <p class="font-bold text-gray-900 mt-0.5">Ketua Komisi Renbang</p>
                    <p class="text-[8pt] text-gray-500">Kwartir Daerah Jawa Barat</p>
                    <div class="h-20"></div>
                    <p class="font-bold underline text-gray-900">( .................................................... )</p>
                    <p class="text-[8pt] text-gray-600">NTA. Gerakan Pramuka</p>
                </div>

                <div class="w-72">
                    <p class="text-gray-600">Mengetahui &amp; Menyetujui,</p>
                    <p class="font-bold text-gray-900 mt-0.5">Ketua Kwartir Daerah</p>
                    <p class="text-[8pt] text-gray-500">Gerakan Pramuka Jawa Barat</p>
                    <div class="h-20"></div>
                    <p class="font-bold underline text-gray-900">( .................................................... )</p>
                    <p class="text-[8pt] text-gray-600">Ketua Kwarda Jabar</p>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
