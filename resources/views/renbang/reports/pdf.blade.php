@php
    $ps = $report->page_settings ?? [];
    $br = $report->branding ?? [];
    $primaryColor = $br['primary_color'] ?? '#0F172A';
    $secondaryColor = $br['secondary_color'] ?? '#0D9488';
    $orgName = $br['organization_name'] ?? 'Kwartir Daerah Gerakan Pramuka Jawa Barat';
    $unitName = $br['unit_name'] ?? 'Badan Perencanaan dan Pengembangan (RENBANG)';
    $margin = (int) ($ps['margin_top'] ?? 15);
    $lineHeight = ($ps['spacing'] ?? 'normal') === 'relaxed' ? '1.65' : (($ps['spacing'] ?? 'normal') === 'compact' ? '1.3' : '1.48');
    $logoFile = public_path($br['logo_path'] ?? 'logo.png');
    $kpis = $snapshot['kpis'];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $report->title }}</title>
    <style>
        @page {
            size: {{ strtoupper($ps['paper_size'] ?? 'A4') }} {{ $ps['orientation'] ?? 'portrait' }};
            margin: {{ $margin }}mm {{ $margin }}mm {{ $margin + 2 }}mm {{ $margin }}mm;
        }
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 9pt;
            color: #1e293b;
            line-height: {{ $lineHeight }};
            margin: 0;
            padding: 0;
        }
        .toolbar {
            background: #0f172a;
            color: #fff;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
        }
        .toolbar a, .toolbar button {
            color: #fff;
            background: #0d9488;
            border: none;
            padding: 6px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            margin-left: 8px;
        }
        .sheet {
            padding: {{ $isPreview ? '26px 34px; max-width: 960px; margin: 20px auto; background: #fff; box-shadow: 0 2px 14px rgba(0,0,0,0.08);' : '0;' }};
        }
        .header-strip {
            border-bottom: 2px solid {{ $primaryColor }};
            padding-bottom: 6px;
            margin-bottom: 14px;
            font-size: 7.5pt;
            color: #64748b;
        }
        .cover {
            border-top: 6px solid {{ $primaryColor }};
            border-bottom: 3px solid {{ $secondaryColor }};
            background: #f8fafc;
            padding: 40px 24px;
            text-align: center;
            margin-bottom: 18px;
        }
        .sec-heading {
            font-size: 11pt;
            font-weight: bold;
            color: {{ $primaryColor }};
            border-left: 4px solid {{ $secondaryColor }};
            padding-left: 8px;
            margin: 18px 0 8px 0;
            text-transform: uppercase;
        }
        .callout {
            border-left: 4px solid {{ $secondaryColor }};
            background: #f0fdfa;
            padding: 10px 12px;
            margin: 10px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            font-size: 8pt;
        }
        th {
            background: {{ $primaryColor }};
            color: #ffffff;
            padding: 6px;
            border: 1px solid #cbd5e1;
            text-align: left;
        }
        td {
            padding: 5px 6px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
        }
        .kpi-table td {
            text-align: center;
            background: #f8fafc;
            padding: 10px 6px;
        }
        .bar-track {
            width: 100%;
            height: 8px;
            background: #e2e8f0;
        }
        .bar-fill {
            height: 8px;
            background: {{ $secondaryColor }};
        }
        .page-break {
            page-break-after: always;
        }
        .footer-strip {
            margin-top: 24px;
            border-top: 1px solid #cbd5e1;
            padding-top: 6px;
            font-size: 7.5pt;
            color: #64748b;
        }
        @media print {
            .toolbar { display: none !important; }
            .sheet { box-shadow: none !important; margin: 0 !important; padding: 0 !important; max-width: 100% !important; }
        }
    </style>
</head>
<body style="background: {{ $isPreview ? '#f1f5f9' : '#ffffff' }};">
    @if($isPreview)
        <div class="toolbar">
            <div><strong>Preview Laporan PDF</strong> — {{ $report->title }}</div>
            <div>
                <a href="{{ route('renbang.reports.edit', $report) }}" style="background:#334155;">&larr; Kembali ke Studio</a>
                <button type="button" onclick="window.print()">Cetak Browser</button>
                <a href="{{ route('renbang.reports.export-pdf', $report) }}">Download PDF (Server)</a>
            </div>
        </div>
    @endif

    <div class="sheet">
        <div class="header-strip">
            <strong>{{ $ps['header_text'] ?? 'RENBANG Management Center' }}</strong> &bull; {{ $orgName }} &bull; {{ now()->format('d/m/Y') }}
        </div>

        @foreach($report->sections ?? [] as $idx => $sec)
            @php $type = $sec['type'] ?? 'paragraph'; @endphp

            @if($type === 'page_break')
                <div class="page-break"></div>

            @elseif($type === 'cover')
                <div class="cover">
                    @if(file_exists($logoFile))
                        <img src="{{ $isPreview ? asset($br['logo_path'] ?? 'logo.png') : $logoFile }}" alt="Logo" style="height: 68px; margin-bottom: 12px;">
                    @endif
                    <div style="font-size: 8.5pt; font-weight: bold; color: {{ $secondaryColor }}; text-transform: uppercase; letter-spacing: 1px;">
                        {{ $report->report_type }}
                    </div>
                    <h1 style="font-size: 18pt; color: {{ $primaryColor }}; margin: 8px 0 6px 0;">{{ $report->title }}</h1>
                    <div style="font-size: 10pt; color: #475569;">{{ $report->subtitle ?: $sec['content'] }}</div>
                    <div style="margin-top: 18px; font-size: 8.5pt; color: #334155;">
                        <strong>{{ $orgName }}</strong><br>
                        {{ $unitName }}<br>
                        Periode: {{ $period?->name ?? 'Aktif' }} &bull; Status: <strong>{{ strtoupper($report->status) }}</strong>
                    </div>
                </div>

            @elseif($type === 'toc')
                <div class="sec-heading">{{ $sec['title'] }}</div>
                <ol style="margin: 6px 0 12px 18px; padding: 0;">
                    @foreach($report->sections ?? [] as $tocSec)
                        @if(!in_array($tocSec['type'] ?? '', ['cover', 'toc', 'page_break'], true))
                            <li style="margin-bottom: 3px;">{{ $tocSec['title'] }}</li>
                        @endif
                    @endforeach
                </ol>

            @elseif($type === 'kpi_card')
                <div class="sec-heading">{{ $sec['title'] }}</div>
                <table class="kpi-table">
                    <tr>
                        <td style="width: 25%;">
                            <div style="font-size: 7pt; color: #64748b; text-transform: uppercase;">Program &amp; Kegiatan</div>
                            <div style="font-size: 13pt; font-weight: bold; color: {{ $primaryColor }};">{{ $kpis['total_kegiatan'] }}</div>
                            <div style="font-size: 7.5pt;">{{ $kpis['total_program'] }} Program ({{ $kpis['persen_progres'] }}% terlapor)</div>
                        </td>
                        <td style="width: 25%;">
                            <div style="font-size: 7pt; color: #64748b; text-transform: uppercase;">Usulan / NPHD</div>
                            <div style="font-size: 10pt; font-weight: bold; color: {{ $primaryColor }};">Rp {{ number_format($kpis['total_usulan'], 0, ',', '.') }}</div>
                            <div style="font-size: 7.5pt;">NPHD: Rp {{ number_format($kpis['total_nphd'], 0, ',', '.') }}</div>
                        </td>
                        <td style="width: 25%;">
                            <div style="font-size: 7pt; color: #64748b; text-transform: uppercase;">Realisasi Penyerapan</div>
                            <div style="font-size: 10pt; font-weight: bold; color: {{ $secondaryColor }};">Rp {{ number_format($kpis['total_realisasi'], 0, ',', '.') }}</div>
                            <div style="font-size: 7.5pt;">Serapan {{ $kpis['persen_penyerapan'] }}%</div>
                        </td>
                        <td style="width: 25%;">
                            <div style="font-size: 7pt; color: #64748b; text-transform: uppercase;">Capaian Peserta</div>
                            <div style="font-size: 13pt; font-weight: bold; color: {{ $primaryColor }};">{{ number_format($kpis['realisasi_peserta'], 0, ',', '.') }}</div>
                            <div style="font-size: 7.5pt;">Target {{ number_format($kpis['target_peserta'], 0, ',', '.') }} ({{ $kpis['persen_peserta'] }}%)</div>
                        </td>
                    </tr>
                </table>

            @elseif($type === 'chart')
                <div class="sec-heading">{{ $sec['title'] }}</div>
                <p style="margin: 4px 0 8px 0;">{{ $sec['content'] }}</p>
                <table>
                    <thead>
                        <tr>
                            <th style="width: 32%;">Bidang Pelaksana</th>
                            <th style="width: 48%;">Visualisasi Progres Pelaksanaan</th>
                            <th style="width: 20%; text-align:right;">Serapan Anggaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($snapshot['bidang_comparison'] as $b)
                            <tr>
                                <td><strong>[{{ $b['code'] }}]</strong> {{ $b['name'] }}</td>
                                <td>
                                    <div class="bar-track">
                                        <div class="bar-fill" style="width: {{ min(100, $b['progres_percent']) }}%;"></div>
                                    </div>
                                    <span style="font-size: 7pt; color: #475569;">{{ $b['progres_percent'] }}% ({{ $b['reported_count'] }}/{{ $b['kegiatans_count'] }} kegiatan)</span>
                                </td>
                                <td style="text-align:right; font-weight:bold;">{{ $b['serapan_percent'] }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            @elseif($type === 'table')
                <div class="sec-heading">{{ $sec['title'] }}</div>
                @if(!empty($sec['content']))
                    <p style="margin: 2px 0 6px 0;">{{ $sec['content'] }}</p>
                @endif
                <table>
                    <thead>
                        <tr>
                            @foreach($tableHeaders as $h)
                                <th>{{ $h }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tableRows as $r)
                            <tr>
                                @foreach($r as $cell)
                                    <td>{{ $cell }}</td>
                                @endforeach
                            </tr>
                        @empty
                            <tr><td colspan="{{ max(1, count($tableHeaders)) }}" style="text-align:center;">Tidak ada data tabel.</td></tr>
                        @endforelse
                    </tbody>
                </table>

            @elseif($type === 'callout')
                <div class="sec-heading">{{ $sec['title'] }}</div>
                <div class="callout" style="white-space: pre-line;">{{ $sec['content'] }}</div>

            @elseif($type === 'signature_block' || $type === 'approval_page')
                <div class="sec-heading">{{ $sec['title'] }}</div>
                <table style="border: none; margin-top: 16px;">
                    <tr>
                        <td style="border: none; text-align:center; width: 50%;">
                            Disiapkan oleh,<br><strong>{{ $unitName }}</strong>
                            <div style="height: 52px;"></div>
                            <strong>{{ $report->creator?->name ?? '( .............................. )' }}</strong>
                        </td>
                        <td style="border: none; text-align:center; width: 50%;">
                            Bandung, {{ now()->format('d/m/Y') }}<br><strong>Mengetahui &amp; Menyetujui</strong>
                            <div style="height: 52px;"></div>
                            <strong>{{ $report->approver?->name ?? '( .............................. )' }}</strong>
                        </td>
                    </tr>
                </table>

            @else
                <div class="sec-heading">{{ $sec['title'] }}</div>
                <p style="white-space: pre-line; margin: 4px 0 10px 0;">{{ $sec['content'] }}</p>
            @endif
        @endforeach

        @if(!empty($report->data_sources))
            <div style="margin-top: 14px; font-size: 7.5pt; color: #475569;">
                <strong>Sumber Data Aktual:</strong> {{ implode(' • ', $report->data_sources) }}
            </div>
        @endif

        <div class="footer-strip">
            {{ $ps['footer_text'] ?? 'Dokumen Resmi RENBANG Management Center — Kwarda Jawa Barat' }}
        </div>
    </div>
</body>
</html>
