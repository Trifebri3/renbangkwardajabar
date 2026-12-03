@extends('layouts.renbang', ['title' => $dashboard->title . ' — Custom Dashboard', 'breadcrumb' => 'Evaluasi & Laporan / Dashboard / ' . $dashboard->title])

@section('content')
<div class="py-5 space-y-6">
    <!-- Top Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900">{{ $dashboard->title }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Dataset: <strong>{{ $dashboard->dataset?->name ?? '-' }}</strong> &bull; {{ count($rows) }} baris aktif</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('renbang.dashboards.index') }}" class="px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700">&larr; Semua Dashboard</a>
            @if($dashboard->dataset)
                <a href="{{ route('renbang.datasets.export-excel', $dashboard->dataset) }}" class="px-3.5 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold">Unduh Data Excel</a>
            @endif
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <form method="GET" action="{{ route('renbang.dashboards.show', $dashboard) }}" class="flex flex-wrap items-end gap-3 text-xs">
            <div>
                <label class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Filter Kolom</label>
                <select name="filter_col" class="rounded-xl border-slate-300 text-xs">
                    <option value="">-- Tanpa Filter --</option>
                    @foreach($columns as $col)
                        <option value="{{ $col }}" {{ $filterCol === $col ? 'selected' : '' }}>{{ $col }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Nilai Filter</label>
                <input type="text" name="filter_val" value="{{ $filterVal }}" placeholder="Contoh: Binamuda" class="rounded-xl border-slate-300 text-xs">
            </div>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white font-semibold">Filter</button>
            @if($filterCol || $filterVal)
                <a href="{{ route('renbang.dashboards.show', $dashboard) }}" class="px-3 py-2 text-slate-500 font-semibold">Reset</a>
            @endif
        </form>
    </div>

    <!-- KPI Widgets -->
    @php
        $kpiWidgets = collect($dashboard->widgets ?? [])->where('type', 'kpi');
        $chartWidgets = collect($dashboard->widgets ?? [])->whereIn('type', ['bar', 'line', 'doughnut']);
        $tableWidgets = collect($dashboard->widgets ?? [])->where('type', 'table');
    @endphp

    @if($kpiWidgets->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($kpiWidgets as $w)
                @php
                    $col = $w['metric_column'] ?? '';
                    $agg = $w['aggregation'] ?? 'sum';
                    $stat = $analytics['numeric_stats'][$col] ?? null;
                    $val = $stat ? ($agg === 'avg' ? $stat['mean'] : ($agg === 'min' ? $stat['min'] : ($agg === 'max' ? $stat['max'] : ($agg === 'count' ? $stat['count'] : $stat['sum'])))) : count($rows);
                @endphp
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm relative">
                    <div class="flex items-center justify-between">
                        <div class="text-[10px] font-bold uppercase text-slate-400">{{ $w['title'] }}</div>
                        <form method="POST" action="{{ route('renbang.dashboards.widgets.destroy', [$dashboard, $w['id']]) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-[10px] text-slate-400 hover:text-red-600">&times;</button>
                        </form>
                    </div>
                    <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ number_format((float) $val, 2, ',', '.') }}</div>
                    <div class="text-[10px] text-teal-700 font-semibold uppercase mt-1">{{ $agg }} ({{ $col ?: 'Baris' }})</div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Chart Widgets -->
    @if($chartWidgets->isNotEmpty())
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach($chartWidgets as $w)
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-sm font-bold text-slate-900">{{ $w['title'] }}</h3>
                        <form method="POST" action="{{ route('renbang.dashboards.widgets.destroy', [$dashboard, $w['id']]) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-slate-400 hover:text-red-600">Hapus</button>
                        </form>
                    </div>
                    <div class="h-64">
                        <canvas id="chart-{{ $w['id'] }}"></canvas>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Table Widgets -->
    @foreach($tableWidgets as $w)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">{{ $w['title'] }}</h3>
                <form method="POST" action="{{ route('renbang.dashboards.widgets.destroy', [$dashboard, $w['id']]) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs text-slate-400 hover:text-red-600">Hapus Widget</button>
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold border-b border-slate-200">
                        <tr>
                            @foreach($columns as $col)
                                <th class="py-2.5 px-3">{{ $col }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach(array_slice($rows, 0, 30) as $r)
                            <tr>
                                @foreach($columns as $col)
                                    <td class="py-2 px-3 text-slate-700">{{ $r[$col] ?? '—' }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach

    <!-- Form Tambah Widget Baru -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <h3 class="text-sm font-bold text-slate-900 mb-3">Tambah Widget Baru (KPI / Grafik / Tabel)</h3>
        <form method="POST" action="{{ route('renbang.dashboards.widgets.store', $dashboard) }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 text-xs items-end">
            @csrf
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Tipe Widget</label>
                <select name="type" class="w-full rounded-xl border-slate-300 text-xs">
                    <option value="kpi">KPI Card</option>
                    <option value="bar">Bar Chart</option>
                    <option value="line">Line Chart (Tren)</option>
                    <option value="doughnut">Doughnut Chart</option>
                    <option value="table">Tabel Data</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Judul Widget</label>
                <input type="text" name="title" required placeholder="Judul widget..." class="w-full rounded-xl border-slate-300 text-xs">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Kolom Label (X)</label>
                <select name="label_column" class="w-full rounded-xl border-slate-300 text-xs">
                    <option value="">-- Opsional --</option>
                    @foreach($columns as $col)
                        <option value="{{ $col }}">{{ $col }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Kolom Nilai (Y)</label>
                <select name="metric_column" class="w-full rounded-xl border-slate-300 text-xs">
                    <option value="">-- Opsional --</option>
                    @foreach($columns as $col)
                        <option value="{{ $col }}">{{ $col }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Agregasi</label>
                <select name="aggregation" class="w-full rounded-xl border-slate-300 text-xs">
                    <option value="sum">Total (Sum)</option>
                    <option value="avg">Rata-rata (Avg)</option>
                    <option value="max">Maksimum</option>
                    <option value="min">Minimum</option>
                    <option value="count">Jumlah Baris</option>
                </select>
            </div>
            <button type="submit" class="py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold">+ Tambah</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const rows = @json($rows);
    const chartWidgets = @json($chartWidgets->values());
    const palette = ['#0F172A', '#0D9488', '#1D4ED8', '#D97706', '#059669', '#64748B'];

    const parseNum = (v) => {
        if (typeof v === 'number') return v;
        if (!v) return 0;
        const cleaned = String(v).replace(/Rp|IDR|%|\s/gi, '').replace(/\./g, '').replace(',', '.');
        return parseFloat(cleaned) || 0;
    };

    chartWidgets.forEach((w) => {
        const canvas = document.getElementById('chart-' + w.id);
        if (!canvas || typeof Chart === 'undefined') return;

        const grouped = {};
        rows.forEach((r, idx) => {
            const label = w.label_column ? String(r[w.label_column] ?? ('Baris ' + (idx + 1))) : ('Baris ' + (idx + 1));
            const val = w.metric_column ? parseNum(r[w.metric_column]) : 1;
            grouped[label] = (grouped[label] || 0) + val;
        });

        const labels = Object.keys(grouped).slice(0, 15);
        const values = labels.map((l) => grouped[l]);

        new Chart(canvas, {
            type: w.type === 'doughnut' ? 'doughnut' : (w.type === 'line' ? 'line' : 'bar'),
            data: {
                labels: labels,
                datasets: [{
                    label: w.metric_column || w.title,
                    data: values,
                    backgroundColor: w.type === 'doughnut' ? palette : '#0D9488',
                    borderColor: '#0F172A',
                    borderRadius: 6,
                    tension: 0.3,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    });
});
</script>
@endpush
