@extends('layouts.renbang', ['title' => 'Perencanaan — RENBANG Management Center', 'breadcrumb' => 'Perencanaan'])

@section('content')
<div class="py-5 space-y-6" x-data="{ section: '{{ $subTab }}' }">

    <!-- Header -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Perencanaan &amp; Roadmap Strategis</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Kelola dokumen perencanaan program, kegiatan, rincian komponen anggaran, dan Roadmap Studio terintegrasi.
            </p>
        </div>

        <form method="GET" action="{{ route('renbang.perencanaan.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="hidden" name="section" :value="section">
            <select name="period_id" onchange="this.form.submit()" class="rounded-xl border-slate-300 text-xs font-semibold text-slate-700 bg-slate-50">
                @foreach($periods as $p)
                    <option value="{{ $p->id }}" {{ $activePeriod && $activePeriod->id === $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                @endforeach
            </select>
            @if(auth()->user()->canAccessAllBidangs())
                <select name="bidang_id" onchange="this.form.submit()" class="rounded-xl border-slate-300 text-xs font-semibold text-slate-700 bg-slate-50">
                    <option value="">Semua Bidang</option>
                    @foreach($accessibleBidangs as $b)
                        <option value="{{ $b->id }}" {{ $selectedBidangId === $b->id ? 'selected' : '' }}>{{ $b->code }} — {{ $b->name }}</option>
                    @endforeach
                </select>
            @endif
        </form>
    </div>

    <!-- 4 KPI Ringkasan Perencanaan -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
            <div class="text-[10px] font-bold uppercase text-slate-400">Program &amp; Kegiatan</div>
            <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $summary['total_program'] }} <span class="text-xs font-medium text-slate-400">Prog</span></div>
            <div class="text-[11px] text-slate-500 mt-0.5">{{ $summary['total_kegiatan'] }} Kegiatan terencana</div>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
            <div class="text-[10px] font-bold uppercase text-slate-400">Total Usulan Anggaran</div>
            <div class="text-lg font-extrabold text-slate-900 mt-1">Rp {{ number_format($summary['total_usulan'], 0, ',', '.') }}</div>
            <div class="text-[11px] text-slate-500 mt-0.5">Alokasi NPHD: Rp {{ number_format($summary['total_nphd'], 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
            <div class="text-[10px] font-bold uppercase text-slate-400">Rincian Komponen RAB</div>
            <div class="text-lg font-extrabold text-teal-700 mt-1">Rp {{ number_format($summary['total_budget_items'], 0, ',', '.') }}</div>
            <div class="text-[11px] text-slate-500 mt-0.5">{{ $budgetItems->count() }} komponen belanja</div>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
            <div class="text-[10px] font-bold uppercase text-slate-400">Roadmap Aktif</div>
            <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $summary['total_roadmaps'] }}</div>
            <div class="text-[11px] text-slate-500 mt-0.5">Siap cetak PDF &amp; DOCX</div>
        </div>
    </div>

    <!-- Sub-Navigation Tabs -->
    <div class="flex flex-wrap items-center gap-2 bg-white p-2 rounded-2xl border border-slate-200 shadow-sm">
        @php
            $tabs = [
                'program' => 'Perencanaan Program',
                'kegiatan' => 'Perencanaan Kegiatan',
                'anggaran' => 'Perencanaan Anggaran (RAB)',
                'roadmap' => 'Roadmap Management & Studio',
            ];
        @endphp
        @foreach($tabs as $key => $label)
            <button type="button"
                    @click="section = '{{ $key }}'"
                    :class="section === '{{ $key }}' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition">
                {{ $label }}
            </button>
        @endforeach
    </div>

    <!-- ==================== A. PERENCANAAN PROGRAM ==================== -->
    <div x-show="section === 'program'" @if($subTab !== 'program') style="display: none;" @endif class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Perencanaan Program Kerja</h3>
                <p class="text-xs text-slate-500">Daftar program strategis, deskripsi, periode, PIC, dan jumlah kegiatan.</p>
            </div>
            @can('perencanaan.program.create')
                <a href="{{ route('perencanaan.program.create') }}" class="inline-flex items-center px-3.5 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold">
                    + Tambah Program Baru
                </a>
            @endcan
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">Program &amp; Latar Belakang</th>
                        <th class="py-3 px-4">Bidang / Periode</th>
                        <th class="py-3 px-4">Penanggung Jawab</th>
                        <th class="py-3 px-4 text-center">Kegiatan</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($programs as $prog)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-4 max-w-md">
                                <div class="font-bold text-slate-900">{{ $prog->name }}</div>
                                <div class="text-[11px] text-slate-500 line-clamp-2">{{ $prog->description ?: 'Belum ada deskripsi latar belakang/tujuan.' }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-slate-800">{{ $prog->bidang?->name ?? '-' }}</div>
                                <div class="text-[11px] text-slate-400">{{ $prog->planningPeriod?->name ?? '-' }}</div>
                            </td>
                            <td class="py-3 px-4 text-slate-700">{{ $prog->person_in_charge ?: '-' }}</td>
                            <td class="py-3 px-4 text-center font-bold">{{ $prog->kegiatans->count() }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-slate-100 text-slate-700">{{ $prog->status ?: 'draft' }}</span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <a href="{{ route('perencanaan.program.show', $prog) }}" class="text-teal-700 hover:underline font-semibold">Kelola</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-slate-400">Belum ada program kerja pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ==================== B. PERENCANAAN KEGIATAN ==================== -->
    <div x-show="section === 'kegiatan'" @if($subTab !== 'kegiatan') style="display: none;" @endif class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
            <h3 class="text-sm font-bold text-slate-900">Perencanaan Kegiatan, Output &amp; Outcome</h3>
            <p class="text-xs text-slate-500">Jadwal, lokasi, target peserta, indikator output, dan outcome yang diharapkan.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">Kegiatan &amp; Program</th>
                        <th class="py-3 px-4">Jadwal &amp; Lokasi</th>
                        <th class="py-3 px-4 text-center">Target Peserta</th>
                        <th class="py-3 px-4">Output &amp; Outcome</th>
                        <th class="py-3 px-4 text-right">Usulan / NPHD</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($kegiatans as $keg)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $keg->name }}</div>
                                <div class="text-[11px] text-slate-500">{{ $keg->program?->bidang?->code ?? '-' }} &bull; {{ \Illuminate\Support\Str::limit($keg->program?->name ?? '', 40) }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-medium text-slate-800">{{ $keg->bulan_pelaksanaan ?: ($keg->rencana_pelaksanaan ?: '-') }}</div>
                                <div class="text-[11px] text-slate-500">{{ $keg->kabupaten_nama ?: ($keg->tempat ?: '-') }}</div>
                            </td>
                            <td class="py-3 px-4 text-center font-bold">{{ number_format((int) $keg->target_peserta, 0, ',', '.') }}</td>
                            <td class="py-3 px-4">
                                <div class="text-slate-700">Output: <strong>{{ $keg->outputs->count() }}</strong> indikator</div>
                                <div class="text-slate-500">Outcome: <strong>{{ $keg->outcomes->count() }}</strong> indikator</div>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="font-bold text-slate-900">Rp {{ number_format((float) $keg->anggaran_usulan, 0, ',', '.') }}</div>
                                <div class="text-[11px] text-teal-700">NPHD: Rp {{ number_format((float) $keg->anggaran_nphd, 0, ',', '.') }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-8 text-center text-slate-400">Belum ada kegiatan terencana.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ==================== C. PERENCANAAN ANGGARAN (RAB) ==================== -->
    <div x-show="section === 'anggaran'" @if($subTab !== 'anggaran') style="display: none;" @endif class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 mb-1">Tambah Komponen Anggaran</h3>
            <p class="text-[11px] text-slate-500 mb-4">Susun rincian komponen belanja berdasarkan volume, satuan, harga satuan, dan sumber pendanaan.</p>

            <form method="POST" action="{{ route('renbang.perencanaan.budget.store') }}" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Kegiatan Terkait</label>
                    <select name="kegiatan_id" required class="w-full rounded-xl border-slate-300 text-xs">
                        <option value="">-- Pilih Kegiatan --</option>
                        @foreach($kegiatans as $k)
                            <option value="{{ $k->id }}">{{ $k->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Komponen Belanja</label>
                    <input type="text" name="komponen" required placeholder="Contoh: Konsumsi Peserta & Panitia" class="w-full rounded-xl border-slate-300 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Volume</label>
                        <input type="number" step="0.01" name="volume" value="1" required class="w-full rounded-xl border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Satuan</label>
                        <input type="text" name="satuan" value="Paket" required placeholder="Orang / Paket / Hari" class="w-full rounded-xl border-slate-300 text-xs">
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Harga Satuan (Rp)</label>
                    <input type="number" step="100" name="harga_satuan" value="0" required class="w-full rounded-xl border-slate-300 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kategori Belanja</label>
                        <select name="kategori_belanja" class="w-full rounded-xl border-slate-300 text-xs">
                            <option value="Operasional">Operasional</option>
                            <option value="Honorarium">Honorarium</option>
                            <option value="Konsumsi & Akomodasi">Konsumsi &amp; Akomodasi</option>
                            <option value="Perlengkapan & Logistik">Perlengkapan &amp; Logistik</option>
                            <option value="Publikasi & Dokumentasi">Publikasi &amp; Dokumentasi</option>
                            <option value="Perjalanan Dinas">Perjalanan Dinas</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Sumber Pendanaan</label>
                        <input type="text" name="sumber_pendanaan" value="Hibah NPHD Pemprov Jabar" required class="w-full rounded-xl border-slate-300 text-xs">
                    </div>
                </div>
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold transition">
                    Simpan Komponen Anggaran
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Daftar Rincian Anggaran (RAB)</h3>
                    <p class="text-xs text-slate-500">Total terinci: <strong>Rp {{ number_format($summary['total_budget_items'], 0, ',', '.') }}</strong></p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">Komponen &amp; Kegiatan</th>
                            <th class="py-3 px-4 text-center">Vol / Satuan</th>
                            <th class="py-3 px-4 text-right">Harga Satuan</th>
                            <th class="py-3 px-4 text-right">Total</th>
                            <th class="py-3 px-4">Kategori &amp; Sumber</th>
                            <th class="py-3 px-4 text-center">Hapus</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($budgetItems as $item)
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 px-4">
                                    <div class="font-bold text-slate-900">{{ $item->komponen }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $item->kegiatan?->name ?? '-' }}</div>
                                </td>
                                <td class="py-3 px-4 text-center">{{ number_format((float) $item->volume, 0, ',', '.') }} {{ $item->satuan }}</td>
                                <td class="py-3 px-4 text-right">Rp {{ number_format((float) $item->harga_satuan, 0, ',', '.') }}</td>
                                <td class="py-3 px-4 text-right font-bold text-teal-700">Rp {{ number_format((float) $item->total_anggaran, 0, ',', '.') }}</td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-slate-700">{{ $item->kategori_belanja }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $item->sumber_pendanaan }}</div>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <form method="POST" action="{{ route('renbang.perencanaan.budget.destroy', $item) }}" onsubmit="return confirm('Hapus komponen anggaran ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline font-semibold">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-8 text-center text-slate-400">Belum ada rincian komponen anggaran. Tambahkan melalui formulir di samping.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ==================== D. ROADMAP MANAGEMENT & STUDIO ==================== -->
    <div x-show="section === 'roadmap'" @if($subTab !== 'roadmap') style="display: none;" @endif class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Buat Roadmap Baru -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 mb-1">Buat Roadmap Baru</h3>
            <p class="text-[11px] text-slate-500 mb-4">Susun peta jalan strategis dari awal atau isi otomatis dari program kerja existing.</p>

            <form method="POST" action="{{ route('renbang.roadmaps.store') }}" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Judul Roadmap</label>
                    <input type="text" name="title" required placeholder="Contoh: Roadmap Transformasi Kwarda Jabar 2026–2030" class="w-full rounded-xl border-slate-300 text-xs">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Subjudul</label>
                    <input type="text" name="subtitle" placeholder="Peta Jalan Strategis Program Kerja" class="w-full rounded-xl border-slate-300 text-xs">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Jenis Template Roadmap</label>
                    <select name="template_type" class="w-full rounded-xl border-slate-300 text-xs">
                        <option value="Strategic Roadmap">Strategic Roadmap</option>
                        <option value="Program Roadmap">Program Roadmap</option>
                        <option value="Annual Roadmap">Annual Roadmap</option>
                        <option value="Multi-Year Roadmap">Multi-Year Roadmap</option>
                        <option value="Implementation Roadmap">Implementation Roadmap</option>
                    </select>
                </div>
                @if($roadmapTemplates->isNotEmpty())
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Template Layout (Template Library)</label>
                        <select name="template_id" class="w-full rounded-xl border-slate-300 text-xs">
                            @foreach($roadmapTemplates as $tpl)
                                <option value="{{ $tpl->id }}">{{ $tpl->name }} ({{ $tpl->category }})</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Tahun Mulai</label>
                        <input type="number" name="start_year" value="{{ $activePeriod?->start_year ?? 2026 }}" required class="w-full rounded-xl border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Tahun Selesai</label>
                        <input type="number" name="end_year" value="{{ ($activePeriod?->start_year ?? 2026) + 4 }}" required class="w-full rounded-xl border-slate-300 text-xs">
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Periode Sumber (Opsional)</label>
                    <select name="planning_period_id" class="w-full rounded-xl border-slate-300 text-xs">
                        <option value="">-- Tidak terikat periode --</option>
                        @foreach($periods as $p)
                            <option value="{{ $p->id }}" {{ $activePeriod && $activePeriod->id === $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <label class="flex items-center gap-2 pt-1 text-slate-700">
                    <input type="checkbox" name="auto_populate_programs" value="1" checked class="rounded border-slate-300 text-teal-600 focus:ring-teal-600">
                    <span>Isi awal milestone otomatis dari Program Existing</span>
                </label>
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold transition">
                    Buat &amp; Buka Roadmap Studio &rarr;
                </button>
            </form>
        </div>

        <!-- Daftar Roadmap Tersimpan -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-900">Daftar Roadmap Organisasi &amp; Program</h3>
                <p class="text-xs text-slate-500">Buka Roadmap Studio untuk melihat tampilan Timeline, Tabel, Visual, mengatur Layout Editor, dan Ekspor PDF.</p>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($roadmaps as $rm)
                    <div class="p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 hover:bg-slate-50 transition">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700">{{ $rm->template_type }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $rm->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $rm->status }}</span>
                            </div>
                            <h4 class="text-sm font-bold text-slate-900 mt-1">{{ $rm->title }}</h4>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Periode {{ $rm->start_year }}–{{ $rm->end_year }} &bull; {{ $rm->items->count() }} milestone terdaftar
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <a href="{{ route('renbang.roadmaps.show', $rm) }}" class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">
                                Buka Studio
                            </a>
                            <a href="{{ route('renbang.roadmaps.preview', $rm) }}" target="_blank" class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-100 text-slate-700 text-xs font-semibold">
                                Preview
                            </a>
                            <a href="{{ route('renbang.roadmaps.export-pdf', $rm) }}" class="px-3 py-1.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold">
                                PDF
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-10 text-center text-xs text-slate-400">
                        Belum ada roadmap yang dibuat. Gunakan formulir di sebelah kiri untuk membuat Roadmap pertama Anda.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
