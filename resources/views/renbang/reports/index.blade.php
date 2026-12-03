@extends('layouts.renbang', ['title' => 'Report Studio & Template Library — RENBANG', 'breadcrumb' => 'Evaluasi & Laporan / Report Studio'])

@section('content')
<div class="py-5 space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900">Report Studio &amp; Template Library</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Pilih template standar, susun laporan otomatis berbasis data aktual dengan bantuan AI, atur layout tanpa kode, lalu ekspor PDF / DOCX / Excel.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('renbang.evaluasi.index') }}" class="px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700">&larr; Kembali</a>
            <a href="{{ route('renbang.reports.create') }}" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold">+ Buat Laporan Baru</a>
        </div>
    </div>

    <!-- Daftar Laporan Tersimpan -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
            <h2 class="text-sm font-bold text-slate-900">Dokumen Laporan Tersimpan ({{ $reports->count() }})</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">Judul &amp; Jenis Laporan</th>
                        <th class="py-3 px-4">Sumber Data</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-center">Export &amp; Studio</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($reports as $rep)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $rep->title }}</div>
                                <div class="text-[11px] text-slate-500">{{ $rep->report_type }} &bull; {{ count($rep->sections ?? []) }} bagian</div>
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                {{ $rep->dataset?->name ?? ($rep->planningPeriod?->name ?? 'Data Sistem RENBANG') }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $rep->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($rep->status === 'review' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                                    {{ $rep->status }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex flex-wrap items-center justify-center gap-1.5">
                                    <a href="{{ route('renbang.reports.edit', $rep) }}" class="px-2.5 py-1 rounded-lg bg-slate-900 text-white font-semibold">Edit Layout</a>
                                    <a href="{{ route('renbang.reports.preview', $rep) }}" target="_blank" class="px-2.5 py-1 rounded-lg border border-slate-300 text-slate-700 font-semibold">Preview</a>
                                    <a href="{{ route('renbang.reports.export-pdf', $rep) }}" class="px-2.5 py-1 rounded-lg bg-teal-600 text-white font-semibold">PDF</a>
                                    <a href="{{ route('renbang.reports.export-docx', $rep) }}" class="px-2.5 py-1 rounded-lg bg-blue-900 text-white font-semibold">DOCX</a>
                                    <a href="{{ route('renbang.reports.export-excel', $rep) }}" class="px-2.5 py-1 rounded-lg bg-emerald-700 text-white font-semibold">Excel</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-8 text-center text-slate-400">Belum ada dokumen laporan. Pilih template di bawah atau klik "+ Buat Laporan Baru".</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TEMPLATE LIBRARY -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
        <div>
            <h2 class="text-base font-extrabold text-slate-900">Template Library (Laporan &amp; Roadmap)</h2>
            <p class="text-xs text-slate-500">Pilih template standar organisasi, duplikasi untuk kustomisasi, atau langsung pakai untuk menyusun dokumen baru.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($templates as $tpl)
                <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/70 flex flex-col justify-between gap-3">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $tpl->type === 'roadmap' ? 'bg-blue-900 text-white' : 'bg-slate-900 text-white' }}">
                                {{ $tpl->type }}
                            </span>
                            <span class="text-[10px] font-semibold text-teal-700">{{ $tpl->category }}</span>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900 mt-2">{{ $tpl->name }}</h3>
                        <p class="text-xs text-slate-500 mt-1">{{ $tpl->description }}</p>
                        <div class="text-[10px] text-slate-400 mt-2">
                            {{ count($tpl->sections ?? []) }} section &bull; {{ strtoupper($tpl->page_settings['orientation'] ?? 'portrait') }} A4
                        </div>
                    </div>
                    <div class="flex items-center gap-2 pt-2 border-t border-slate-200">
                        @if($tpl->type === 'report')
                            <a href="{{ route('renbang.reports.create', ['template_id' => $tpl->id]) }}" class="flex-1 text-center py-1.5 px-3 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold">
                                Gunakan Template
                            </a>
                        @else
                            <a href="{{ route('renbang.perencanaan.index', ['section' => 'roadmap']) }}" class="flex-1 text-center py-1.5 px-3 rounded-lg bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold">
                                Pakai di Roadmap
                            </a>
                        @endif
                        <form method="POST" action="{{ route('renbang.templates.duplicate', $tpl) }}">
                            @csrf
                            <button type="submit" class="py-1.5 px-2.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-xs font-semibold text-slate-700">
                                Duplikasi
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
