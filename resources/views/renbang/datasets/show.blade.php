@extends('layouts.renbang', ['title' => $dataset->name . ' — Data & Analytics Studio', 'breadcrumb' => 'Evaluasi & Laporan / Dataset / ' . $dataset->code])

@section('content')
<div class="py-5 space-y-6" x-data="{
    tab: 'quality',
    aiLoading: false,
    aiContent: '',
    aiWarning: '',
    aiSources: [],
    async askAi(feature, instruction) {
        this.aiLoading = true;
        this.aiWarning = '';
        try {
            const res = await fetch('{{ route('renbang.ai.assist') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    feature: feature,
                    dataset_id: {{ $dataset->id }},
                    instruction: instruction
                })
            });
            const data = await res.json();
            this.aiContent = data.content || '';
            this.aiWarning = data.warning || '';
            this.aiSources = data.data_sources || [];
        } catch (e) {
            this.aiWarning = 'Gagal menghubungi layanan AI.';
        } finally {
            this.aiLoading = false;
        }
    }
}">

    <!-- Header -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-900 text-white">{{ $dataset->code }}</span>
                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-teal-100 text-teal-800">Versi {{ $dataset->current_version }}</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ in_array($dataset->status, ['cleaned', 'published'], true) ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $dataset->status }}</span>
            </div>
            <h1 class="text-xl font-extrabold text-slate-900 mt-1">{{ $dataset->name }}</h1>
            <p class="text-xs text-slate-500">{{ $dataset->description ?: 'Kategori: ' . $dataset->category }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('renbang.datasets.index') }}" class="px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">&larr; Semua Dataset</a>
            <button type="button" @click="askAi('analytics_assistant', 'Ringkas struktur dataset, interpretasikan statistik aktual, temukan anomali/pola, dan berikan rekomendasi berbasis bukti data.')" :disabled="aiLoading" class="px-3.5 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold">
                <span x-show="!aiLoading">AI Data &amp; Analytics Assistant</span>
                <span x-show="aiLoading" style="display:none;">Menganalisis...</span>
            </button>
            <a href="{{ route('renbang.datasets.export-excel', $dataset) }}" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-xs font-semibold text-slate-800">Export Excel</a>
            <a href="{{ route('renbang.reports.create', ['type' => 'Data Analysis Report', 'dataset_id' => $dataset->id]) }}" class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">
                Buat Laporan PDF &rarr;
            </a>
        </div>
    </div>

    <!-- Panel Output AI Assistant (Source-Grounded) -->
    <div x-show="aiContent !== ''" style="display: none;" class="bg-teal-50 border border-teal-200 rounded-2xl p-5 space-y-3">
        <div class="flex items-center justify-between">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-teal-900">Hasil AI Data &amp; Analytics Assistant (Berbasis Data Aktual)</h3>
            <button type="button" @click="aiContent = ''" class="text-xs font-bold text-teal-700">Tutup</button>
        </div>
        <template x-if="aiWarning">
            <div class="p-2.5 rounded-lg bg-amber-50 border border-amber-200 text-[11px] text-amber-900" x-text="aiWarning"></div>
        </template>
        <textarea x-model="aiContent" rows="7" class="w-full rounded-xl border-teal-300 text-xs bg-white font-sans"></textarea>
        <div class="text-[11px] text-teal-800" x-show="aiSources.length > 0">
            <strong>Sumber Data:</strong> <span x-text="aiSources.join(' • ')"></span>
        </div>
    </div>

    <!-- 5 KPI Kualitas Data -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
            <div class="text-[10px] font-bold uppercase text-slate-400">Skor Kualitas Data</div>
            <div class="text-2xl font-extrabold mt-1 {{ $dataset->quality_score >= 85 ? 'text-emerald-700' : 'text-amber-600' }}">{{ $dataset->quality_score }}%</div>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
            <div class="text-[10px] font-bold uppercase text-slate-400">Kelengkapan</div>
            <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $qualityReport['completeness_percent'] ?? 0 }}%</div>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
            <div class="text-[10px] font-bold uppercase text-slate-400">Konsistensi Format</div>
            <div class="text-2xl font-extrabold text-teal-700 mt-1">{{ $qualityReport['consistency_percent'] ?? 0 }}%</div>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
            <div class="text-[10px] font-bold uppercase text-slate-400">Baris Duplikat</div>
            <div class="text-2xl font-extrabold {{ $dataset->duplicate_count > 0 ? 'text-red-600' : 'text-emerald-700' }} mt-1">{{ $dataset->duplicate_count }}</div>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
            <div class="text-[10px] font-bold uppercase text-slate-400">Missing Values</div>
            <div class="text-2xl font-extrabold {{ $dataset->missing_count > 0 ? 'text-amber-600' : 'text-emerald-700' }} mt-1">{{ $dataset->missing_count }}</div>
        </div>
    </div>

    <!-- Tabs Studio Data -->
    <div class="flex flex-wrap items-center gap-2 bg-white p-2 rounded-2xl border border-slate-200 shadow-sm">
        <button type="button" @click="tab = 'quality'" :class="tab === 'quality' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100'" class="px-4 py-2 rounded-xl text-xs font-bold">Validasi &amp; Data Cleaning</button>
        <button type="button" @click="tab = 'analytics'" :class="tab === 'analytics' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100'" class="px-4 py-2 rounded-xl text-xs font-bold">Data Analytics &amp; Statistik</button>
        <button type="button" @click="tab = 'dictionary'" :class="tab === 'dictionary' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100'" class="px-4 py-2 rounded-xl text-xs font-bold">Data Dictionary &amp; Versi ({{ $dataset->versions->count() }})</button>
        <button type="button" @click="tab = 'preview'" :class="tab === 'preview' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100'" class="px-4 py-2 rounded-xl text-xs font-bold">Tabel Data ({{ count($rows) }} Baris)</button>
    </div>

    <!-- TAB 1: QUALITY & DATA PROCESSING -->
    <div x-show="tab === 'quality'" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-slate-900">Proses Pembersihan &amp; Validasi Data</h3>
            <p class="text-xs text-slate-500">Setiap pemrosesan membuat <strong>versi baru</strong> sehingga riwayat dataset lama tetap aman (versioning).</p>

            <form method="POST" action="{{ route('renbang.datasets.process', $dataset) }}" class="space-y-3 text-xs">
                @csrf
                <label class="flex items-center gap-2.5 p-2.5 rounded-xl bg-slate-50 border border-slate-200">
                    <input type="checkbox" name="remove_duplicates" value="1" checked class="rounded text-teal-600">
                    <span><strong>Hapus Baris Duplikat</strong> — deteksi &amp; hapus baris identik</span>
                </label>
                <label class="flex items-center gap-2.5 p-2.5 rounded-xl bg-slate-50 border border-slate-200">
                    <input type="checkbox" name="trim_whitespace" value="1" checked class="rounded text-teal-600">
                    <span><strong>Trim &amp; Normalisasi Spasi</strong> — rapikan spasi berlebih pada teks</span>
                </label>
                <label class="flex items-center gap-2.5 p-2.5 rounded-xl bg-slate-50 border border-slate-200">
                    <input type="checkbox" name="standardize_numbers" value="1" checked class="rounded text-teal-600">
                    <span><strong>Standardisasi Angka &amp; Rupiah</strong> — ubah format `Rp 10.000` ke numerik baku</span>
                </label>
                <label class="flex items-center gap-2.5 p-2.5 rounded-xl bg-slate-50 border border-slate-200">
                    <input type="checkbox" name="drop_empty_rows" value="1" checked class="rounded text-teal-600">
                    <span><strong>Hapus Baris Kosong</strong></span>
                </label>
                <label class="flex items-center gap-2.5 p-2.5 rounded-xl bg-slate-50 border border-slate-200">
                    <input type="checkbox" name="fill_missing_numeric_zero" value="1" class="rounded text-teal-600">
                    <span><strong>Isi Missing Value Numerik dengan 0</strong> (opsional)</span>
                </label>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Status Validasi Setelah Proses</label>
                    <select name="mark_status" class="w-full rounded-xl border-slate-300 text-xs">
                        <option value="cleaned">Cleaned (Bersih &amp; Siap Analisis)</option>
                        <option value="validated">Validated (Tervalidasi)</option>
                        <option value="published">Published (Siap Laporan Resmi)</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Catatan Koreksi</label>
                    <input type="text" name="correction_notes" placeholder="Catatan perubahan versi ini..." class="w-full rounded-xl border-slate-300 text-xs">
                </div>

                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold transition">
                    Jalankan Data Processing &amp; Buat Versi v{{ $dataset->current_version + 1 }}
                </button>
            </form>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-slate-900">Temuan Asesmen Kualitas Data</h3>
            @if(!empty($qualityReport['issues']))
                <ul class="space-y-2 text-xs">
                    @foreach($qualityReport['issues'] as $issue)
                        <li class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900">{{ $issue }}</li>
                    @endforeach
                </ul>
            @else
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-semibold">
                    Tidak ditemukan masalah duplikasi atau nilai kosong pada versi dataset saat ini.
                </div>
            @endif

            @if($latestVersion && !empty($latestVersion->processing_log))
                <div class="pt-3 border-t border-slate-100">
                    <div class="text-xs font-bold text-slate-700 mb-2">Log Pemrosesan Versi v{{ $latestVersion->version_number }}</div>
                    <ul class="list-disc pl-4 space-y-1 text-xs text-slate-600">
                        @foreach($latestVersion->processing_log as $log)
                            <li>{{ $log }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>

    <!-- TAB 2: DATA ANALYTICS & STATISTIK -->
    <div x-show="tab === 'analytics'" style="display: none;" class="space-y-6">
        <!-- Automated Insights -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 mb-3">Ringkasan Insight Otomatis (Aktual dari Data)</h3>
            <ul class="space-y-2 text-xs text-slate-700">
                @foreach($analytics['insights'] as $ins)
                    <li class="flex items-start gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-teal-600 mt-1.5 shrink-0"></span>
                        <span>{{ $ins }}</span>
                    </li>
                @endforeach
            </ul>
            @if(!empty($analytics['limitations']))
                <div class="mt-3 p-3 rounded-xl bg-amber-50 border border-amber-200 text-[11px] text-amber-900">
                    <strong>Catatan Keterbatasan Data:</strong> {{ implode(' ', $analytics['limitations']) }}
                </div>
            @endif
        </div>

        <!-- Statistik Deskriptif -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-900">Statistik Deskriptif Variabel Numerik</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">Variabel</th>
                            <th class="py-3 px-4 text-right">Count</th>
                            <th class="py-3 px-4 text-right">Total (Sum)</th>
                            <th class="py-3 px-4 text-right">Mean</th>
                            <th class="py-3 px-4 text-right">Median</th>
                            <th class="py-3 px-4 text-right">Min / Max</th>
                            <th class="py-3 px-4 text-right">Std Dev</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($analytics['numeric_stats'] as $col => $st)
                            <tr>
                                <td class="py-3 px-4 font-bold text-slate-900">{{ $col }}</td>
                                <td class="py-3 px-4 text-right">{{ $st['count'] }}</td>
                                <td class="py-3 px-4 text-right font-bold text-teal-700">{{ number_format($st['sum'], 2, ',', '.') }}</td>
                                <td class="py-3 px-4 text-right">{{ number_format($st['mean'], 2, ',', '.') }}</td>
                                <td class="py-3 px-4 text-right">{{ number_format($st['median'], 2, ',', '.') }}</td>
                                <td class="py-3 px-4 text-right">{{ number_format($st['min'], 2, ',', '.') }} / {{ number_format($st['max'], 2, ',', '.') }}</td>
                                <td class="py-3 px-4 text-right">{{ number_format($st['std_dev'], 2, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-6 text-center text-slate-400">Tidak ada kolom numerik yang terdeteksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Trend, Korelasi, Geografis -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900 mb-3">Analisis Tren &amp; Proyeksi Linear</h3>
                <div class="space-y-3 text-xs">
                    @forelse($analytics['trends'] as $col => $tr)
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                            <div>
                                <div class="font-bold text-slate-900">{{ $col }}</div>
                                <div class="text-[11px] text-slate-500">Arah: <strong class="uppercase">{{ $tr['direction'] }}</strong> &bull; Slope: {{ $tr['slope'] }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[10px] text-slate-400 uppercase font-bold">Proyeksi Berikutnya</div>
                                <div class="font-extrabold text-teal-700">{{ number_format($tr['next_period_forecast'], 2, ',', '.') }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-slate-400">Minimal 3 titik numerik diperlukan untuk analisis tren.</div>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900 mb-3">Analisis Korelasi (Pearson r) &amp; Spasial</h3>
                <div class="space-y-2 text-xs">
                    @forelse($analytics['correlations'] as $corr)
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                            <span class="font-semibold text-slate-800">{{ $corr['var_a'] }} &harr; {{ $corr['var_b'] }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-900 text-white">r = {{ $corr['coefficient'] }} ({{ $corr['strength'] }} {{ $corr['direction'] }})</span>
                        </div>
                    @empty
                        <div class="text-slate-400">Korelasi membutuhkan minimal 2 variabel numerik.</div>
                    @endforelse

                    @if(!empty($analytics['geographic']['regions']))
                        <div class="pt-3 mt-3 border-t border-slate-100">
                            <div class="font-bold text-slate-900 mb-2">Sebaran Geografis ({{ $analytics['geographic']['column'] }})</div>
                            @foreach($analytics['geographic']['regions'] as $reg)
                                <div class="flex items-center justify-between py-1 border-b border-slate-100 text-[11px]">
                                    <span>{{ $reg['kabupaten'] }}</span>
                                    <span class="font-bold text-teal-700">{{ $reg['count'] }} entri</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 3: DATA DICTIONARY & VERSIONING -->
    <div x-show="tab === 'dictionary'" style="display: none;" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 mb-3">Data Dictionary &amp; Tipe Kolom</h3>
            <div class="divide-y divide-slate-100 text-xs">
                @foreach($qualityReport['data_dictionary'] ?? [] as $dict)
                    <div class="py-2.5 flex items-center justify-between gap-2">
                        <div>
                            <div class="font-bold text-slate-900">{{ $dict['column'] }}</div>
                            <div class="text-[11px] text-slate-500">Terisi: {{ $dict['filled_count'] }} &bull; Unik: {{ $dict['unique_count'] }} &bull; Kosong: {{ $dict['missing_count'] }}</div>
                        </div>
                        <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px] font-bold uppercase">{{ $dict['type'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 mb-3">Riwayat Versi Dataset</h3>
            <div class="space-y-3 text-xs">
                @foreach($dataset->versions as $ver)
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-slate-900">Versi v{{ $ver->version_number }}</span>
                            <span class="text-[11px] text-slate-400">{{ $ver->created_at->format('d M Y H:i') }}</span>
                        </div>
                        <div class="text-slate-600 mt-1">{{ $ver->change_notes }}</div>
                        <div class="text-[11px] text-teal-700 mt-1">Skor Kualitas: {{ $ver->quality_report['quality_score'] ?? 0 }}% &bull; Oleh: {{ $ver->creator?->name ?? 'Sistem' }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- TAB 4: PREVIEW TABEL DATA -->
    <div x-show="tab === 'preview'" style="display: none;" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-2.5 px-3">#</th>
                        @foreach($columns as $col)
                            <th class="py-2.5 px-3">{{ $col }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse(array_slice($rows, 0, 100) as $idx => $row)
                        <tr class="hover:bg-slate-50">
                            <td class="py-2 px-3 text-slate-400">{{ $idx + 1 }}</td>
                            @foreach($columns as $col)
                                <td class="py-2 px-3 text-slate-700">{{ $row[$col] ?? '—' }}</td>
                            @endforeach
                        </tr>
                    @empty
                        <tr><td colspan="{{ count($columns) + 1 }}" class="py-6 text-center text-slate-400">Belum ada baris data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
