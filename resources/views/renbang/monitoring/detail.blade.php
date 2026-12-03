@extends('layouts.renbang', ['title' => 'Detail Monitoring — RENBANG Management Center', 'breadcrumb' => 'Monitoring / Detail'])

@section('content')
<div class="py-5 space-y-6">
    <!-- Top Header -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase bg-slate-900 text-white">
                    Detail Monitoring {{ ucfirst($entityType) }}
                </span>
                <span class="text-xs text-slate-500">{{ $program->bidang?->name ?? '-' }}</span>
            </div>
            <h1 class="text-xl font-extrabold text-slate-900 mt-1">
                {{ $entityType === 'kegiatan' ? $kegiatan->name : $program->name }}
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Periode: {{ $program->planningPeriod?->name ?? '-' }}
                @if($entityType === 'kegiatan')
                    &bull; Program: {{ $program->name }}
                @endif
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('renbang.monitoring.index') }}" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700">
                &larr; Kembali ke Monitoring
            </a>
            @if($entityType === 'kegiatan')
                <a href="{{ route('monev.kegiatan.lapor', $kegiatan) }}" class="px-3.5 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold">
                    Update Realisasi / LPJ
                </a>
            @endif
        </div>
    </div>

    <!-- 4 KPI Ringkasan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
            <div class="text-[10px] font-bold uppercase text-slate-400">Progres Capaian</div>
            <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $progresPersen }}%</div>
            <div class="w-full bg-slate-100 h-1.5 rounded-full mt-2 overflow-hidden">
                <div class="bg-teal-600 h-1.5 rounded-full" style="width: {{ min(100, $progresPersen) }}%"></div>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
            <div class="text-[10px] font-bold uppercase text-slate-400">Usulan Anggaran</div>
            <div class="text-lg font-extrabold text-slate-900 mt-1">Rp {{ number_format($totalUsulan, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
            <div class="text-[10px] font-bold uppercase text-slate-400">Alokasi NPHD</div>
            <div class="text-lg font-extrabold text-blue-900 mt-1">Rp {{ number_format($totalNphd, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
            <div class="text-[10px] font-bold uppercase text-slate-400">Realisasi Penyerapan</div>
            <div class="text-lg font-extrabold text-teal-700 mt-1">Rp {{ number_format($totalRealisasi, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom Kiri (2/3): Informasi, Target/Realisasi, Timeline, Dokumentasi -->
        <div class="lg:col-span-2 space-y-6">
            @if($entityType === 'kegiatan')
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
                    <h3 class="text-sm font-bold text-slate-900">Informasi Umum, Target &amp; Realisasi</h3>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <dt class="text-slate-400 font-semibold uppercase text-[10px]">Jadwal Rencana</dt>
                            <dd class="font-bold text-slate-800 mt-0.5">{{ $kegiatan->bulan_pelaksanaan ?: ($kegiatan->rencana_pelaksanaan ?: '-') }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-400 font-semibold uppercase text-[10px]">Lokasi Pelaksanaan</dt>
                            <dd class="font-bold text-slate-800 mt-0.5">{{ $kegiatan->daftar_lokasi }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-400 font-semibold uppercase text-[10px]">Target Peserta</dt>
                            <dd class="font-bold text-slate-800 mt-0.5">{{ number_format((int) $kegiatan->target_peserta, 0, ',', '.') }} Orang</dd>
                        </div>
                        <div>
                            <dt class="text-slate-400 font-semibold uppercase text-[10px]">Realisasi Peserta</dt>
                            <dd class="font-bold text-teal-700 mt-0.5">{{ number_format((int) ($kegiatan->laporan?->realisasi_peserta ?? 0), 0, ',', '.') }} Orang</dd>
                        </div>
                    </dl>

                    @if($kegiatan->laporan)
                        <div class="pt-3 border-t border-slate-100 space-y-2 text-xs">
                            <div><strong>Capaian Hasil:</strong> {{ $kegiatan->laporan->deskripsi_hasil ?: '-' }}</div>
                            <div><strong>Kendala:</strong> {{ $kegiatan->laporan->kendala_hambatan ?: '-' }}</div>
                            <div><strong>Solusi:</strong> {{ $kegiatan->laporan->solusi_tindak_lanjut ?: '-' }}</div>
                        </div>
                    @endif
                </div>

                @if($kegiatan->laporan && $kegiatan->laporan->photos->isNotEmpty())
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                        <h3 class="text-sm font-bold text-slate-900 mb-3">Dokumentasi Kegiatan ({{ $kegiatan->laporan->photos->count() }} Foto)</h3>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            @foreach($kegiatan->laporan->photos as $photo)
                                <div class="rounded-xl overflow-hidden border border-slate-200">
                                    <img src="{{ asset('storage/' . $photo->photo_path) }}" alt="{{ $photo->caption }}" class="w-full h-32 object-cover">
                                    @if($photo->caption)
                                        <div class="p-2 text-[11px] text-slate-600 truncate">{{ $photo->caption }}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @else
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <h3 class="text-sm font-bold text-slate-900 mb-3">Daftar Kegiatan &amp; Timeline ({{ $program->kegiatans->count() }})</h3>
                    <div class="divide-y divide-slate-100">
                        @foreach($program->kegiatans as $k)
                            <div class="py-3 flex items-center justify-between gap-3 text-xs">
                                <div>
                                    <div class="font-bold text-slate-900">{{ $k->name }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $k->bulan_pelaksanaan ?: '-' }} &bull; {{ $k->kabupaten_nama ?: ($k->tempat ?: '-') }}</div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $k->laporan ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $k->laporan ? 'Terlaksana' : 'Menunggu' }}
                                    </span>
                                    <a href="{{ route('renbang.monitoring.kegiatan.show', $k) }}" class="text-teal-700 font-semibold hover:underline">Detail</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Riwayat Catatan Monitoring -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900 mb-3">Riwayat Catatan Monitoring ({{ $notes->count() }})</h3>
                <div class="space-y-3">
                    @forelse($notes as $n)
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="font-bold text-slate-900">{{ $n->user?->name ?? 'Pengguna' }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $n->status_keterlambatan === 'terlambat' ? 'bg-red-100 text-red-800' : ($n->status_keterlambatan === 'perhatian' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                                    {{ strtoupper(str_replace('_', ' ', $n->status_keterlambatan)) }} &bull; {{ $n->progres_persen }}%
                                </span>
                            </div>
                            <p class="text-slate-700">{{ $n->catatan }}</p>
                            @if($n->tindak_lanjut)
                                <p class="text-teal-700 mt-1"><strong>Tindak Lanjut:</strong> {{ $n->tindak_lanjut }}</p>
                            @endif
                            <div class="text-[10px] text-slate-400 mt-1">{{ $n->created_at->format('d M Y H:i') }}</div>
                        </div>
                    @empty
                        <div class="text-xs text-slate-400 py-4 text-center">Belum ada catatan monitoring.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Kolom Kanan (1/3): Form Tambah Catatan + Audit Trail -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900 mb-1">Tambah Catatan Monitoring</h3>
                <p class="text-[11px] text-slate-500 mb-4">Catat perkembangan terbaru, kendala keterlambatan, dan rencana tindak lanjut.</p>

                <form method="POST" action="{{ route('renbang.monitoring.notes.store') }}" class="space-y-3 text-xs">
                    @csrf
                    <input type="hidden" name="program_id" value="{{ $program->id }}">
                    @if($kegiatan)
                        <input type="hidden" name="kegiatan_id" value="{{ $kegiatan->id }}">
                    @endif

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Status Keterlambatan</label>
                        <select name="status_keterlambatan" class="w-full rounded-xl border-slate-300 text-xs">
                            <option value="tepat_waktu">Tepat Waktu (On Track)</option>
                            <option value="perhatian">Perlu Perhatian</option>
                            <option value="terlambat">Terlambat</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Persentase Progres (%)</label>
                        <input type="number" name="progres_persen" min="0" max="100" value="{{ (int) $progresPersen }}" class="w-full rounded-xl border-slate-300 text-xs" required>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Catatan Monitoring / Permasalahan</label>
                        <textarea name="catatan" rows="3" required placeholder="Tuliskan hasil pemantauan lapangan atau kendala..." class="w-full rounded-xl border-slate-300 text-xs"></textarea>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Rencana Tindak Lanjut (Opsional)</label>
                        <textarea name="tindak_lanjut" rows="2" placeholder="Langkah korektif yang disarankan..." class="w-full rounded-xl border-slate-300 text-xs"></textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold transition">
                        Simpan Catatan Monitoring
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900 mb-3">Riwayat Perubahan (Audit Trail)</h3>
                <div class="space-y-2.5 text-xs">
                    @forelse($auditLogs as $log)
                        <div class="border-l-2 border-teal-500 pl-3 py-0.5">
                            <div class="font-semibold text-slate-800">{{ $log->summary ?: $log->action }}</div>
                            <div class="text-[10px] text-slate-400">{{ $log->user?->name ?? 'Sistem' }} &bull; {{ $log->created_at->format('d M Y H:i') }}</div>
                        </div>
                    @empty
                        <div class="text-slate-400 text-xs">Belum ada riwayat perubahan tercatat.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
