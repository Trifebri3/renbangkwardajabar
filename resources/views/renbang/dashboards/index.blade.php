@extends('layouts.renbang', ['title' => 'Dashboard Builder — RENBANG Management Center', 'breadcrumb' => 'Evaluasi & Laporan / Dashboard Builder'])

@section('content')
<div class="py-5 space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900">Data Management &amp; Dashboard Builder</h1>
            <p class="text-xs text-slate-500 mt-0.5">Buat dashboard visualisasi interaktif dari dataset yang telah dikelola lengkap dengan KPI, grafik, tabel, dan filter.</p>
        </div>
        <a href="{{ route('renbang.evaluasi.index') }}" class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">
            &larr; Hub Evaluasi &amp; Laporan
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 mb-1">Buat Dashboard Baru</h3>
            <p class="text-[11px] text-slate-500 mb-4">Pilih dataset sumber, sistem akan menyusun KPI &amp; grafik awal secara otomatis.</p>

            <form method="POST" action="{{ route('renbang.dashboards.store') }}" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Judul Dashboard</label>
                    <input type="text" name="title" required placeholder="Contoh: Dashboard Capaian Peserta Jawa Barat" class="w-full rounded-xl border-slate-300 text-xs">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Pilih Dataset Sumber</label>
                    <select name="dataset_id" required class="w-full rounded-xl border-slate-300 text-xs">
                        <option value="">-- Pilih Dataset --</option>
                        @foreach($datasets as $ds)
                            <option value="{{ $ds->id }}">{{ $ds->name }} ({{ $ds->row_count }} baris)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Hak Akses Dashboard</label>
                    <select name="visibility" class="w-full rounded-xl border-slate-300 text-xs">
                        <option value="internal">Internal Organisasi</option>
                        <option value="bidang">Khusus Bidang</option>
                        <option value="private">Privat</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Deskripsi</label>
                    <textarea name="description" rows="2" class="w-full rounded-xl border-slate-300 text-xs" placeholder="Tujuan dan ruang lingkup visualisasi..."></textarea>
                </div>
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold transition">
                    Buat Dashboard Interaktif &rarr;
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-900">Daftar Dashboard Kustom ({{ $dashboards->count() }})</h3>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($dashboards as $dash)
                    <div class="p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 hover:bg-slate-50">
                        <div>
                            <div class="font-bold text-slate-900 text-sm">{{ $dash->title }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">
                                Dataset: <strong>{{ $dash->dataset?->name ?? '-' }}</strong> &bull; {{ count($dash->widgets ?? []) }} widget &bull; Akses: {{ strtoupper($dash->visibility) }}
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('renbang.dashboards.show', $dash) }}" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold">Buka Dashboard</a>
                            <form method="POST" action="{{ route('renbang.dashboards.destroy', $dash) }}" onsubmit="return confirm('Hapus dashboard ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 font-semibold hover:underline">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-10 text-center text-xs text-slate-400">
                        Belum ada dashboard kustom. Pastikan Anda sudah memiliki dataset, lalu buat dashboard baru di sebelah kiri.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
