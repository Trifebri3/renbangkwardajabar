@extends('layouts.renbang', ['title' => 'Buat Laporan Baru — Report Studio', 'breadcrumb' => 'Evaluasi & Laporan / Buat Laporan'])

@section('content')
<div class="py-5 max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-5">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Buat Laporan Profesional Baru</h1>
                <p class="text-xs text-slate-500 mt-0.5">Pilih 1 dari 10 jenis laporan standar, template layout, dan sumber data aktual.</p>
            </div>
            <a href="{{ route('renbang.reports.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">&larr; Kembali</a>
        </div>

        <form method="POST" action="{{ route('renbang.reports.store') }}" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-slate-700 mb-1">Judul Laporan</label>
                <input type="text" name="title" required placeholder="Contoh: Laporan Evaluasi & Realisasi Program Kerja Kwarda Jabar 2026" class="w-full rounded-xl border-slate-300 text-xs">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Subjudul (Opsional)</label>
                <input type="text" name="subtitle" placeholder="Kwartir Daerah Gerakan Pramuka Jawa Barat" class="w-full rounded-xl border-slate-300 text-xs">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Jenis Laporan (10 Standar RENBANG)</label>
                    <select name="report_type" class="w-full rounded-xl border-slate-300 text-xs">
                        @foreach($reportTypes as $rt)
                            <option value="{{ $rt }}" {{ $selectedType === $rt ? 'selected' : '' }}>{{ $rt }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Template Layout (Template Library)</label>
                    <select name="template_id" class="w-full rounded-xl border-slate-300 text-xs">
                        @foreach($templates as $tpl)
                            <option value="{{ $tpl->id }}" {{ $selectedTemplateId === $tpl->id ? 'selected' : '' }}>{{ $tpl->name }} ({{ $tpl->category }})</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Sumber Data Periode Perencanaan</label>
                    <select name="planning_period_id" class="w-full rounded-xl border-slate-300 text-xs">
                        <option value="">-- Periode Aktif --</option>
                        @foreach($periods as $p)
                            <option value="{{ $p->id }}" {{ $selectedPeriodId === $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Lampirkan Dataset Analitik (Opsional)</label>
                    <select name="dataset_id" class="w-full rounded-xl border-slate-300 text-xs">
                        <option value="">-- Gunakan Data Program/Anggaran Sistem --</option>
                        @foreach($datasets as $ds)
                            <option value="{{ $ds->id }}" {{ $selectedDatasetId === $ds->id ? 'selected' : '' }}>{{ $ds->name }} ({{ $ds->row_count }} baris)</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('renbang.reports.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold">Batal</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold transition">
                    Lanjut ke Report Layout Studio &rarr;
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
