@extends('layouts.renbang', ['title' => 'Evaluasi & Laporan — RENBANG Management Center', 'breadcrumb' => 'Evaluasi & Laporan'])

@section('content')
<div class="py-5 space-y-6" x-data="{
    aiLoading: false,
    aiNote: '',
    aiWarning: '',
    async runAiEval() {
        this.aiLoading = true;
        this.aiWarning = '';
        try {
            const programId = document.getElementById('evalProgramId')?.value || null;
            const res = await fetch('{{ route('renbang.ai.assist') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    feature: 'evaluation_assistant',
                    program_id: programId ? parseInt(programId) : null,
                    instruction: 'Susun draft temuan evaluasi dan rekomendasi perbaikan berbasis data capaian program dan penyerapan anggaran aktual.'
                })
            });
            const data = await res.json();
            this.aiNote = data.content || '';
            this.aiWarning = data.warning || '';
        } catch (e) {
            this.aiWarning = 'Gagal memanggil AI Evaluation Assistant.';
        } finally {
            this.aiLoading = false;
        }
    }
}">

    <!-- Header -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Evaluasi, Analitik &amp; Studio Laporan</h1>
        <p class="text-xs text-slate-500 mt-0.5">
            Pusat integrasi tiga layanan utama RENBANG: Pengelolaan Data &amp; Analisis, Pengelolaan Data &amp; Dashboard, serta Layout &amp; Penyusunan Laporan Profesional.
        </p>
    </div>

    <!-- 3 PILAR LAYANAN UTAMA (TERPISAH JELAS PROSES & OUTPUTNYA) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <!-- Layanan 1: Pengelolaan Data & Analisis -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="px-2.5 py-1 rounded-lg bg-slate-900 text-white text-[10px] font-bold uppercase">Layanan 1</span>
                    <span class="text-xs font-extrabold text-teal-700">{{ $stats['datasets'] }} Dataset</span>
                </div>
                <h2 class="text-base font-extrabold text-slate-900">Pengelolaan Data &amp; Analisis</h2>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                    <strong>Output:</strong> Dataset bersih tervalidasi, versi data, statistik deskriptif, tren, korelasi, insight &amp; AI Data Assistant.
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-2">
                <a href="{{ route('renbang.datasets.index') }}" class="flex-1 text-center py-2 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                    Buka Studio Data &rarr;
                </a>
            </div>
        </div>

        <!-- Layanan 2: Pengelolaan Data & Dashboard -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="px-2.5 py-1 rounded-lg bg-teal-600 text-white text-[10px] font-bold uppercase">Layanan 2</span>
                    <span class="text-xs font-extrabold text-teal-700">{{ $stats['dashboards'] }} Dashboard</span>
                </div>
                <h2 class="text-base font-extrabold text-slate-900">Pengelolaan Data &amp; Dashboard</h2>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                    <strong>Output:</strong> Dashboard monitoring &amp; analitik interaktif dari dataset pilihan lengkap dengan KPI, grafik, tabel &amp; filter.
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-2">
                <a href="{{ route('renbang.dashboards.index') }}" class="flex-1 text-center py-2 px-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold transition">
                    Buka Dashboard Builder &rarr;
                </a>
            </div>
        </div>

        <!-- Layanan 3: Layout Laporan & Template Library -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="px-2.5 py-1 rounded-lg bg-blue-900 text-white text-[10px] font-bold uppercase">Layanan 3</span>
                    <span class="text-xs font-extrabold text-blue-900">{{ $stats['reports'] }} Laporan &bull; {{ $stats['templates'] }} Template</span>
                </div>
                <h2 class="text-base font-extrabold text-slate-900">Report Studio &amp; Template Library</h2>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                    <strong>Output:</strong> Dokumen PDF, DOCX, dan Excel profesional dengan kustomisasi cover, logo, header/footer, grafik, dan AI Report Assistant.
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-2">
                <a href="{{ route('renbang.reports.index') }}" class="flex-1 text-center py-2 px-3 rounded-xl bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold transition">
                    Buka Report Studio &rarr;
                </a>
                <a href="{{ route('renbang.reports.create') }}" class="py-2 px-3 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-800 text-xs font-bold">
                    + Buat
                </a>
            </div>
        </div>
    </div>

    <!-- ==================== EVALUATION MANAGEMENT ==================== -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Evaluasi Program / Kegiatan -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-1">
                <h3 class="text-sm font-bold text-slate-900">Formulir Evaluasi Program</h3>
                <button type="button" @click="runAiEval()" :disabled="aiLoading" class="px-2.5 py-1 rounded-lg bg-teal-50 border border-teal-200 text-teal-800 text-[11px] font-bold hover:bg-teal-100">
                    <span x-show="!aiLoading">AI Bantu Evaluasi</span>
                    <span x-show="aiLoading" style="display:none;">Memproses...</span>
                </button>
            </div>
            <p class="text-[11px] text-slate-500 mb-4">Evaluasi capaian indikator, efektivitas, efisiensi anggaran, kendala, dan rekomendasi perbaikan.</p>

            <div x-show="aiNote !== ''" style="display:none;" class="mb-4 p-3 rounded-xl bg-teal-50 border border-teal-200 space-y-2 text-xs">
                <template x-if="aiWarning">
                    <div class="text-[11px] text-amber-800 font-semibold" x-text="aiWarning"></div>
                </template>
                <textarea x-model="aiNote" rows="4" class="w-full rounded-lg border-teal-300 text-xs bg-white"></textarea>
                <button type="button"
                        @click="document.getElementById('evalTemuanInput').value = aiNote; document.getElementById('evalAiAssisted').value = '1';"
                        class="px-2.5 py-1 rounded bg-teal-700 text-white text-[11px] font-bold">
                    Salin ke Kolom Temuan &darr;
                </button>
            </div>

            <form method="POST" action="{{ route('renbang.evaluasi.store') }}" class="space-y-3 text-xs">
                @csrf
                <input type="hidden" id="evalAiAssisted" name="ai_assisted" value="0">

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Judul Evaluasi</label>
                    <input type="text" name="title" required placeholder="Contoh: Evaluasi Pelaksanaan Program Binamuda Semester I" class="w-full rounded-xl border-slate-300 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Periode</label>
                        <select name="planning_period_id" class="w-full rounded-xl border-slate-300 text-xs">
                            @foreach($periods as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kesesuaian Pelaksanaan</label>
                        <select name="kesesuaian_pelaksanaan" class="w-full rounded-xl border-slate-300 text-xs">
                            <option value="sangat_sesuai">Sangat Sesuai</option>
                            <option value="sesuai" selected>Sesuai</option>
                            <option value="cukup_sesuai">Cukup Sesuai</option>
                            <option value="tidak_sesuai">Tidak Sesuai</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Program Terkait (Opsional)</label>
                    <select id="evalProgramId" name="program_id" class="w-full rounded-xl border-slate-300 text-xs">
                        <option value="">-- Lintas Program --</option>
                        @foreach($programs as $pr)
                            <option value="{{ $pr->id }}">{{ $pr->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Target Capaian (%)</label>
                        <input type="number" step="0.1" name="target_capaian" value="100" required class="w-full rounded-xl border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Realisasi Capaian (%)</label>
                        <input type="number" step="0.1" name="realisasi_capaian" value="85" required class="w-full rounded-xl border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Skor Efektivitas (0–100)</label>
                        <input type="number" step="0.1" name="efektivitas_score" value="85" required class="w-full rounded-xl border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Skor Efisiensi Anggaran</label>
                        <input type="number" step="0.1" name="efisiensi_anggaran_score" value="90" required class="w-full rounded-xl border-slate-300 text-xs">
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Kendala &amp; Faktor Pendukung</label>
                    <textarea name="kendala" rows="2" placeholder="Kendala utama di lapangan..." class="w-full rounded-xl border-slate-300 text-xs mb-2"></textarea>
                    <textarea name="faktor_pendukung" rows="2" placeholder="Faktor pendukung keberhasilan..." class="w-full rounded-xl border-slate-300 text-xs"></textarea>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Temuan Evaluasi</label>
                    <textarea id="evalTemuanInput" name="temuan" rows="3" placeholder="Temuan kunci berdasarkan data monitoring & realisasi..." class="w-full rounded-xl border-slate-300 text-xs"></textarea>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Rekomendasi Perbaikan</label>
                    <textarea name="rekomendasi" rows="2" placeholder="Rekomendasi terukur untuk siklus berikutnya..." class="w-full rounded-xl border-slate-300 text-xs"></textarea>
                </div>
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold transition">
                    Simpan Dokumen Evaluasi
                </button>
            </form>
        </div>

        <!-- Daftar Evaluasi + Akses Cepat Laporan -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Daftar Evaluasi Program &amp; Kegiatan ({{ $evaluations->count() }})</h3>
                        <p class="text-xs text-slate-500">Hasil evaluasi terhubung ke data perencanaan &amp; monitoring, dapat dijadikan bahan laporan resmi.</p>
                    </div>
                    <a href="{{ route('renbang.reports.create', ['type' => 'Program Evaluation Report']) }}" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold">
                        Buat Laporan Evaluasi PDF
                    </a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($evaluations as $ev)
                        <div class="p-4 space-y-2 text-xs hover:bg-slate-50">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-slate-900 text-sm">{{ $ev->title }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $ev->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $ev->status }}</span>
                                    </div>
                                    <div class="text-[11px] text-slate-500">{{ $ev->program?->name ?? 'Lintas Program' }} &bull; {{ $ev->planningPeriod?->name ?? '-' }}</div>
                                </div>
                                <div class="flex items-center gap-2">
                                    @if($ev->status !== 'approved')
                                        <form method="POST" action="{{ route('renbang.evaluasi.approve', $ev) }}">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold">Setujui</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('renbang.evaluasi.destroy', $ev) }}" onsubmit="return confirm('Hapus evaluasi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 font-semibold hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-2 pt-1">
                                <div class="p-2 rounded-lg bg-slate-50 border border-slate-200">Capaian: <strong>{{ $ev->realisasi_capaian }}% / {{ $ev->target_capaian }}%</strong></div>
                                <div class="p-2 rounded-lg bg-slate-50 border border-slate-200">Efektivitas: <strong class="text-teal-700">{{ $ev->efektivitas_score }}</strong></div>
                                <div class="p-2 rounded-lg bg-slate-50 border border-slate-200">Efisiensi: <strong class="text-blue-900">{{ $ev->efisiensi_anggaran_score }}</strong></div>
                            </div>
                            @if($ev->temuan)
                                <p class="text-slate-700"><strong>Temuan:</strong> {{ $ev->temuan }}</p>
                            @endif
                            @if($ev->rekomendasi)
                                <p class="text-teal-800"><strong>Rekomendasi:</strong> {{ $ev->rekomendasi }}</p>
                            @endif
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs text-slate-400">Belum ada dokumen evaluasi. Isi formulir di sebelah kiri untuk menambahkan evaluasi pertama.</div>
                    @endforelse
                </div>
            </div>

            <!-- Laporan Terbaru -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900">Laporan Terbaru di Report Studio</h3>
                    <a href="{{ route('renbang.reports.index') }}" class="text-xs font-semibold text-teal-700 hover:underline">Lihat Semua &amp; Template Library &rarr;</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($recentReports as $rep)
                        <div class="px-5 py-3 flex items-center justify-between text-xs">
                            <div>
                                <div class="font-bold text-slate-900">{{ $rep->title }}</div>
                                <div class="text-[11px] text-slate-500">{{ $rep->report_type }} &bull; {{ strtoupper($rep->status) }}</div>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('renbang.reports.edit', $rep) }}" class="px-2.5 py-1 rounded-lg bg-slate-900 text-white font-semibold">Studio</a>
                                <a href="{{ route('renbang.reports.export-pdf', $rep) }}" class="px-2.5 py-1 rounded-lg bg-teal-600 text-white font-semibold">PDF</a>
                            </div>
                        </div>
                    @empty
                        <div class="px-5 py-6 text-center text-xs text-slate-400">Belum ada laporan. Klik "Buka Report Studio" untuk mulai menyusun laporan.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
