<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekapitulasi Program dan Rencana Anggaran - Kwarda Jawa Barat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Format Cetak Dokumen PDF Resmi */
        @page {
            size: A4 landscape;
            margin: 10mm 12mm 12mm 12mm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #111;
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
            padding: 16mm 18mm;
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

        table.matrix-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
            line-height: 1.25;
        }

        table.matrix-table th {
            background-color: #f3f4f6 !important;
            color: #111827;
            border: 1px solid #374151;
            padding: 6px 6px;
            text-align: center;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }

        table.matrix-table td {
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

            table.matrix-table {
                page-break-inside: auto;
            }

            table.matrix-table tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

            table.matrix-table thead {
                display: table-header-group;
            }

            table.matrix-table tfoot {
                display: table-footer-group;
            }

            .signature-block {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>

    <!-- ================= BILAH AKSI LAYAR (TIDAK TERCETAK DI PDF) ================= -->
    <div class="no-print bg-gray-900 text-white px-6 py-3 sticky top-0 z-50 shadow-md border-b border-gray-700">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center space-x-3">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-bold bg-white text-gray-900">
                    Template Format PDF
                </span>
                <span class="text-xs text-gray-300">
                    Format Dokumen Resmi Kwartir Daerah Gerakan Pramuka Jawa Barat
                </span>
            </div>

            <div class="flex items-center space-x-3">
                <a href="{{ route('perencanaan.rekap.index', request()->query()) }}"
                   class="inline-flex items-center px-3 py-1.5 rounded-lg border border-gray-600 bg-gray-800 hover:bg-gray-700 text-xs font-medium text-gray-200 transition">
                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Rekapitulasi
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
            Petunjuk: Pada kotak dialog browser yang muncul, pilih Tujuan (Destination): "Save as PDF" / "Simpan sebagai PDF" dan pastikan Tata Letak (Layout): "Landscape" / "Mendatar".
        </div>
    </div>

    <!-- ================= LEMBAR DOKUMEN CETAK (A4 LANDSCAPE) ================= -->
    <div class="page-sheet">

        <!-- KOP SURAT RESMI -->
        <div class="flex items-center justify-between pb-3">
            <div class="w-24 flex justify-center">
                <img src="{{ asset('logo.png') }}" alt="Logo Kwarda Jabar" style="max-height: 80px; width: auto; object-fit: contain;">
            </div>

            <div class="flex-1 text-center px-4">
                <h2 class="text-sm font-bold uppercase tracking-wider text-gray-900 leading-tight">
                    Gerakan Pramuka
                </h2>
                <h1 class="text-lg font-black uppercase tracking-wide text-gray-900 leading-tight">
                    Kwartir Daerah Jawa Barat
                </h1>
                <h3 class="text-xs font-bold uppercase text-gray-800 tracking-wider">
                    Badan Perencanaan dan Pengembangan (Renbang)
                </h3>
                <p class="text-[9.5pt] text-gray-600 mt-1 leading-tight">
                    Sekretariat: Jl. Cikutra No. 276A, Neglasari, Kec. Cibeunying Kaler, Kota Bandung, Jawa Barat 40124
                </p>
                <p class="text-[9pt] text-gray-500 leading-tight">
                    Telepon: (022) 7215886 | Email: kwardajabar@yahoo.com | Laman: https://pramukajabar.or.id
                </p>
            </div>

            <div class="w-24 text-right">
                <div class="border border-gray-400 p-1 text-[8pt] text-gray-600 text-center rounded">
                    <div class="font-bold text-gray-800">DOKUMEN</div>
                    <div class="text-[7.5pt]">PERENCANAAN</div>
                </div>
            </div>
        </div>

        <!-- GARIS GANDA KOP DINAS -->
        <div class="kop-border-top"></div>
        <div class="kop-border-bottom mb-4"></div>

        <!-- JUDUL DAN IDENTITAS DOKUMEN -->
        <div class="text-center mb-4">
            <h2 class="text-sm font-black uppercase tracking-wide text-gray-900 underline">
                Matriks Rekapitulasi Rencana Program dan Anggaran Kegiatan
            </h2>
            <div class="flex items-center justify-center space-x-4 text-[9pt] text-gray-700 mt-1 font-medium">
                <span>
                    Periode:
                    <strong>{{ $selectedPeriod ? $selectedPeriod->name . ' (' . $selectedPeriod->start_year . ' - ' . $selectedPeriod->end_year . ')' : 'Semua Periode' }}</strong>
                </span>
                <span>&bull;</span>
                <span>
                    Bidang:
                    <strong>{{ $selectedBidang ? $selectedBidang->name : 'Seluruh Bidang Kwarda Jabar' }}</strong>
                </span>
                <span>&bull;</span>
                <span>
                    Kategori:
                    <strong>
                        @if ($kategori === 'situasional')
                            Khusus Situasional / Kondisional
                        @elseif ($kategori === 'reguler')
                            Khusus Reguler
                        @else
                            Seluruh Kategori Usulan
                        @endif
                    </strong>
                </span>
            </div>
        </div>

        <!-- TABEL RINGKASAN EKSEKUTIF -->
        <table class="summary-table mb-4">
            <tbody>
                <tr class="bg-gray-50">
                    <td class="w-1/5">
                        <span class="text-gray-500 block text-[7.5pt] uppercase font-bold">Total Program Kerja</span>
                        <span class="text-[10pt] font-black text-gray-900">{{ number_format($summary['total_program'], 0, ',', '.') }}</span> Program
                    </td>
                    <td class="w-1/5">
                        <span class="text-gray-500 block text-[7.5pt] uppercase font-bold">Total Rincian Kegiatan</span>
                        <span class="text-[10pt] font-black text-gray-900">{{ number_format($summary['total_kegiatan'], 0, ',', '.') }}</span>
                        <span class="text-[8pt] text-gray-600 font-normal">({{ $summary['total_reguler'] }} Reguler, {{ $summary['total_situasional'] }} Situasional)</span>
                    </td>
                    <td class="w-1/5">
                        <span class="text-gray-500 block text-[7.5pt] uppercase font-bold">Total Target Peserta</span>
                        <span class="text-[10pt] font-black text-gray-900">{{ number_format($summary['total_peserta'], 0, ',', '.') }}</span> Orang
                    </td>
                    <td class="w-1/5">
                        <span class="text-gray-500 block text-[7.5pt] uppercase font-bold">Total Anggaran Usulan</span>
                        <span class="text-[10pt] font-black text-gray-900">Rp {{ number_format($summary['total_anggaran_usulan'], 0, ',', '.') }}</span>
                    </td>
                    <td class="w-1/5">
                        <span class="text-gray-500 block text-[7.5pt] uppercase font-bold">Total Alokasi NPHD</span>
                        <span class="text-[10pt] font-black text-gray-900">Rp {{ number_format($summary['total_anggaran_nphd'], 0, ',', '.') }}</span>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- TABEL MATRIKS UTAMA REKAPITULASI -->
        <table class="matrix-table mb-6">
            <thead>
                <tr>
                    <th style="width: 25px;">No</th>
                    <th style="width: 95px;">Bidang</th>
                    <th style="width: 170px;">Program Kerja &amp; Kegiatan</th>
                    <th style="width: 85px;">Penanggung Jawab</th>
                    <th style="width: 100px;">Waktu &amp; Tempat</th>
                    <th style="width: 155px;">Sasaran, Peserta &amp; Output</th>
                    <th style="width: 110px;">Alokasi Anggaran</th>
                    <th style="width: 110px;">Catatan Review Renbang</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp
                @forelse ($programs as $program)
                    @if ($program->kegiatans->isEmpty())
                        <tr>
                            <td class="text-center font-bold">{{ $no++ }}</td>
                            <td class="font-semibold text-gray-900">
                                {{ $program->bidang?->name ?? 'Lintas Bidang' }}
                            </td>
                            <td>
                                <div class="font-bold text-gray-900">{{ $program->name }}</div>
                                <div class="text-[7.5pt] text-gray-500 italic mt-0.5">Belum ada rincian kegiatan terdaftar</div>
                            </td>
                            <td>{{ $program->person_in_charge ?? '-' }}</td>
                            <td class="text-center text-gray-400">-</td>
                            <td class="text-center text-gray-400">-</td>
                            <td class="text-center text-gray-400">-</td>
                            <td class="text-gray-500 text-[8pt]">-</td>
                        </tr>
                    @else
                        @foreach ($program->kegiatans as $kegiatanIndex => $kegiatan)
                            <tr>
                                <td class="text-center font-bold text-gray-800">{{ $no++ }}</td>

                                {{-- Kolom Bidang --}}
                                <td class="font-medium text-gray-900">
                                    {{ $program->bidang?->name ?? 'Lintas Bidang' }}
                                </td>

                                {{-- Kolom Program & Kegiatan --}}
                                <td>
                                    <div class="text-[7.5pt] text-gray-600 uppercase font-semibold">
                                        {{ $program->name }}
                                    </div>
                                    <div class="font-bold text-gray-900 mt-0.5">
                                        {{ $kegiatan->name }}
                                    </div>
                                    <div class="mt-1">
                                        @if ($kegiatan->is_situasional)
                                            <span style="font-size: 7pt; font-weight: bold; border: 1px solid #111; padding: 1px 4px; display: inline-block;">
                                                SITUASIONAL / KONDISIONAL
                                            </span>
                                        @else
                                            <span style="font-size: 7pt; border: 1px solid #6b7280; padding: 1px 4px; display: inline-block; color: #374151;">
                                                REGULER
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                {{-- Penanggung Jawab --}}
                                <td>
                                    <div class="font-semibold text-gray-900">{{ $kegiatan->person_in_charge ?? $program->person_in_charge ?? '-' }}</div>
                                    @if ($kegiatan->kontak_pic)
                                        <div class="text-[7.5pt] text-gray-600">{{ $kegiatan->kontak_pic }}</div>
                                    @endif
                                </td>

                                {{-- Waktu & Lokasi --}}
                                <td>
                                    <div><strong>Waktu:</strong> {{ $kegiatan->bulan_pelaksanaan ?? '-' }}</div>
                                    <div class="mt-0.5"><strong>Lokasi:</strong> {{ $kegiatan->tempat ?? '-' }}</div>
                                </td>

                                {{-- Sasaran & Output --}}
                                <td>
                                    <div>
                                        <strong>Target:</strong> {{ number_format($kegiatan->target_peserta ?? 0, 0, ',', '.') }} orang
                                    </div>
                                    @if ($kegiatan->sasaran)
                                        <div class="text-[7.5pt] text-gray-600 mt-0.5">
                                            <strong>Sasaran:</strong> {{ Str::limit($kegiatan->sasaran, 70) }}
                                        </div>
                                    @endif
                                    @if ($kegiatan->outputs->isNotEmpty())
                                        <div class="mt-1 pt-1 border-t border-gray-300 text-[7.5pt]">
                                            <strong>Indikator Output:</strong>
                                            <ul class="list-disc list-inside pl-1 text-gray-700">
                                                @foreach ($kegiatan->outputs->take(2) as $out)
                                                    <li>{{ $out->indikator }} ({{ $out->target }} {{ $out->satuan }})</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </td>

                                {{-- Anggaran --}}
                                <td>
                                    @if ($kegiatan->is_situasional)
                                        <div class="text-[7.5pt] text-gray-600 font-semibold uppercase">Anggaran:</div>
                                        <div class="font-bold text-gray-900 text-[9pt]">
                                            Rp {{ number_format($kegiatan->anggaran_usulan, 0, ',', '.') }}
                                        </div>
                                        <div class="text-[7pt] text-gray-500 italic mt-0.5">
                                            *Tanpa NPHD (Kondisional)
                                        </div>
                                    @else
                                        <div class="text-[7.5pt] text-gray-600">Usulan:</div>
                                        <div class="font-bold text-gray-900">
                                            Rp {{ number_format($kegiatan->anggaran_usulan, 0, ',', '.') }}
                                        </div>
                                        <div class="text-[7.5pt] text-gray-600 mt-0.5">NPHD:</div>
                                        <div class="font-medium text-gray-800">
                                            Rp {{ number_format($kegiatan->anggaran_nphd, 0, ',', '.') }}
                                        </div>
                                    @endif
                                </td>

                                {{-- Review Renbang --}}
                                <td>
                                    @if ($kegiatan->catatan_renbang)
                                        <div class="text-gray-800 italic">
                                            "{{ $kegiatan->catatan_renbang }}"
                                        </div>
                                    @else
                                        <div class="text-gray-400 italic">Belum ada catatan</div>
                                    @endif
                                    <div class="mt-1 text-[7pt] uppercase font-bold text-gray-600">
                                        Status: {{ $kegiatan->status ?? 'Draft' }}
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-6 text-gray-500 italic">
                            Tidak ada data program atau kegiatan yang sesuai dengan kriteria penyaringan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="bg-gray-100 font-bold">
                    <td colspan="6" class="text-right uppercase px-3 py-2 text-gray-900">
                        Total Anggaran Keseluruhan:
                    </td>
                    <td class="py-2 text-gray-900">
                        <div class="text-[7.5pt] text-gray-600">Total Usulan:</div>
                        <div class="font-black text-[9pt]">Rp {{ number_format($summary['total_anggaran_usulan'], 0, ',', '.') }}</div>
                        <div class="text-[7.5pt] text-gray-600 mt-0.5">Total NPHD:</div>
                        <div class="font-bold text-[8.5pt]">Rp {{ number_format($summary['total_anggaran_nphd'], 0, ',', '.') }}</div>
                    </td>
                    <td></td>
                </tr>
            </tfoot>
        </table>

        <!-- LEMBAR PENGESAHAN / KOLOM TANDA TANGAN RESMI -->
        <div class="signature-block mt-8 pt-4">
            <div class="grid grid-cols-3 gap-6 text-center text-[8.5pt] text-gray-900 leading-normal">

                <!-- KOLOM 1: KETUA KWARDA -->
                <div>
                    <div>Mengetahui,</div>
                    <div class="font-bold uppercase mt-0.5">Kwartir Daerah Gerakan Pramuka<br>Jawa Barat</div>
                    <div class="text-[8pt] text-gray-600 font-medium">Ketua,</div>
                    <div style="height: 58px;"></div>
                    <div class="font-bold uppercase underline">( ............................................................ )</div>
                    <div class="text-[8pt] text-gray-600">NTA. ....................................................</div>
                </div>

                <!-- KOLOM 2: KEPALA BADAN RENBANG -->
                <div>
                    <div>Memeriksa dan Menyetujui,</div>
                    <div class="font-bold uppercase mt-0.5">Badan Perencanaan dan Pengembangan<br>(RENBANG) Kwarda Jabar</div>
                    <div class="text-[8pt] text-gray-600 font-medium">Kepala Badan,</div>
                    <div style="height: 58px;"></div>
                    <div class="font-bold uppercase underline">( ............................................................ )</div>
                    <div class="text-[8pt] text-gray-600">NTA. ....................................................</div>
                </div>

                <!-- KOLOM 3: TIM PENYUSUN / SEKRETARIAT -->
                <div>
                    <div>Bandung, {{ now()->locale('id')->isoFormat('D MMMM Y') }}</div>
                    <div class="font-bold uppercase mt-0.5">Penanggung Jawab Rekapitulasi<br>Sekretariat Renbang</div>
                    <div class="text-[8pt] text-gray-600 font-medium">Koordinator Verifikasi,</div>
                    <div style="height: 58px;"></div>
                    <div class="font-bold uppercase underline">( ............................................................ )</div>
                    <div class="text-[8pt] text-gray-600">NTA. ....................................................</div>
                </div>

            </div>
        </div>

        <!-- FOOTER RESMI DOKUMEN -->
        <div class="mt-8 pt-3 border-t border-gray-300 flex justify-between items-center text-[7.5pt] text-gray-500">
            <div>
                Sistem Informasi Perencanaan &amp; Pengembangan (RENBANG) - Kwartir Daerah Gerakan Pramuka Jawa Barat
            </div>
            <div>
                Waktu Cetak: {{ now()->translatedFormat('d F Y H:i') }} WIB | Halaman 1 dari 1 (Dokumen Rekapitulasi)
            </div>
        </div>

    </div>

</body>
</html>
