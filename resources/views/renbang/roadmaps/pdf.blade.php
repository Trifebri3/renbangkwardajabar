@php
    $ps = $roadmap->page_settings ?? [];
    $br = $roadmap->branding ?? [];
    $primaryColor = $br['primary_color'] ?? '#0F172A';
    $secondaryColor = $br['secondary_color'] ?? '#0D9488';
    $orgName = $br['organization_name'] ?? 'Kwartir Daerah Gerakan Pramuka Jawa Barat';
    $unitName = $br['unit_name'] ?? 'Badan Perencanaan dan Pengembangan (RENBANG)';
    $enabledTypes = collect($roadmap->sections ?? [])->where('enabled', true)->pluck('type')->all();
    if (empty($enabledTypes)) {
        $enabledTypes = ['cover', 'executive_summary', 'timeline_visual', 'milestone_table', 'indicators', 'closing'];
    }
    $logoFile = public_path($br['logo_path'] ?? 'logo.png');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $roadmap->title }} — Roadmap PDF</title>
    <style>
        @page {
            size: {{ strtoupper($ps['paper_size'] ?? 'A4') }} {{ $ps['orientation'] ?? 'landscape' }};
            margin: 14mm 14mm 16mm 14mm;
        }
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 9pt;
            color: #1e293b;
            line-height: 1.45;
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
        .doc-container {
            padding: {{ $isPreview ? '24px 32px; max-width: 1050px; margin: 20px auto; background: #fff; box-shadow: 0 2px 12px rgba(0,0,0,0.08);' : '0;' }};
        }
        .header-bar {
            border-bottom: 2px solid {{ $primaryColor }};
            padding-bottom: 8px;
            margin-bottom: 16px;
            font-size: 8pt;
            color: #64748b;
        }
        .cover-box {
            border-top: 6px solid {{ $primaryColor }};
            border-bottom: 3px solid {{ $secondaryColor }};
            padding: 36px 24px;
            text-align: center;
            margin-bottom: 20px;
            background: #f8fafc;
        }
        .section-title {
            font-size: 11pt;
            font-weight: bold;
            color: {{ $primaryColor }};
            border-left: 4px solid {{ $secondaryColor }};
            padding-left: 8px;
            margin: 18px 0 8px 0;
            text-transform: uppercase;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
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
        .timeline-grid {
            width: 100%;
            margin-top: 8px;
        }
        .timeline-card {
            border: 1px solid #cbd5e1;
            border-top: 3px solid {{ $secondaryColor }};
            padding: 8px;
            margin-bottom: 8px;
            background: #f8fafc;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 7pt;
            font-weight: bold;
            background: #e2e8f0;
            color: #0f172a;
        }
        .page-break { page-break-after: always; }
        .footer-note {
            margin-top: 24px;
            border-top: 1px solid #cbd5e1;
            padding-top: 8px;
            font-size: 7.5pt;
            color: #64748b;
        }
        @media print {
            .toolbar { display: none !important; }
            .doc-container { box-shadow: none !important; margin: 0 !important; padding: 0 !important; max-width: 100% !important; }
        }
    </style>
</head>
<body style="background: {{ $isPreview ? '#f1f5f9' : '#ffffff' }};">
    @if($isPreview)
        <div class="toolbar">
            <div><strong>Preview Roadmap PDF</strong> — {{ $roadmap->title }}</div>
            <div>
                <a href="{{ route('renbang.roadmaps.show', $roadmap) }}" style="background:#334155;">&larr; Kembali ke Studio</a>
                <button type="button" onclick="window.print()">Cetak Browser</button>
                <a href="{{ route('renbang.roadmaps.export-pdf', $roadmap) }}">Download PDF (Server)</a>
            </div>
        </div>
    @endif

    <div class="doc-container">
        <div class="header-bar">
            <strong>{{ $ps['header_text'] ?? 'RENBANG Management Center' }}</strong> &bull; {{ $orgName }}
        </div>

        @if(in_array('cover', $enabledTypes, true))
            <div class="cover-box">
                @if(file_exists($logoFile))
                    <img src="{{ $isPreview ? asset($br['logo_path'] ?? 'logo.png') : $logoFile }}" alt="Logo" style="height: 64px; margin-bottom: 12px;">
                @endif
                <div style="font-size: 9pt; font-weight: bold; color: {{ $secondaryColor }}; text-transform: uppercase; letter-spacing: 1px;">
                    {{ $roadmap->template_type }} ({{ $roadmap->start_year }} – {{ $roadmap->end_year }})
                </div>
                <h1 style="font-size: 18pt; color: {{ $primaryColor }}; margin: 8px 0 6px 0;">{{ $roadmap->title }}</h1>
                <div style="font-size: 10pt; color: #475569;">{{ $roadmap->subtitle }}</div>
                <div style="margin-top: 16px; font-size: 8.5pt; color: #334155;">
                    <strong>{{ $orgName }}</strong><br>
                    {{ $unitName }}<br>
                    Status Dokumen: <strong>{{ strtoupper($roadmap->status) }}</strong> &bull; Tanggal Cetak: {{ now()->format('d/m/Y') }}
                </div>
            </div>
        @endif

        @if(in_array('executive_summary', $enabledTypes, true))
            <div class="section-title">1. Executive Summary</div>
            <p style="white-space: pre-line;">{{ $roadmap->executive_summary ?: 'Belum ada ringkasan eksekutif.' }}</p>
        @endif

        @if(in_array('timeline_visual', $enabledTypes, true))
            <div class="section-title">2. Timeline Visual per Tahun</div>
            <div class="timeline-grid">
                @forelse($itemsByYear as $year => $yearItems)
                    <div class="timeline-card">
                        <strong style="color: {{ $primaryColor }}; font-size: 9.5pt;">Tahun {{ $year }}</strong>
                        <ul style="margin: 4px 0 0 16px; padding: 0;">
                            @foreach($yearItems as $yi)
                                <li style="margin-bottom: 3px;">
                                    <strong>[{{ $yi->phase }}{{ $yi->quarter ? ' - '.$yi->quarter : '' }}]</strong>
                                    {{ $yi->milestone }} — <em>{{ $yi->strategic_program }}</em>
                                    <span class="badge">{{ $yi->progress_percent }}%</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @empty
                    <p>Belum ada milestone terdaftar.</p>
                @endforelse
            </div>
        @endif

        @if(in_array('milestone_table', $enabledTypes, true))
            <div class="section-title">3. Tabel Milestone &amp; Tahapan</div>
            <table>
                <thead>
                    <tr>
                        <th style="width: 28px;">No</th>
                        <th>Fase &amp; Tahun</th>
                        <th>Program Strategis</th>
                        <th>Milestone</th>
                        <th>PIC</th>
                        <th>Prioritas</th>
                        <th>Status / Progres</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roadmap->items as $idx => $item)
                        <tr>
                            <td style="text-align:center;">{{ $idx + 1 }}</td>
                            <td><strong>{{ $item->phase }}</strong><br>{{ $item->year }} {{ $item->quarter }}</td>
                            <td>{{ $item->strategic_program }}</td>
                            <td>{{ $item->milestone }}</td>
                            <td>{{ $item->pic ?: '-' }}</td>
                            <td style="text-transform: uppercase;">{{ $item->priority }}</td>
                            <td>{{ strtoupper($item->status) }} ({{ $item->progress_percent }}%)</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;">Belum ada milestone.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @endif

        @if(in_array('indicators', $enabledTypes, true))
            <div class="section-title">4. Indikator Keberhasilan &amp; Target</div>
            <table>
                <thead>
                    <tr>
                        <th>Program Strategis</th>
                        <th>Indikator Keberhasilan</th>
                        <th>Target</th>
                        <th>Tahun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roadmap->items as $item)
                        <tr>
                            <td>{{ $item->strategic_program }}</td>
                            <td>{{ $item->indicator ?: '-' }}</td>
                            <td><strong>{{ $item->target_value ?: '-' }}</strong></td>
                            <td>{{ $item->year }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="text-align:center;">Belum ada indikator.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @endif

        @if(in_array('closing', $enabledTypes, true))
            <div class="section-title">5. Penutup &amp; Pengesahan</div>
            <p style="white-space: pre-line;">{{ $roadmap->closing_notes ?: 'Dokumen roadmap ini menjadi acuan bersama dalam pelaksanaan program.' }}</p>

            <table style="margin-top: 20px; border: none;">
                <tr>
                    <td style="border: none; text-align: center; width: 50%;">
                        Disusun oleh,<br><strong>{{ $unitName }}</strong>
                        <div style="height: 48px;"></div>
                        <strong>{{ $roadmap->creator?->name ?? '( ............................ )' }}</strong>
                    </td>
                    <td style="border: none; text-align: center; width: 50%;">
                        Disetujui oleh,<br><strong>Pimpinan {{ $orgName }}</strong>
                        <div style="height: 48px;"></div>
                        <strong>{{ $roadmap->approver?->name ?? '( ............................ )' }}</strong>
                    </td>
                </tr>
            </table>
        @endif

        <div class="footer-note">
            {{ $ps['footer_text'] ?? 'Dokumen Roadmap Resmi — RENBANG Management Center' }}
        </div>
    </div>
</body>
</html>
