@extends('layouts.renbang', ['title' => $report->title . ' — Report Layout Studio', 'breadcrumb' => 'Evaluasi & Laporan / Report Studio'])

@section('content')
@php
    $ps = $report->page_settings ?? [];
    $br = $report->branding ?? [];
@endphp
<div class="py-5 space-y-5" x-data="{
    sections: @js($report->sections ?? []),
    newSectionType: 'paragraph',
    aiLoading: false,
    aiWarning: '',
    aiDraft: '',
    aiTargetIndex: null,
    dragIndex: null,
    addSection() {
        const labels = {
            cover: 'Halaman Sampul',
            approval_page: 'Halaman Pengesahan',
            foreword: 'Kata Pengantar',
            toc: 'Daftar Isi',
            executive_summary: 'Executive Summary',
            heading: 'Subjudul Bagian Baru',
            paragraph: 'Narasi & Pembahasan',
            kpi_card: 'Ringkasan KPI Utama',
            table: 'Tabel Data Aktual',
            chart: 'Visualisasi Grafik',
            callout: 'Temuan Utama / Sorotan',
            page_break: 'Pemisah Halaman (Page Break)',
            signature_block: 'Blok Tanda Tangan Pengesahan'
        };
        this.sections.push({
            id: 'sec-' + Date.now(),
            type: this.newSectionType,
            title: labels[this.newSectionType] || 'Bagian Baru',
            content: this.newSectionType === 'page_break' ? '' : 'Tuliskan atau hasilkan konten dengan AI Assistant...'
        });
    },
    removeSection(idx) {
        this.sections.splice(idx, 1);
    },
    moveUp(idx) {
        if (idx <= 0) return;
        const item = this.sections.splice(idx, 1)[0];
        this.sections.splice(idx - 1, 0, item);
    },
    moveDown(idx) {
        if (idx >= this.sections.length - 1) return;
        const item = this.sections.splice(idx, 1)[0];
        this.sections.splice(idx + 1, 0, item);
    },
    onDrop(targetIdx) {
        if (this.dragIndex === null || this.dragIndex === targetIdx) return;
        const item = this.sections.splice(this.dragIndex, 1)[0];
        this.sections.splice(targetIdx, 0, item);
        this.dragIndex = null;
    },
    async runAi(feature, idx = null) {
        this.aiLoading = true;
        this.aiWarning = '';
        this.aiTargetIndex = idx;
        const originalText = idx !== null ? (this.sections[idx]?.content || '') : '';
        const instruction = feature === 'writing_assistant'
            ? 'Perbaiki bahasa dan struktur paragraf ini agar formal dan profesional tanpa mengubah angka atau fakta.'
            : 'Buat draft bagian laporan ' + (idx !== null ? this.sections[idx].title : '{{ addslashes($report->report_type) }}') + ' berdasarkan data aktual yang tersedia.';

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
                    report_id: {{ $report->id }},
                    dataset_id: {{ $report->dataset_id ? $report->dataset_id : 'null' }},
                    original_text: originalText,
                    instruction: instruction
                })
            });
            const data = await res.json();
            this.aiDraft = data.content || '';
            this.aiWarning = data.warning || '';
        } catch (e) {
            this.aiWarning = 'Gagal menghubungi AI Assistant.';
        } finally {
            this.aiLoading = false;
        }
    },
    applyAiDraft() {
        if (this.aiTargetIndex !== null && this.sections[this.aiTargetIndex]) {
            this.sections[this.aiTargetIndex].content = this.aiDraft;
        } else {
            this.sections.push({
                id: 'sec-ai-' + Date.now(),
                type: 'executive_summary',
                title: 'Draft Hasil AI Report Assistant',
                content: this.aiDraft
            });
        }
        document.getElementById('reportAiAssistedInput').value = '1';
        this.aiDraft = '';
    }
}">

    <!-- Top Studio Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-2 py-0.5 rounded bg-slate-900 text-white text-[10px] font-bold uppercase">Report Layout Studio</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $report->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $report->status }}</span>
                <span class="text-xs text-slate-500">{{ $report->report_type }}</span>
            </div>
            <h1 class="text-lg font-extrabold text-slate-900 mt-1">{{ $report->title }}</h1>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('renbang.reports.index') }}" class="px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700">&larr; Daftar Laporan</a>
            <button type="button" @click="runAi('report_assistant', null)" :disabled="aiLoading" class="px-3.5 py-2 rounded-xl bg-teal-50 border border-teal-200 hover:bg-teal-100 text-teal-800 text-xs font-bold">
                <span x-show="!aiLoading">AI Report Assistant</span>
                <span x-show="aiLoading" style="display:none;">Menyusun Draft...</span>
            </button>
            <a href="{{ route('renbang.reports.preview', $report) }}" target="_blank" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-800">Preview PDF</a>
            <a href="{{ route('renbang.reports.export-pdf', $report) }}" class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold">Download PDF</a>
            <a href="{{ route('renbang.reports.export-docx', $report) }}" class="px-3 py-2 rounded-xl bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold">DOCX</a>
            <a href="{{ route('renbang.reports.export-excel', $report) }}" class="px-3 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold">Excel</a>
            @if($report->status !== 'approved')
                <form method="POST" action="{{ route('renbang.reports.approve', $report) }}" onsubmit="return confirm('Sahkan laporan ini secara resmi?')">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">Setujui / Sahkan</button>
                </form>
            @endif
        </div>
    </div>

    <!-- AI Draft Review Panel (Mandatory User Check & Edit Before Apply) -->
    <div x-show="aiDraft !== ''" style="display:none;" class="bg-teal-50 border border-teal-200 rounded-2xl p-5 space-y-3">
        <div class="flex items-center justify-between">
            <h3 class="text-xs font-extrabold uppercase text-teal-900">Draft AI Assistant (Wajib Diperiksa &amp; Diedit Sebelum Diterapkan)</h3>
            <button type="button" @click="aiDraft = ''" class="text-xs font-bold text-teal-700">Tutup</button>
        </div>
        <template x-if="aiWarning">
            <div class="p-2.5 rounded-lg bg-amber-50 border border-amber-200 text-[11px] text-amber-900" x-text="aiWarning"></div>
        </template>
        <textarea x-model="aiDraft" rows="7" class="w-full rounded-xl border-teal-300 text-xs bg-white"></textarea>
        <div class="flex items-center gap-2">
            <button type="button" @click="applyAiDraft()" class="px-4 py-2 rounded-xl bg-teal-700 hover:bg-teal-800 text-white text-xs font-bold">
                Terapkan ke Struktur Laporan
            </button>
        </div>
    </div>

    <form method="POST" action="{{ route('renbang.reports.update', $report) }}" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf
        @method('PUT')
        <input type="hidden" name="sections_json" :value="JSON.stringify(sections)">
        <input type="hidden" id="reportAiAssistedInput" name="ai_assisted" value="{{ $report->ai_assisted ? '1' : '0' }}">

        <!-- KOLOM KIRI (2/3): DRAG & DROP SECTION EDITOR -->
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-3 border-b border-slate-100">
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900">Struktur &amp; Komponen Laporan (Drag &amp; Drop / Reorder)</h2>
                        <p class="text-[11px] text-slate-500">Seret kartu untuk mengubah urutan, edit teks, atau gunakan AI Assistant pada tiap bagian.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <select x-model="newSectionType" class="rounded-xl border-slate-300 text-xs">
                            <option value="cover">Cover</option>
                            <option value="approval_page">Halaman Pengesahan</option>
                            <option value="foreword">Kata Pengantar</option>
                            <option value="toc">Daftar Isi</option>
                            <option value="executive_summary">Executive Summary</option>
                            <option value="heading">Heading</option>
                            <option value="paragraph">Paragraph</option>
                            <option value="kpi_card">KPI Card (Otomatis)</option>
                            <option value="table">Table Data (Otomatis)</option>
                            <option value="chart">Chart / Visualisasi</option>
                            <option value="callout">Callout / Temuan</option>
                            <option value="page_break">Page Break</option>
                            <option value="signature_block">Signature Block</option>
                        </select>
                        <button type="button" @click="addSection()" class="px-3.5 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold shrink-0">
                            + Tambah Section
                        </button>
                    </div>
                </div>

                <!-- List Sections -->
                <div class="space-y-3">
                    <template x-for="(sec, idx) in sections" :key="sec.id">
                        <div draggable="true"
                             @dragstart="dragIndex = idx"
                             @dragover.prevent
                             @drop="onDrop(idx)"
                             class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 hover:border-teal-400 transition space-y-2.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="cursor-move text-slate-400 font-bold" title="Seret untuk mengurutkan">&#9776;</span>
                                    <span class="px-2 py-0.5 rounded bg-slate-900 text-white text-[10px] font-bold uppercase" x-text="sec.type"></span>
                                    <input type="text" x-model="sec.title" class="rounded-lg border-slate-300 text-xs font-bold text-slate-900 py-1 px-2.5 bg-white">
                                </div>
                                <div class="flex items-center gap-1.5 text-[11px]">
                                    <button type="button" @click="runAi('report_assistant', idx)" class="px-2 py-1 rounded bg-teal-50 text-teal-800 font-semibold hover:bg-teal-100">AI Isi</button>
                                    <button type="button" @click="runAi('writing_assistant', idx)" class="px-2 py-1 rounded bg-blue-50 text-blue-800 font-semibold hover:bg-blue-100">AI Bahasa</button>
                                    <button type="button" @click="moveUp(idx)" class="px-2 py-1 rounded border border-slate-300 bg-white hover:bg-slate-100">&uarr;</button>
                                    <button type="button" @click="moveDown(idx)" class="px-2 py-1 rounded border border-slate-300 bg-white hover:bg-slate-100">&darr;</button>
                                    <button type="button" @click="removeSection(idx)" class="px-2 py-1 rounded bg-red-50 text-red-700 font-bold hover:bg-red-100">&times;</button>
                                </div>
                            </div>
                            <template x-if="sec.type !== 'page_break'">
                                <textarea x-model="sec.content" rows="3" class="w-full rounded-xl border-slate-300 text-xs bg-white"></textarea>
                            </template>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN (1/3): PAGE SETTINGS, BRANDING & SAVE -->
        <div class="space-y-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-3 text-xs">
                <h3 class="text-sm font-extrabold text-slate-900">Identitas &amp; Page Settings</h3>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Judul Dokumen</label>
                    <input type="text" name="title" value="{{ $report->title }}" required class="w-full rounded-xl border-slate-300 text-xs">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Subjudul</label>
                    <input type="text" name="subtitle" value="{{ $report->subtitle }}" class="w-full rounded-xl border-slate-300 text-xs">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Status Workflow</label>
                    <select name="status" class="w-full rounded-xl border-slate-300 text-xs">
                        <option value="draft" {{ $report->status === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="review" {{ $report->status !== 'draft' ? 'selected' : '' }}>Siap Review / Pengesahan</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Orientasi</label>
                        <select name="orientation" class="w-full rounded-xl border-slate-300 text-xs">
                            <option value="portrait" {{ ($ps['orientation'] ?? 'portrait') === 'portrait' ? 'selected' : '' }}>A4 Portrait</option>
                            <option value="landscape" {{ ($ps['orientation'] ?? '') === 'landscape' ? 'selected' : '' }}>A4 Landscape</option>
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
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Margin (mm)</label>
                        <input type="number" name="margin_top" value="{{ $ps['margin_top'] ?? 15 }}" min="5" max="40" class="w-full rounded-xl border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Page Spacing</label>
                        <select name="spacing" class="w-full rounded-xl border-slate-300 text-xs">
                            <option value="compact" {{ ($ps['spacing'] ?? '') === 'compact' ? 'selected' : '' }}>Compact</option>
                            <option value="normal" {{ ($ps['spacing'] ?? 'normal') === 'normal' ? 'selected' : '' }}>Normal</option>
                            <option value="relaxed" {{ ($ps['spacing'] ?? '') === 'relaxed' ? 'selected' : '' }}>Relaxed</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Header Halaman</label>
                    <input type="text" name="header_text" value="{{ $ps['header_text'] ?? 'RENBANG Management Center — Kwarda Jabar' }}" class="w-full rounded-xl border-slate-300 text-xs">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Footer Halaman</label>
                    <input type="text" name="footer_text" value="{{ $ps['footer_text'] ?? 'Dokumen Resmi Perencanaan & Evaluasi' }}" class="w-full rounded-xl border-slate-300 text-xs">
                </div>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="show_page_numbers" value="1" {{ ($ps['show_page_numbers'] ?? true) ? 'checked' : '' }} class="rounded text-teal-600">
                    <span>Nomor Halaman Otomatis</span>
                </label>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-3 text-xs">
                <h3 class="text-sm font-extrabold text-slate-900">Branding &amp; Template</h3>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nama Lembaga</label>
                    <input type="text" name="organization_name" value="{{ $br['organization_name'] ?? 'Kwartir Daerah Gerakan Pramuka Jawa Barat' }}" class="w-full rounded-xl border-slate-300 text-xs">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Unit Pengelola</label>
                    <input type="text" name="unit_name" value="{{ $br['unit_name'] ?? 'Badan Perencanaan dan Pengembangan (RENBANG)' }}" class="w-full rounded-xl border-slate-300 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Warna Utama</label>
                        <input type="color" name="primary_color" value="{{ $br['primary_color'] ?? '#0F172A' }}" class="h-9 w-full rounded-lg border-slate-300">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Warna Sekunder</label>
                        <input type="color" name="secondary_color" value="{{ $br['secondary_color'] ?? '#0D9488' }}" class="h-9 w-full rounded-lg border-slate-300">
                    </div>
                </div>
                <div class="pt-2 border-t border-slate-100 space-y-2">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="save_as_template" value="1" class="rounded text-teal-600">
                        <span>Simpan sebagai Template baru</span>
                    </label>
                    <input type="text" name="template_name" placeholder="Nama template baru (opsional)..." class="w-full rounded-xl border-slate-300 text-xs">
                </div>
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold transition">
                    Simpan Layout &amp; Isi Laporan
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
