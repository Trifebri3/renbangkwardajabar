@extends('layouts.renbang', ['title' => $roadmap->title . ' — Roadmap Studio', 'breadcrumb' => 'Perencanaan / Roadmap Studio'])

@section('content')
<div class="py-5 space-y-6" x-data="{
    viewMode: '{{ $viewMode }}',
    aiLoading: false,
    aiResult: '',
    aiWarning: '',
    async runAiRoadmap() {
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
                    feature: 'roadmap_assistant',
                    roadmap_id: {{ $roadmap->id }},
                    instruction: 'Susun draft Executive Summary dan rekomendasi penguatan milestone untuk roadmap ini berdasarkan item dan program aktual.'
                })
            });
            const data = await res.json();
            this.aiResult = data.content || '';
            this.aiWarning = data.warning || '';
        } catch (e) {
            this.aiWarning = 'Gagal menghubungi AI Assistant.';
        } finally {
            this.aiLoading = false;
        }
    }
}">

    <!-- Header Studio -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-900 text-white">{{ $roadmap->template_type }}</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $roadmap->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    {{ $roadmap->status }}
                </span>
                <span class="text-xs text-slate-500">{{ $roadmap->start_year }} – {{ $roadmap->end_year }}</span>
            </div>
            <h1 class="text-xl font-extrabold text-slate-900 mt-1">{{ $roadmap->title }}</h1>
            <p class="text-xs text-slate-500">{{ $roadmap->subtitle }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('renbang.perencanaan.index', ['section' => 'roadmap']) }}" class="px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                &larr; Daftar Roadmap
            </a>
            <button type="button" @click="runAiRoadmap()" :disabled="aiLoading" class="px-3.5 py-2 rounded-xl bg-teal-50 border border-teal-200 hover:bg-teal-100 text-teal-800 text-xs font-bold transition">
                <span x-show="!aiLoading">AI Roadmap Assistant</span>
                <span x-show="aiLoading" style="display:none;">Menyusun Draft...</span>
            </button>
            <a href="{{ route('renbang.roadmaps.preview', $roadmap) }}" target="_blank" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-semibold">
                Preview Dokumen
            </a>
            <a href="{{ route('renbang.roadmaps.export-docx', $roadmap) }}" class="px-3.5 py-2 rounded-xl bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">
                DOCX
            </a>
            <a href="{{ route('renbang.roadmaps.export-pdf', $roadmap) }}" class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">
                Download PDF
            </a>
            @if($roadmap->status !== 'approved')
                <form method="POST" action="{{ route('renbang.roadmaps.approve', $roadmap) }}" onsubmit="return confirm('Setujui dan sahkan roadmap ini?')">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">
                        Sahkan
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Panel Hasil AI Roadmap Assistant (Dapat Diedit User) -->
    <div x-show="aiResult !== ''" style="display: none;" class="bg-teal-50 border border-teal-200 rounded-2xl p-5 space-y-3">
        <div class="flex items-center justify-between">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-teal-900">Draft AI Roadmap Assistant (Periksa &amp; Edit Sebelum Simpan)</h3>
            <button type="button" @click="aiResult = ''" class="text-xs text-teal-700 font-bold">Tutup</button>
        </div>
        <template x-if="aiWarning">
            <div class="p-2.5 rounded-lg bg-amber-50 border border-amber-200 text-[11px] text-amber-900" x-text="aiWarning"></div>
        </template>
        <textarea x-model="aiResult" rows="6" class="w-full rounded-xl border-teal-300 text-xs bg-white"></textarea>
        <div class="flex items-center gap-2">
            <button type="button"
                    @click="document.getElementById('roadmapExecSummaryInput').value = aiResult; viewMode = 'layout';"
                    class="px-3 py-1.5 rounded-lg bg-teal-700 text-white text-xs font-bold">
                Terapkan ke Executive Summary di Layout Editor &rarr;
            </button>
        </div>
    </div>

    <!-- Mode Switcher (5 Tampilan + Layout Editor) -->
    <div class="flex flex-wrap items-center gap-2 bg-white p-2 rounded-2xl border border-slate-200 shadow-sm">
        @php
            $modes = [
                'timeline' => 'Tampilan Timeline',
                'table' => 'Tampilan Tabel',
                'visual' => 'Visual Roadmap (Fase)',
                'by_year' => 'Per Tahun',
                'by_program' => 'Per Program',
                'layout' => 'Roadmap Layout Editor',
            ];
        @endphp
        @foreach($modes as $key => $label)
            <button type="button"
                    @click="viewMode = '{{ $key }}'"
                    :class="viewMode === '{{ $key }}' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'"
                    class="px-3.5 py-2 rounded-xl text-xs font-bold transition">
                {{ $label }}
            </button>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Area Konten Utama (3/4) -->
        <div class="lg:col-span-3 space-y-6">

            <!-- 1. TAMPILAN TIMELINE -->
            <div x-show="viewMode === 'timeline'" @if($viewMode !== 'timeline') style="display: none;" @endif class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900 mb-4">Timeline Strategis ({{ $roadmap->start_year }} – {{ $roadmap->end_year }})</h3>
                <div class="relative border-l-2 border-slate-200 ml-3 space-y-5 pl-6">
                    @forelse($roadmap->items as $item)
                        <div class="relative">
                            <span class="absolute -left-[31px] top-1 w-3.5 h-3.5 rounded-full border-2 border-white {{ $item->status === 'selesai' ? 'bg-emerald-500' : ($item->status === 'berjalan' ? 'bg-teal-600' : ($item->status === 'tertunda' ? 'bg-red-500' : 'bg-slate-400')) }}"></span>
                            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 rounded bg-slate-900 text-white text-[10px] font-bold">{{ $item->year }} {{ $item->quarter }}</span>
                                        <span class="px-2 py-0.5 rounded bg-teal-100 text-teal-800 text-[10px] font-bold">{{ $item->phase }}</span>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $item->priority === 'tinggi' ? 'bg-red-100 text-red-700' : 'bg-slate-200 text-slate-700' }}">Prioritas {{ $item->priority }}</span>
                                    </div>
                                    <span class="text-xs font-bold text-slate-700">{{ $item->progress_percent }}%</span>
                                </div>
                                <h4 class="text-sm font-bold text-slate-900 mt-2">{{ $item->milestone }}</h4>
                                <p class="text-xs text-slate-600 mt-0.5">Program: <strong>{{ $item->strategic_program }}</strong></p>
                                <div class="mt-2 flex flex-wrap gap-4 text-[11px] text-slate-500">
                                    <span>Indikator: {{ $item->indicator ?: '-' }}</span>
                                    <span>Target: {{ $item->target_value ?: '-' }}</span>
                                    <span>PIC: {{ $item->pic ?: '-' }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-xs text-slate-400 py-6">Belum ada milestone pada roadmap ini. Tambahkan melalui formulir di sebelah kanan.</div>
                    @endforelse
                </div>
            </div>

            <!-- 2. TAMPILAN TABEL -->
            <div x-show="viewMode === 'table'" @if($viewMode !== 'table') style="display: none;" @endif class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4">Tahun / Fase</th>
                                <th class="py-3 px-4">Program &amp; Milestone</th>
                                <th class="py-3 px-4">Indikator &amp; Target</th>
                                <th class="py-3 px-4">PIC</th>
                                <th class="py-3 px-4 text-center">Progres &amp; Status</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($roadmap->items as $item)
                                <tr>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        <div class="font-bold text-slate-900">{{ $item->year }} {{ $item->quarter }}</div>
                                        <div class="text-[11px] text-teal-700 font-semibold">{{ $item->phase }}</div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="font-bold text-slate-900">{{ $item->milestone }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $item->strategic_program }}</div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div>{{ $item->indicator ?: '-' }}</div>
                                        <div class="text-[11px] text-slate-500">Target: {{ $item->target_value ?: '-' }}</div>
                                    </td>
                                    <td class="py-3 px-4">{{ $item->pic ?: '-' }}</td>
                                    <td class="py-3 px-4">
                                        <form method="POST" action="{{ route('renbang.roadmaps.items.update', [$roadmap, $item]) }}" class="flex items-center gap-1.5">
                                            @csrf
                                            @method('PUT')
                                            <select name="status" class="rounded-lg border-slate-300 text-[11px] py-1">
                                                @foreach(['rencana', 'berjalan', 'selesai', 'tertunda'] as $st)
                                                    <option value="{{ $st }}" {{ $item->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                                @endforeach
                                            </select>
                                            <input type="number" name="progress_percent" value="{{ $item->progress_percent }}" min="0" max="100" class="w-14 rounded-lg border-slate-300 text-[11px] py-1">
                                            <button type="submit" class="px-2 py-1 rounded bg-slate-900 text-white text-[10px] font-bold">OK</button>
                                        </form>
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <form method="POST" action="{{ route('renbang.roadmaps.items.destroy', [$roadmap, $item]) }}" onsubmit="return confirm('Hapus milestone?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline font-semibold">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="py-8 text-center text-slate-400">Belum ada data milestone.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 3. TAMPILAN VISUAL ROADMAP (BOARD PER FASE) -->
            <div x-show="viewMode === 'visual'" @if($viewMode !== 'visual') style="display: none;" @endif class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($itemsByPhase as $phaseName => $phaseItems)
                    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm space-y-3">
                        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                            <h4 class="text-sm font-extrabold text-slate-900">{{ $phaseName }}</h4>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-teal-50 text-teal-800">{{ $phaseItems->count() }} Milestone</span>
                        </div>
                        @foreach($phaseItems as $pi)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-slate-900">{{ $pi->milestone }}</span>
                                    <span class="text-[10px] font-bold text-slate-500">{{ $pi->year }} {{ $pi->quarter }}</span>
                                </div>
                                <div class="text-[11px] text-slate-500 mt-0.5">{{ $pi->strategic_program }}</div>
                                <div class="w-full bg-slate-200 h-1.5 rounded-full mt-2 overflow-hidden">
                                    <div class="bg-teal-600 h-1.5 rounded-full" style="width: {{ $pi->progress_percent }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @empty
                    <div class="col-span-2 bg-white rounded-2xl border border-slate-200 p-8 text-center text-xs text-slate-400">Belum ada fase roadmap.</div>
                @endforelse
            </div>

            <!-- 4. TAMPILAN PER TAHUN -->
            <div x-show="viewMode === 'by_year'" @if($viewMode !== 'by_year') style="display: none;" @endif class="space-y-4">
                @forelse($itemsByYear as $year => $yearItems)
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                        <h4 class="text-base font-extrabold text-slate-900 mb-3">Tahun {{ $year }} ({{ $yearItems->count() }} Milestone)</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach($yearItems as $yi)
                                <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50 text-xs">
                                    <div class="font-bold text-slate-900">{{ $yi->milestone }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $yi->phase }} &bull; {{ $yi->strategic_program }}</div>
                                    <div class="mt-2 flex items-center justify-between text-[11px]">
                                        <span class="text-teal-700 font-semibold">Target: {{ $yi->target_value ?: '-' }}</span>
                                        <span class="font-bold">{{ $yi->progress_percent }}%</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-xs text-slate-400">Belum ada target tahunan.</div>
                @endforelse
            </div>

            <!-- 5. TAMPILAN PER PROGRAM -->
            <div x-show="viewMode === 'by_program'" @if($viewMode !== 'by_program') style="display: none;" @endif class="space-y-4">
                @forelse($itemsByProgram as $progName => $progItems)
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                        <h4 class="text-sm font-extrabold text-slate-900 mb-3">{{ $progName }}</h4>
                        <div class="space-y-2">
                            @foreach($progItems as $pi)
                                <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                                    <div>
                                        <span class="font-bold text-slate-900">{{ $pi->milestone }}</span>
                                        <span class="text-slate-500 ml-2">({{ $pi->phase }} — {{ $pi->year }})</span>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-200 text-slate-800">{{ $pi->progress_percent }}%</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-xs text-slate-400">Belum ada milestone program.</div>
                @endforelse
            </div>

            <!-- 6. ROADMAP LAYOUT EDITOR -->
            <div x-show="viewMode === 'layout'" @if($viewMode !== 'layout') style="display: none;" @endif class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h3 class="text-base font-extrabold text-slate-900 mb-1">Roadmap Layout Editor</h3>
                <p class="text-xs text-slate-500 mb-5">Atur branding, warna tema, orientasi kertas, header/footer, dan struktur komponen dokumen PDF tanpa mengubah kode.</p>

                @php
                    $ps = $roadmap->page_settings ?? [];
                    $br = $roadmap->branding ?? [];
                    $enabledTypes = collect($roadmap->sections ?? [])->where('enabled', true)->pluck('type')->all();
                    if (empty($enabledTypes)) {
                        $enabledTypes = ['cover', 'executive_summary', 'timeline_visual', 'milestone_table', 'indicators', 'closing'];
                    }
                @endphp

                <form method="POST" action="{{ route('renbang.roadmaps.layout.update', $roadmap) }}" class="space-y-4 text-xs">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Judul Dokumen</label>
                            <input type="text" name="title" value="{{ $roadmap->title }}" required class="w-full rounded-xl border-slate-300 text-xs">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Subjudul</label>
                            <input type="text" name="subtitle" value="{{ $roadmap->subtitle }}" class="w-full rounded-xl border-slate-300 text-xs">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Nama Lembaga (Branding)</label>
                            <input type="text" name="organization_name" value="{{ $br['organization_name'] ?? 'Kwartir Daerah Gerakan Pramuka Jawa Barat' }}" class="w-full rounded-xl border-slate-300 text-xs">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Unit Pelaksana</label>
                            <input type="text" name="unit_name" value="{{ $br['unit_name'] ?? 'Badan Perencanaan dan Pengembangan (RENBANG)' }}" class="w-full rounded-xl border-slate-300 text-xs">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Orientasi Halaman</label>
                            <select name="orientation" class="w-full rounded-xl border-slate-300 text-xs">
                                <option value="landscape" {{ ($ps['orientation'] ?? 'landscape') === 'landscape' ? 'selected' : '' }}>Landscape (Mendatar)</option>
                                <option value="portrait" {{ ($ps['orientation'] ?? '') === 'portrait' ? 'selected' : '' }}>Portrait (Tegak)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Ukuran Kertas</label>
                            <select name="paper_size" class="w-full rounded-xl border-slate-300 text-xs">
                                <option value="a4" {{ ($ps['paper_size'] ?? 'a4') === 'a4' ? 'selected' : '' }}>A4</option>
                                <option value="letter" {{ ($ps['paper_size'] ?? '') === 'letter' ? 'selected' : '' }}>Letter</option>
                                <option value="legal" {{ ($ps['paper_size'] ?? '') === 'legal' ? 'selected' : '' }}>Legal</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Warna Utama (Navy/Primary)</label>
                            <input type="color" name="primary_color" value="{{ $br['primary_color'] ?? '#0F172A' }}" class="h-9 w-24 rounded-lg border-slate-300">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Warna Aksen (Teal/Secondary)</label>
                            <input type="color" name="secondary_color" value="{{ $br['secondary_color'] ?? '#0D9488' }}" class="h-9 w-24 rounded-lg border-slate-300">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Header Dokumen</label>
                            <input type="text" name="header_text" value="{{ $ps['header_text'] ?? 'RENBANG Management Center' }}" class="w-full rounded-xl border-slate-300 text-xs">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Footer Dokumen</label>
                            <input type="text" name="footer_text" value="{{ $ps['footer_text'] ?? 'Dokumen Roadmap Resmi Kwarda Jabar' }}" class="w-full rounded-xl border-slate-300 text-xs">
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Executive Summary</label>
                        <textarea id="roadmapExecSummaryInput" name="executive_summary" rows="4" class="w-full rounded-xl border-slate-300 text-xs">{{ $roadmap->executive_summary }}</textarea>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Catatan Penutup</label>
                        <textarea name="closing_notes" rows="2" class="w-full rounded-xl border-slate-300 text-xs">{{ $roadmap->closing_notes }}</textarea>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-2">Komponen Dokumen yang Ditampilkan di PDF</label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                            @foreach(['cover' => 'Cover', 'executive_summary' => 'Executive Summary', 'timeline_visual' => 'Timeline Visual', 'milestone_table' => 'Tabel Milestone', 'indicators' => 'Indikator Keberhasilan', 'closing' => 'Penutup & Pengesahan'] as $secKey => $secLabel)
                                <label class="flex items-center gap-2 p-2 rounded-lg border border-slate-200 bg-slate-50">
                                    <input type="checkbox" name="enabled_sections[]" value="{{ $secKey }}" {{ in_array($secKey, $enabledTypes, true) ? 'checked' : '' }} class="rounded text-teal-600">
                                    <span>{{ $secLabel }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-4 pt-2 border-t border-slate-100">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="show_page_numbers" value="1" {{ ($ps['show_page_numbers'] ?? true) ? 'checked' : '' }} class="rounded text-teal-600">
                            <span>Tampilkan Nomor Halaman Otomatis</span>
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="save_as_template" value="1" class="rounded text-teal-600">
                            <span>Simpan juga sebagai Template Library:</span>
                            <input type="text" name="template_name" placeholder="Nama template baru..." class="rounded-lg border-slate-300 text-xs py-1">
                        </label>
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold transition">
                            Simpan Layout Roadmap
                        </button>
                        <a href="{{ route('renbang.roadmaps.preview', $roadmap) }}" target="_blank" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50">
                            Lihat Preview PDF
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Kolom Kanan (1/4): Tambah Milestone Baru -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm h-fit">
            <h3 class="text-sm font-bold text-slate-900 mb-1">Tambah Milestone Roadmap</h3>
            <p class="text-[11px] text-slate-500 mb-4">Tambahkan fase, target tahunan, indikator, dan PIC.</p>

            <form method="POST" action="{{ route('renbang.roadmaps.items.store', $roadmap) }}" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Fase / Tahapan</label>
                    <input type="text" name="phase" required placeholder="Contoh: Fase 1 — Penguatan Fondasi" class="w-full rounded-xl border-slate-300 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Tahun</label>
                        <input type="number" name="year" value="{{ $roadmap->start_year }}" required class="w-full rounded-xl border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Triwulan</label>
                        <select name="quarter" class="w-full rounded-xl border-slate-300 text-xs">
                            <option value="Q1">Q1</option>
                            <option value="Q2">Q2</option>
                            <option value="Q3">Q3</option>
                            <option value="Q4">Q4</option>
                            <option value="Tahunan">Tahunan</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Program Strategis</label>
                    <input type="text" name="strategic_program" required placeholder="Nama program strategis" class="w-full rounded-xl border-slate-300 text-xs">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Milestone</label>
                    <input type="text" name="milestone" required placeholder="Capaian kunci yang ditargetkan" class="w-full rounded-xl border-slate-300 text-xs">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Indikator Keberhasilan</label>
                    <input type="text" name="indicator" placeholder="Ukuran keberhasilan" class="w-full rounded-xl border-slate-300 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Target</label>
                        <input type="text" name="target_value" placeholder="100% / 27 Kwarcab" class="w-full rounded-xl border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">PIC</label>
                        <input type="text" name="pic" placeholder="Bidang / Unit" class="w-full rounded-xl border-slate-300 text-xs">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Prioritas</label>
                        <select name="priority" class="w-full rounded-xl border-slate-300 text-xs">
                            <option value="tinggi">Tinggi</option>
                            <option value="sedang" selected>Sedang</option>
                            <option value="rendah">Rendah</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Status</label>
                        <select name="status" class="w-full rounded-xl border-slate-300 text-xs">
                            <option value="rencana">Rencana</option>
                            <option value="berjalan">Berjalan</option>
                            <option value="selesai">Selesai</option>
                            <option value="tertunda">Tertunda</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Progres Awal (%)</label>
                    <input type="number" name="progress_percent" value="0" min="0" max="100" required class="w-full rounded-xl border-slate-300 text-xs">
                </div>
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold transition">
                    + Tambah Milestone
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
