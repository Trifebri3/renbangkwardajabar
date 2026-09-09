<x-app-layout>
    <div class="p-4 sm:p-6 lg:p-8 max-w-6xl mx-auto space-y-6"
         x-data="{ activeLightbox: null }">

        <!-- ================= TOP HEADER ================= -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-6 rounded-3xl border border-gray-200 shadow-sm">
            <div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('monev.index') }}" class="text-xs font-bold text-gray-500 hover:text-gray-900 transition flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali ke Monev
                    </a>
                    <span class="text-xs text-gray-300 font-bold">•</span>
                    <span class="px-2.5 py-0.5 text-[10px] font-black uppercase tracking-wider rounded bg-gray-100 text-gray-800">
                        {{ $kegiatan->program->bidang->code }}
                    </span>
                    <span class="text-xs text-gray-300 font-bold">•</span>
                    <span class="text-xs text-gray-500 font-bold">Periode {{ $kegiatan->program->planningPeriod->name }}</span>
                </div>
                <h1 class="text-xl sm:text-2xl font-black text-gray-900 mt-2 tracking-tight">
                    Evaluasi &amp; Komparasi Realisasi Kegiatan
                </h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">
                    {{ $kegiatan->name }} (Program: {{ $kegiatan->program->name }})
                </p>
            </div>

            <div class="shrink-0 flex items-center space-x-3">
                @if(auth()->user()->canAccessBidang($kegiatan->program->bidang_id))
                    <a href="{{ route('monev.kegiatan.lapor', $kegiatan) }}"
                       class="px-5 py-2.5 bg-gray-900 hover:bg-gray-800 text-white font-black text-xs rounded-xl transition shadow-xs flex items-center space-x-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span>Ubah / Perbarui Laporan</span>
                    </a>
                @endif
            </div>
        </div>

        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-300 rounded-2xl text-emerald-900 text-xs font-bold flex items-center justify-between">
                <div>{{ session('success') }}</div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 font-bold ml-4">&times;</button>
            </div>
        @endif

        @if(! $laporan)
            <!-- Peringatan jika belum dilaporkan -->
            <div class="bg-amber-50 border border-amber-300 rounded-3xl p-6 text-center space-y-3">
                <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-800 mx-auto flex items-center justify-center font-black text-lg">
                    !
                </div>
                <h3 class="text-base font-black text-gray-900">Kegiatan Ini Belum Memiliki Laporan Realisasi</h3>
                <p class="text-xs text-gray-600 max-w-md mx-auto">
                    Bidang pelaksana belum mengisi data pelaksanaan riil, anggaran terserap, capaian output, dan dokumentasi foto.
                </p>
                @if(auth()->user()->canAccessBidang($kegiatan->program->bidang_id))
                    <div class="pt-2">
                        <a href="{{ route('monev.kegiatan.lapor', $kegiatan) }}"
                           class="px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl shadow-xs transition">
                            Isi Laporan Sekarang
                        </a>
                    </div>
                @endif
            </div>
        @else

            <!-- ================= STATUS SUMMARY BAR ================= -->
            <div class="bg-gradient-to-r from-slate-900 via-gray-900 to-gray-800 text-white p-6 rounded-3xl shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400 block">Status Monev Kegiatan</span>
                    <div class="text-xl font-black mt-0.5 text-emerald-400">
                        Telah Selesai Dilaporkan
                    </div>
                    <div class="text-xs text-gray-300 mt-1">
                        Dilaporkan oleh <span class="font-bold text-white">{{ $laporan->user->name }}</span>
                        pada {{ $laporan->reported_at ? $laporan->reported_at->translatedFormat('d F Y, H:i') : $laporan->updated_at->translatedFormat('d F Y, H:i') }} WIB.
                    </div>
                </div>

                <div class="flex items-center space-x-3">
                    <div class="text-right">
                        <span class="text-[10px] font-bold text-gray-400 block uppercase">Penyerapan Anggaran</span>
                        <span class="text-2xl font-black text-white">{{ $laporan->persentase_penyerapan_usulan }}%</span>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center text-emerald-400 font-black text-base shrink-0">
                        OK
                    </div>
                </div>
            </div>

            <!-- ================= TABEL KOMPARASI PERENCANAAN VS REALISASI ================= -->
            <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-5 sm:px-6 border-b border-gray-200 bg-gray-50/50">
                    <h2 class="text-base font-black text-gray-900">Matriks Perbandingan: Perencanaan vs Realisasi Lapangan</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Analisis ketercapaian target, kepatuhan jadwal, kesesuaian lokasi, dan efisiensi penyerapan dana.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-gray-100/75 text-gray-600 font-bold border-b border-gray-200 uppercase tracking-wider text-[10px]">
                            <tr>
                                <th class="py-3.5 px-4 w-48">Parameter Evaluasi</th>
                                <th class="py-3.5 px-4 w-1/3">Target Rencana (Perencanaan)</th>
                                <th class="py-3.5 px-4 w-1/3">Capaian Riil (Realisasi)</th>
                                <th class="py-3.5 px-4 text-center">Status / Ketercapaian</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <!-- Baris 1: Waktu / Tanggal Pelaksanaan -->
                            @php
                                $waktuRencana = ($kegiatan->bulan_pelaksanaan ?: '') . ($kegiatan->rencana_pelaksanaan ? ' ('.$kegiatan->rencana_pelaksanaan.')' : '');
                                $waktuRiil = '';
                                if ($laporan->realisasi_tanggal_mulai && $laporan->realisasi_tanggal_selesai) {
                                    $waktuRiil = $laporan->realisasi_tanggal_mulai->translatedFormat('d M Y') . ' - ' . $laporan->realisasi_tanggal_selesai->translatedFormat('d M Y');
                                } elseif ($laporan->realisasi_tanggal_mulai) {
                                    $waktuRiil = $laporan->realisasi_tanggal_mulai->translatedFormat('d F Y');
                                }
                                if ($laporan->realisasi_waktu_deskripsi) {
                                    $waktuRiil .= ($waktuRiil ? ' • ' : '') . $laporan->realisasi_waktu_deskripsi;
                                }
                                $isWaktuSesuai = !empty($waktuRiil);
                            @endphp
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-3.5 px-4 font-black text-gray-900">
                                    Waktu / Jadwal Pelaksanaan
                                </td>
                                <td class="py-3.5 px-4 text-gray-700 font-semibold">
                                    {{ $waktuRencana ?: 'Kondisional / Sewaktu-waktu' }}
                                </td>
                                <td class="py-3.5 px-4 text-gray-900 font-bold">
                                    {{ $waktuRiil ?: 'Sesuai rencana' }}
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800">
                                        Terlaksana
                                    </span>
                                </td>
                            </tr>

                            <!-- Baris 2: Tempat / Lokasi -->
                            @php
                                $isMulti = $kegiatan->lokasis->count() > 1;
                                $tempatRencana = $kegiatan->tempat ?: '-';
                                $tempatRiil = $laporan->realisasi_tempat ?: $tempatRencana;
                                $isTempatBerubah = $tempatRencana !== '-' && $tempatRiil !== $tempatRencana;
                            @endphp
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-3.5 px-4 font-black text-gray-900 align-top">
                                    Tempat / Lokasi Kegiatan
                                    @if($isMulti)
                                        <span class="block text-[10px] font-normal text-gray-500 mt-0.5">Multi-Titik Lokasi</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-gray-700 font-semibold align-top">
                                    @if($isMulti)
                                        <div class="space-y-1.5">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-black bg-blue-100 text-blue-900 border border-blue-200">
                                                Multi-Lokasi ({{ $kegiatan->lokasis->count() }} Titik Rencana)
                                            </span>
                                            <div class="space-y-1 mt-1">
                                                @foreach($kegiatan->lokasis as $loc)
                                                    <div class="text-[11px] text-gray-800 flex items-start space-x-1.5">
                                                        <span class="w-4 h-4 rounded-full bg-gray-200 text-gray-800 text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">{{ $loop->iteration }}</span>
                                                        <div>
                                                            <span class="font-bold text-gray-900">{{ $loc->label_ringkas }}</span>
                                                            @if($loc->is_primary)
                                                                <span class="text-[9px] bg-emerald-100 text-emerald-800 px-1 py-0.2 rounded font-bold">Utama</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @else
                                        {{ $tempatRencana }}
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-gray-900 font-bold align-top">
                                    @if($isMulti)
                                        <div class="space-y-1.5">
                                            @foreach($kegiatan->lokasis as $loc)
                                                <div class="text-[11px] p-2 rounded-xl bg-gray-50 border border-gray-200 space-y-0.5">
                                                    <div class="flex items-center justify-between gap-1">
                                                        <span class="font-bold text-gray-900">{{ $loc->realisasi_tempat ?: $loc->label_ringkas }}</span>
                                                        <span class="text-[9px] font-black uppercase px-1.5 py-0.5 rounded {{ $loc->status_realisasi === 'terlaksana' ? 'bg-emerald-100 text-emerald-800' : ($loc->status_realisasi === 'batal' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                                            {{ $loc->status_realisasi }}
                                                        </span>
                                                    </div>
                                                    @if($loc->catatan)
                                                        <div class="text-[10px] text-gray-500 font-normal italic">{{ $loc->catatan }}</div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        {{ $tempatRiil }}
                                        @if($isTempatBerubah)
                                            <div class="text-[10px] text-amber-700 font-semibold mt-0.5">
                                                (Terdapat penyesuaian lokasi dari rencana awal)
                                            </div>
                                        @endif
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-center align-top">
                                    @if($isMulti)
                                        @php
                                            $batalCount = $kegiatan->lokasis->where('status_realisasi', 'batal')->count();
                                            $penyesuaianCount = $kegiatan->lokasis->where('status_realisasi', 'penyesuaian')->count();
                                        @endphp
                                        @if($batalCount > 0)
                                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-black bg-rose-100 text-rose-800">
                                                {{ $kegiatan->lokasis->count() - $batalCount }} / {{ $kegiatan->lokasis->count() }} Titik
                                            </span>
                                        @elseif($penyesuaianCount > 0)
                                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-800">
                                                Penyesuaian Titik
                                            </span>
                                        @else
                                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800">
                                                Seluruh Titik Terlaksana
                                            </span>
                                        @endif
                                    @else
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-black {{ $isTempatBerubah ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                            {{ $isTempatBerubah ? 'Penyesuaian Lokasi' : 'Sesuai Rencana' }}
                                        </span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Baris 3: Anggaran Kegiatan -->
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-3.5 px-4 font-black text-gray-900">
                                    Anggaran &amp; Penyerapan Dana
                                </td>
                                <td class="py-3.5 px-4 text-gray-700">
                                    <div class="font-bold text-gray-900">Rp {{ number_format($kegiatan->anggaran_usulan, 0, ',', '.') }}</div>
                                    <div class="text-[10px] text-gray-500">Alokasi NPHD: Rp {{ number_format($kegiatan->anggaran_nphd, 0, ',', '.') }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-gray-900">
                                    <div class="font-black text-emerald-700 text-sm">Rp {{ number_format($laporan->realisasi_anggaran, 0, ',', '.') }}</div>
                                    @if($laporan->sumber_anggaran_realisasi)
                                        <div class="text-[10px] text-gray-500">Sumber: {{ $laporan->sumber_anggaran_realisasi }}</div>
                                    @endif
                                    @if($laporan->penjelasan_anggaran)
                                        <div class="text-[10px] text-gray-600 mt-1 italic">{{ $laporan->penjelasan_anggaran }}</div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-black {{ $laporan->persentase_penyerapan_usulan <= 100 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                        {{ $laporan->persentase_penyerapan_usulan }}% Terserap
                                    </span>
                                    <div class="text-[10px] font-bold text-gray-500 mt-0.5">
                                        {{ $laporan->sisa_efisiensi_anggaran >= 0 ? 'Efisiensi: Rp ' . number_format($laporan->sisa_efisiensi_anggaran, 0, ',', '.') : 'Over: Rp ' . number_format(abs($laporan->sisa_efisiensi_anggaran), 0, ',', '.') }}
                                    </div>
                                </td>
                            </tr>

                            <!-- Baris 4: Jumlah Peserta -->
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-3.5 px-4 font-black text-gray-900">
                                    Jumlah Peserta
                                </td>
                                <td class="py-3.5 px-4 text-gray-700 font-semibold">
                                    {{ number_format($kegiatan->target_peserta) }} Orang
                                </td>
                                <td class="py-3.5 px-4 text-gray-900 font-bold">
                                    {{ number_format($laporan->realisasi_peserta) }} Orang
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-black {{ $laporan->persentase_peserta >= 100 ? 'bg-emerald-100 text-emerald-800' : ($laporan->persentase_peserta >= 75 ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                                        {{ $laporan->persentase_peserta }}% Kehadiran
                                    </span>
                                </td>
                            </tr>

                            <!-- Baris Output Capaian -->
                            @if($kegiatan->outputs->isNotEmpty())
                                @foreach($kegiatan->outputs as $outIdx => $out)
                                    @php
                                        $realOutput = null;
                                        if (is_array($laporan->realisasi_output)) {
                                            foreach ($laporan->realisasi_output as $item) {
                                                if (isset($item['id']) && (int) $item['id'] === $out->id) {
                                                    $realOutput = $item;
                                                    break;
                                                }
                                            }
                                        }
                                        $capaianVal = $realOutput['realisasi'] ?? null;
                                        $capaianPercent = ($capaianVal !== null && (float) $out->target > 0)
                                            ? round(((float) $capaianVal / (float) $out->target) * 100)
                                            : null;
                                    @endphp
                                    <tr class="hover:bg-gray-50 transition bg-gray-50/20">
                                        <td class="py-3.5 px-4 font-bold text-gray-800">
                                            Indikator Output {{ $outIdx + 1 }}:<br>
                                            <span class="font-normal text-[11px] text-gray-600">{{ $out->indikator }}</span>
                                        </td>
                                        <td class="py-3.5 px-4 font-semibold text-gray-700">
                                            {{ (float) $out->target }} {{ $out->satuan }}
                                        </td>
                                        <td class="py-3.5 px-4 text-gray-900">
                                            <span class="font-black text-emerald-800">{{ $capaianVal !== null ? (float) $capaianVal : '-' }} {{ $out->satuan }}</span>
                                            @if(!empty($realOutput['keterangan']))
                                                <div class="text-[10px] text-gray-500 mt-0.5">{{ $realOutput['keterangan'] }}</div>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-center">
                                            @if($capaianPercent !== null)
                                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-black {{ $capaianPercent >= 100 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                                    {{ $capaianPercent }}% Capaian
                                                </span>
                                            @else
                                                <span class="text-gray-400 italic text-[10px]">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ================= NARASI EVALUASI, KENDALA, & SOLUSI ================= -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="bg-white p-6 rounded-3xl border border-gray-200 shadow-sm space-y-2">
                    <span class="text-xs font-black uppercase tracking-wider text-emerald-800 block">
                        Hasil &amp; Dampak Kegiatan
                    </span>
                    <p class="text-xs text-gray-700 leading-relaxed">
                        {{ $laporan->deskripsi_hasil ?: 'Tidak ada uraian narasi pelaksanaan yang dicatat.' }}
                    </p>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-gray-200 shadow-sm space-y-2">
                    <span class="text-xs font-black uppercase tracking-wider text-rose-800 block">
                        Kendala / Hambatan Lapangan
                    </span>
                    <p class="text-xs text-gray-700 leading-relaxed">
                        {{ $laporan->kendala_hambatan ?: 'Kegiatan berjalan lancar tanpa kendala berarti.' }}
                    </p>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-gray-200 shadow-sm space-y-2">
                    <span class="text-xs font-black uppercase tracking-wider text-indigo-800 block">
                        Solusi &amp; Rekomendasi Masa Depan
                    </span>
                    <p class="text-xs text-gray-700 leading-relaxed">
                        {{ $laporan->solusi_tindak_lanjut ?: 'Tidak ada rekomendasi khusus yang dicatat.' }}
                    </p>
                </div>
            </div>

            <!-- ================= DOKUMENTASI FOTO KEGIATAN ================= -->
            <div class="bg-white p-6 rounded-3xl border border-gray-200 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <div>
                        <h2 class="text-base font-black text-gray-900">Dokumentasi Foto Pelaksanaan</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Bukti visual terlaksananya kegiatan di lapangan (klik foto untuk memperbesar).</p>
                    </div>
                    <span class="text-xs font-black text-gray-700 bg-gray-100 px-3 py-1 rounded-full">
                        {{ $laporan->photos->count() }} Foto Dokumentasi
                    </span>
                </div>

                @if($laporan->photos->isNotEmpty())
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                        @foreach($laporan->photos as $p)
                            <div class="group relative rounded-2xl overflow-hidden bg-gray-100 border border-gray-200 aspect-square cursor-pointer shadow-xs"
                                 @click="activeLightbox = '{{ $p->url }}'">
                                <img src="{{ $p->url }}" alt="Foto Kegiatan" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                    <span class="px-2.5 py-1 rounded-lg bg-white/90 text-gray-900 text-[10px] font-black">
                                        Perbesar
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-8 text-center text-xs text-gray-400 italic">
                        Belum ada foto dokumentasi yang diunggah untuk kegiatan ini.
                    </div>
                @endif
            </div>

            <!-- ================= BERKAS LPJ RESMI ================= -->
            @if($laporan->hasLaporanFile())
                <div class="bg-white p-6 rounded-3xl border border-gray-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex items-center space-x-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-blue-50 border border-blue-200 text-blue-700 flex items-center justify-center font-black text-sm shrink-0">
                            DOC
                        </div>
                        <div>
                            <div class="text-xs font-black text-gray-900">Dokumen Berkas LPJ / Laporan Lengkap</div>
                            <div class="text-xs text-gray-500 font-semibold mt-0.5">
                                {{ $laporan->laporan_original_name }}
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('monev.laporan.download', $laporan) }}"
                       class="px-5 py-2.5 bg-gray-900 hover:bg-gray-800 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center space-x-1.5 shrink-0 self-start sm:self-auto">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        <span>Unduh Dokumen LPJ</span>
                    </a>
                </div>
            @endif

            <!-- ================= LIGHTBOX MODAL ================= -->
            <div x-show="activeLightbox"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm"
                 style="display: none;"
                 @keydown.escape.window="activeLightbox = null">
                <div class="relative max-w-4xl max-h-[90vh] flex flex-col items-center">
                    <button type="button" @click="activeLightbox = null"
                            class="absolute -top-10 right-0 text-white text-3xl font-bold hover:text-gray-300">
                        &times;
                    </button>
                    <img :src="activeLightbox" class="max-h-[85vh] max-w-full rounded-2xl shadow-2xl object-contain border border-white/20">
                </div>
            </div>

        @endif

    </div>
</x-app-layout>
