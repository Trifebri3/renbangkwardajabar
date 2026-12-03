@extends('layouts.renbang', ['title' => 'Data Management & Analytics — RENBANG', 'breadcrumb' => 'Evaluasi & Laporan / Data Management'])

@section('content')
<div class="py-5 space-y-6" x-data="{ inputMode: 'upload' }">

    <!-- Header & Guided Steps -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900">Pengelolaan Data &amp; Analitik</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Unggah Excel/CSV/PDF atau input manual, bersihkan &amp; validasi data, lalu jalankan analisis statistik dan AI Data Assistant.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('renbang.evaluasi.index') }}" class="px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                &larr; Hub Evaluasi &amp; Laporan
            </a>
            <form method="POST" action="{{ route('renbang.datasets.sample') }}">
                @csrf
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-teal-50 border border-teal-200 hover:bg-teal-100 text-teal-800 text-xs font-bold transition">
                    + Muat Sample Data Siap Pakai
                </button>
            </form>
        </div>
    </div>

    <!-- Panduan Alur Kerja Singkat untuk Pengguna Non-Teknis -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-3 text-xs">
        <div class="bg-white rounded-xl p-3.5 border border-slate-200">
            <div class="font-bold text-slate-900">1. Upload Data</div>
            <p class="text-[11px] text-slate-500 mt-0.5">Unggah Excel, CSV, PDF atau input manual.</p>
        </div>
        <div class="bg-white rounded-xl p-3.5 border border-slate-200">
            <div class="font-bold text-slate-900">2. Validasi Data</div>
            <p class="text-[11px] text-slate-500 mt-0.5">Cek kelengkapan, duplikat, dan konsistensi.</p>
        </div>
        <div class="bg-white rounded-xl p-3.5 border border-slate-200">
            <div class="font-bold text-slate-900">3. Data Cleaning</div>
            <p class="text-[11px] text-slate-500 mt-0.5">Bersihkan &amp; simpan versi dataset baru.</p>
        </div>
        <div class="bg-white rounded-xl p-3.5 border border-slate-200">
            <div class="font-bold text-slate-900">4. Analisis &amp; AI</div>
            <p class="text-[11px] text-slate-500 mt-0.5">Temukan pola, tren, korelasi &amp; insight.</p>
        </div>
        <div class="bg-white rounded-xl p-3.5 border border-slate-200">
            <div class="font-bold text-slate-900">5. Dashboard / PDF</div>
            <p class="text-[11px] text-slate-500 mt-0.5">Ubah dataset jadi dashboard &amp; laporan.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Upload / Input Manual -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 mb-1">Tambah Dataset Baru</h3>
            <p class="text-[11px] text-slate-500 mb-4">Unggah berkas Excel (`.xlsx`, `.xls`), `.csv`, `.pdf` (maks. 10 MB) atau tempel data tabel manual.</p>

            <form method="POST" action="{{ route('renbang.datasets.store') }}" enctype="multipart/form-data" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nama Dataset</label>
                    <input type="text" name="name" required placeholder="Contoh: Data Realisasi Kegiatan Triwulan II 2026" class="w-full rounded-xl border-slate-300 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kategori</label>
                        <select name="category" class="w-full rounded-xl border-slate-300 text-xs">
                            <option value="Kinerja & Anggaran">Kinerja &amp; Anggaran</option>
                            <option value="Peserta & Wilayah">Peserta &amp; Wilayah</option>
                            <option value="Perencanaan">Perencanaan</option>
                            <option value="Survei & Evaluasi">Survei &amp; Evaluasi</option>
                            <option value="Umum">Umum</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Akses Dataset</label>
                        <select name="access_level" class="w-full rounded-xl border-slate-300 text-xs">
                            <option value="internal">Internal Organisasi</option>
                            <option value="bidang">Khusus Bidang</option>
                            <option value="private">Privat (Saya Saja)</option>
                            <option value="public">Publik</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Periode (Opsional)</label>
                        <select name="planning_period_id" class="w-full rounded-xl border-slate-300 text-xs">
                            <option value="">-- Umum --</option>
                            @foreach($periods as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Bidang (Opsional)</label>
                        <select name="bidang_id" class="w-full rounded-xl border-slate-300 text-xs">
                            <option value="">-- Lintas Bidang --</option>
                            @foreach($bidangs as $b)
                                <option value="{{ $b->id }}">{{ $b->code }} — {{ $b->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Metode Input Data</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="flex items-center justify-center gap-1.5 p-2 rounded-xl border cursor-pointer" :class="inputMode === 'upload' ? 'border-slate-900 bg-slate-900 text-white font-bold' : 'border-slate-200 text-slate-600'">
                            <input type="radio" name="input_mode" value="upload" x-model="inputMode" class="hidden">
                            <span>Upload File</span>
                        </label>
                        <label class="flex items-center justify-center gap-1.5 p-2 rounded-xl border cursor-pointer" :class="inputMode === 'manual' ? 'border-slate-900 bg-slate-900 text-white font-bold' : 'border-slate-200 text-slate-600'">
                            <input type="radio" name="input_mode" value="manual" x-model="inputMode" class="hidden">
                            <span>Input Manual</span>
                        </label>
                    </div>
                </div>

                <div x-show="inputMode === 'upload'">
                    <label class="block font-semibold text-slate-700 mb-1">Pilih Berkas (Excel / CSV / PDF)</label>
                    <input type="file" name="data_file" accept=".csv,.xls,.xlsx,.pdf,.txt" class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-100 file:font-semibold hover:file:bg-slate-200">
                </div>

                <div x-show="inputMode === 'manual'" style="display: none;">
                    <label class="block font-semibold text-slate-700 mb-1">Tempel Data CSV / Tabel (Baris 1 = Header)</label>
                    <textarea name="manual_text" rows="5" placeholder="Wilayah,Peserta,Anggaran&#10;Kota Bandung,150,45000000&#10;Kabupaten Garut,200,60000000" class="w-full rounded-xl border-slate-300 text-xs font-mono"></textarea>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Deskripsi / Metadata</label>
                    <textarea name="description" rows="2" placeholder="Catatan sumber atau periode pengambilan data..." class="w-full rounded-xl border-slate-300 text-xs"></textarea>
                </div>

                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold transition">
                    Simpan &amp; Evaluasi Kualitas Data
                </button>
            </form>
        </div>

        <!-- Daftar Dataset -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Daftar Dataset Terkelola ({{ $datasets->count() }})</h3>
                    <p class="text-xs text-slate-500">Klik "Buka Studio Data" untuk cleaning, validasi, analitik statistik, dan AI Data Assistant.</p>
                </div>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($datasets as $ds)
                    <div class="p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 hover:bg-slate-50">
                        <div>
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px] font-bold">{{ $ds->code }}</span>
                                <span class="px-2 py-0.5 rounded bg-teal-50 text-teal-800 text-[10px] font-bold">v{{ $ds->current_version }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ in_array($ds->status, ['cleaned', 'published'], true) ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $ds->status }}
                                </span>
                                <span class="text-[11px] text-slate-400 uppercase">{{ $ds->source_type }}</span>
                            </div>
                            <h4 class="text-sm font-bold text-slate-900 mt-1">{{ $ds->name }}</h4>
                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ number_format($ds->row_count, 0, ',', '.') }} baris &bull; {{ $ds->column_count }} kolom &bull;
                                Skor Kualitas: <strong class="{{ $ds->quality_score >= 85 ? 'text-emerald-700' : 'text-amber-700' }}">{{ $ds->quality_score }}%</strong>
                                ({{ $ds->duplicate_count }} duplikat, {{ $ds->missing_count }} kosong)
                            </p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ route('renbang.datasets.show', $ds) }}" class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">
                                Buka Studio Data
                            </a>
                            <a href="{{ route('renbang.datasets.export-excel', $ds) }}" class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-100 text-slate-700 text-xs font-semibold">
                                Excel
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-10 text-center text-xs text-slate-400">
                        Belum ada dataset tersimpan. Unggah berkas Excel/CSV/PDF atau klik <strong>"+ Muat Sample Data Siap Pakai"</strong>.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
