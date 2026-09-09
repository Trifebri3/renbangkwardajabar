<x-app-layout>
    <div class="p-4 sm:p-6 lg:p-8 max-w-5xl mx-auto space-y-6"
         x-data="laporanFormHandler()">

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
                </div>
                <h1 class="text-xl sm:text-2xl font-black text-gray-900 mt-2 tracking-tight">
                    {{ $laporan ? 'Perbarui Laporan Realisasi' : 'Laporkan Pelaksanaan Kegiatan' }}
                </h1>
                <p class="text-xs text-gray-500 mt-1">
                    {{ $kegiatan->name }} (Program: {{ $kegiatan->program->name }})
                </p>
            </div>

            <div class="shrink-0 flex items-center space-x-2">
                @if($laporan)
                    <span class="px-3 py-1.5 rounded-xl bg-emerald-100 text-emerald-800 text-xs font-black border border-emerald-300">
                        Sudah Pernah Dilaporkan
                    </span>
                @else
                    <span class="px-3 py-1.5 rounded-xl bg-amber-100 text-amber-800 text-xs font-black border border-amber-300">
                        Pengisian Laporan Baru
                    </span>
                @endif
            </div>
        </div>

        @if($errors->any())
            <div class="p-4 bg-rose-50 border border-rose-300 rounded-2xl text-rose-900 text-xs font-bold space-y-1">
                <div class="text-sm font-black mb-1">Terdapat kesalahan pengisian formulir:</div>
                <ul class="list-disc list-inside space-y-0.5 font-semibold">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- ================= KARTU REFERENSI PERENCANAAN AWAL ================= -->
        <div class="bg-gray-900 text-white p-6 rounded-3xl shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-gray-800 pb-3">
                <div class="text-xs font-black uppercase tracking-wider text-gray-400">
                    Data Rujukan Perencanaan Awal (Sebagai Bahan Evaluasi)
                </div>
                <span class="text-[10px] px-2.5 py-0.5 rounded-full bg-white/10 text-gray-300 font-bold">
                    Target Awal
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
                <div class="p-3 bg-white/5 rounded-2xl border border-white/10">
                    <span class="text-gray-400 block text-[11px]">Jadwal Rencana:</span>
                    <span class="font-bold text-white text-sm mt-0.5 block">
                        {{ $kegiatan->bulan_pelaksanaan ?: 'Belum ditentukan' }}
                    </span>
                    @if($kegiatan->rencana_pelaksanaan)
                        <span class="text-[10px] text-gray-400 mt-0.5 block">{{ $kegiatan->rencana_pelaksanaan }}</span>
                    @endif
                </div>

                <div class="p-3 bg-white/5 rounded-2xl border border-white/10">
                    <span class="text-gray-400 block text-[11px]">Lokasi Rencana:</span>
                    <span class="font-bold text-white text-xs mt-0.5 block break-words">
                        {{ $kegiatan->tempat ?: 'Belum ditentukan' }}
                    </span>
                </div>

                <div class="p-3 bg-white/5 rounded-2xl border border-white/10">
                    <span class="text-gray-400 block text-[11px]">Anggaran Usulan / NPHD:</span>
                    <span class="font-black text-emerald-400 text-sm mt-0.5 block">
                        Rp {{ number_format($kegiatan->anggaran_usulan, 0, ',', '.') }}
                    </span>
                    <span class="text-[10px] text-gray-400 mt-0.5 block">
                        NPHD: Rp {{ number_format($kegiatan->anggaran_nphd, 0, ',', '.') }}
                    </span>
                </div>

                <div class="p-3 bg-white/5 rounded-2xl border border-white/10">
                    <span class="text-gray-400 block text-[11px]">Target Peserta Rencana:</span>
                    <span class="font-bold text-white text-sm mt-0.5 block">
                        {{ number_format($kegiatan->target_peserta) }} Orang
                    </span>
                    <span class="text-[10px] text-gray-400 mt-0.5 block">
                        {{ $kegiatan->outputs->count() }} Indikator Output
                    </span>
                </div>
            </div>
        </div>

        <!-- ================= FORMULIR PELAPORAN REALISASI ================= -->
        <form action="{{ route('monev.kegiatan.store', $kegiatan) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6"
              @submit="isSubmitting = true">
            @csrf

            <!-- SEKSI 1: REALISASI WAKTU & LOKASI AKTUAL -->
            <div class="bg-white p-6 rounded-3xl border border-gray-200 shadow-sm space-y-4">
                <div class="border-b border-gray-100 pb-3">
                    <h3 class="text-base font-black text-gray-900">1. Realisasi Waktu &amp; Tempat Pelaksanaan</h3>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Isi tanggal riil dan lokasi pelaksanaan aktual (jika waktu atau tempat berubah dari yang direncanakan).
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <label class="block font-bold text-gray-700 mb-1.5">Tanggal Mulai Aktual</label>
                        <input type="date" name="realisasi_tanggal_mulai"
                               value="{{ old('realisasi_tanggal_mulai', $laporan?->realisasi_tanggal_mulai?->format('Y-m-d')) }}"
                               class="w-full text-xs rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3 bg-white">
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 mb-1.5">Tanggal Selesai Aktual</label>
                        <input type="date" name="realisasi_tanggal_selesai"
                               value="{{ old('realisasi_tanggal_selesai', $laporan?->realisasi_tanggal_selesai?->format('Y-m-d')) }}"
                               class="w-full text-xs rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3 bg-white">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <label class="block font-bold text-gray-700 mb-1.5">
                            Keterangan Waktu Riil <span class="text-gray-400 font-normal">(Opsional)</span>
                        </label>
                        <input type="text" name="realisasi_waktu_deskripsi"
                               value="{{ old('realisasi_waktu_deskripsi', $laporan?->realisasi_waktu_deskripsi) }}"
                               placeholder="Contoh: Terlaksana 3 hari penuh, ada pergeseran 1 minggu dari jadwal rencana..."
                               class="w-full text-xs rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3 bg-white">
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 mb-1.5">
                            Tempat / Lokasi Aktual Ringkasan
                        </label>
                        <input type="text" name="realisasi_tempat"
                               value="{{ old('realisasi_tempat', $laporan?->realisasi_tempat ?? $kegiatan->tempat) }}"
                               placeholder="Contoh: Gedung Kwarda Jabar, Ruang Rapat Lt. 2..."
                               class="w-full text-xs rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3 bg-white">
                    </div>
                </div>

                @if($kegiatan->lokasis->count() > 1)
                    <!-- Multi-Titik Lokasi Evaluasi -->
                    <div class="mt-4 pt-4 border-t border-gray-100 space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-xs font-black text-gray-900">Realisasi per Titik Lokasi Kegiatan ({{ $kegiatan->lokasis->count() }} Titik)</span>
                                <p class="text-[11px] text-gray-500">Tentukan status pelaksanaan riil dan rincian tempat pada masing-masing titik.</p>
                            </div>
                            <span class="text-[10px] font-bold bg-blue-100 text-blue-900 px-2 py-0.5 rounded-full border border-blue-200">
                                Multi-Titik Terdeteksi
                            </span>
                        </div>

                        <div class="space-y-2.5">
                            @foreach($kegiatan->lokasis as $idx => $loc)
                                <div class="p-3.5 rounded-2xl bg-gray-50 border border-gray-200 space-y-2">
                                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                        <div class="flex items-center space-x-2">
                                            <span class="w-5 h-5 rounded-full bg-gray-900 text-white text-[10px] font-black flex items-center justify-center">
                                                {{ $idx + 1 }}
                                            </span>
                                            <span class="text-xs font-bold text-gray-900">
                                                {{ $loc->label_ringkas }}
                                            </span>
                                            @if($loc->is_primary)
                                                <span class="text-[9px] font-black uppercase bg-emerald-100 text-emerald-800 px-1.5 py-0.5 rounded">
                                                    Utama
                                                </span>
                                            @endif
                                        </div>

                                        <input type="hidden" name="lokasis[{{ $idx }}][id]" value="{{ $loc->id }}">

                                        <!-- Status Realisasi Titik -->
                                        <div class="flex items-center space-x-2">
                                            <label class="text-[11px] text-gray-600 font-bold shrink-0">Status:</label>
                                            <select name="lokasis[{{ $idx }}][status_realisasi]"
                                                    class="text-xs font-bold rounded-lg border-gray-300 py-1.5 px-2.5 bg-white text-gray-900 shadow-2xs">
                                                <option value="terlaksana" {{ old("lokasis.{$idx}.status_realisasi", $loc->status_realisasi) === 'terlaksana' ? 'selected' : '' }}>Terlaksana Sesuai Rencana</option>
                                                <option value="penyesuaian" {{ old("lokasis.{$idx}.status_realisasi", $loc->status_realisasi) === 'penyesuaian' ? 'selected' : '' }}>Terlaksana dengan Penyesuaian</option>
                                                <option value="tertunda" {{ old("lokasis.{$idx}.status_realisasi", $loc->status_realisasi) === 'tertunda' ? 'selected' : '' }}>Ditunda / Dijadwalkan Ulang</option>
                                                <option value="batal" {{ old("lokasis.{$idx}.status_realisasi", $loc->status_realisasi) === 'batal' ? 'selected' : '' }}>Batal / Tidak Terlaksana</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs pt-1">
                                        <div>
                                            <label class="block text-[10px] font-bold text-gray-600 mb-1">
                                                Tempat Riil di Titik Ini
                                            </label>
                                            <input type="text" name="lokasis[{{ $idx }}][realisasi_tempat]"
                                                   value="{{ old("lokasis.{$idx}.realisasi_tempat", $loc->realisasi_tempat ?: $loc->tempat) }}"
                                                   placeholder="Nama gedung / alamat aktual..."
                                                   class="w-full text-xs rounded-xl border-gray-300 py-2 px-3 bg-white shadow-2xs">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-gray-600 mb-1">
                                                Realisasi Peserta (Target: {{ number_format($loc->target_peserta) }})
                                            </label>
                                            <input type="number" min="0" name="lokasis[{{ $idx }}][realisasi_peserta]"
                                                   value="{{ old("lokasis.{$idx}.realisasi_peserta", $loc->realisasi_peserta) }}"
                                                   placeholder="0"
                                                   class="w-full text-xs rounded-xl border-gray-300 py-2 px-3 bg-white shadow-2xs">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-gray-600 mb-1">
                                                Catatan Lapangan (Opsional)
                                            </label>
                                            <input type="text" name="lokasis[{{ $idx }}][catatan]"
                                                   value="{{ old("lokasis.{$idx}.catatan", $loc->catatan) }}"
                                                   placeholder="Contoh: Peserta hadir antusias..."
                                                   class="w-full text-xs rounded-xl border-gray-300 py-2 px-3 bg-white shadow-2xs">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- SEKSI 2: REALISASI ANGGARAN & PESERTA -->
            <div class="bg-white p-6 rounded-3xl border border-gray-200 shadow-sm space-y-4">
                <div class="border-b border-gray-100 pb-3">
                    <h3 class="text-base font-black text-gray-900">2. Realisasi Penyerapan Anggaran &amp; Peserta</h3>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Catat dana yang terserap secara riil dan jumlah peserta yang hadir/mengikuti kegiatan.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <label class="block font-bold text-gray-800 text-sm mb-1.5">
                            Realisasi Penyerapan Anggaran (Rp) <span class="text-rose-600">*</span>
                        </label>
                        <input type="number" name="realisasi_anggaran" required min="0" step="1000"
                               x-model="realisasiAnggaran"
                               class="w-full text-sm font-black rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5 bg-white text-gray-900 shadow-xs">
                        <div class="flex items-center justify-between text-[11px] mt-1.5">
                            <span class="text-gray-500">Rencana Usulan: Rp {{ number_format($kegiatan->anggaran_usulan, 0, ',', '.') }}</span>
                            <span class="font-bold text-emerald-800" x-text="'Persentase Penyerapan: ' + getPenyerapanPercent() + '%'"></span>
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-gray-800 text-sm mb-1.5">
                            Realisasi Jumlah Peserta (Orang)
                        </label>
                        <input type="number" name="realisasi_peserta" min="0"
                               value="{{ old('realisasi_peserta', $laporan?->realisasi_peserta ?? $kegiatan->target_peserta) }}"
                               placeholder="Contoh: 145"
                               class="w-full text-sm font-bold rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5 bg-white">
                        <div class="text-[11px] text-gray-500 mt-1.5">
                            Target Perencanaan: {{ number_format($kegiatan->target_peserta) }} Orang.
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <label class="block font-bold text-gray-700 mb-1.5">
                            Sumber Pendanaan Riil
                        </label>
                        <input type="text" name="sumber_anggaran_realisasi"
                               value="{{ old('sumber_anggaran_realisasi', $laporan?->sumber_anggaran_realisasi ?? 'Dana NPHD Pemprov Jabar') }}"
                               placeholder="Contoh: NPHD Pemprov Jabar, Kontribusi Peserta, Sponsor..."
                               class="w-full text-xs rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3 bg-white">
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 mb-1.5">
                            Penjelasan / Catatan Efisiensi Anggaran
                        </label>
                        <input type="text" name="penjelasan_anggaran"
                               value="{{ old('penjelasan_anggaran', $laporan?->penjelasan_anggaran) }}"
                               placeholder="Contoh: Efisiensi biaya konsumsi dan sewa gedung sebesar Rp 3.500.000..."
                               class="w-full text-xs rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3 bg-white">
                    </div>
                </div>
            </div>

            <!-- SEKSI 3: REALISASI TARGET CAPAIAN / OUTPUT -->
            @if($kegiatan->outputs->isNotEmpty())
                <div class="bg-white p-6 rounded-3xl border border-gray-200 shadow-sm space-y-4">
                    <div class="border-b border-gray-100 pb-3">
                        <h3 class="text-base font-black text-gray-900">3. Ketercapaian Indikator Target Output</h3>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Bandingkan target yang direncanakan dengan capaian fisik riil di lapangan.
                        </p>
                    </div>

                    <div class="space-y-4">
                        @foreach($kegiatan->outputs as $idx => $out)
                            @php
                                $prevOutputVal = null;
                                if ($laporan && is_array($laporan->realisasi_output)) {
                                    foreach ($laporan->realisasi_output as $item) {
                                        if (isset($item['id']) && (int) $item['id'] === $out->id) {
                                            $prevOutputVal = $item;
                                            break;
                                        }
                                    }
                                }
                            @endphp
                            <div class="p-4 rounded-2xl bg-gray-50 border border-gray-200 space-y-3">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                                    <div class="font-black text-gray-900 text-xs">
                                        <span class="inline-block w-5 h-5 rounded-full bg-gray-200 text-center leading-5 text-[10px] font-bold mr-1.5">
                                            {{ $idx + 1 }}
                                        </span>
                                        {{ $out->indikator }}
                                    </div>
                                    <div class="text-xs font-bold text-gray-600 shrink-0">
                                        Target Rencana: <span class="text-gray-900">{{ (float) $out->target }} {{ $out->satuan }}</span>
                                    </div>
                                </div>

                                <input type="hidden" name="outputs[{{ $idx }}][id]" value="{{ $out->id }}">

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                    <div>
                                        <label class="block font-semibold text-gray-700 mb-1">
                                            Capaian Riil ({{ $out->satuan }})
                                        </label>
                                        <input type="number" step="any" min="0" name="outputs[{{ $idx }}][realisasi]"
                                               value="{{ old('outputs.'.$idx.'.realisasi', $prevOutputVal['realisasi'] ?? $out->target) }}"
                                               placeholder="Contoh: {{ $out->target }}"
                                               class="w-full text-xs font-bold rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2 px-3 bg-white">
                                    </div>

                                    <div>
                                        <label class="block font-semibold text-gray-700 mb-1">
                                            Keterangan Capaian / Bukti Fisik
                                        </label>
                                        <input type="text" name="outputs[{{ $idx }}][keterangan]"
                                               value="{{ old('outputs.'.$idx.'.keterangan', $prevOutputVal['keterangan'] ?? '') }}"
                                               placeholder="Contoh: Sesuai target, piagam/sertifikat telah diterbitkan..."
                                               class="w-full text-xs rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2 px-3 bg-white">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- SEKSI 4: EVALUASI NARATIF, KENDALA, & SOLUSI -->
            <div class="bg-white p-6 rounded-3xl border border-gray-200 shadow-sm space-y-4">
                <div class="border-b border-gray-100 pb-3">
                    <h3 class="text-base font-black text-gray-900">4. Ringkasan Pelaksanaan &amp; Evaluasi</h3>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Uraikan hasil yang dicapai, kendala yang dihadapi, serta solusi atau rekomendasi perbaikan untuk masa mendatang.
                    </p>
                </div>

                <div class="space-y-4 text-xs">
                    <div>
                        <label class="block font-bold text-gray-800 mb-1.5">
                            Ringkasan Pelaksanaan &amp; Hasil Kegiatan
                        </label>
                        <textarea name="deskripsi_hasil" rows="3"
                                  placeholder="Uraikan jalannya kegiatan secara umum, antusiasme peserta, dan output positif yang dihasilkan..."
                                  class="w-full text-xs rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5">{{ old('deskripsi_hasil', $laporan?->deskripsi_hasil) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-gray-800 mb-1.5">
                                Kendala / Hambatan yang Dialami
                            </label>
                            <textarea name="kendala_hambatan" rows="3"
                                      placeholder="Contoh: Cuaca hujan lebat di hari kedua, kendala teknis audio, keterlambatan kehadiran utusan..."
                                      class="w-full text-xs rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5">{{ old('kendala_hambatan', $laporan?->kendala_hambatan) }}</textarea>
                        </div>

                        <div>
                            <label class="block font-bold text-gray-800 mb-1.5">
                                Solusi &amp; Rekomendasi Tindak Lanjut
                            </label>
                            <textarea name="solusi_tindak_lanjut" rows="3"
                                      placeholder="Contoh: Penambahan tenda darurat, evaluasi SOP komunikasi kwarcab, perlunya persiapan genset..."
                                      class="w-full text-xs rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5">{{ old('solusi_tindak_lanjut', $laporan?->solusi_tindak_lanjut) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SEKSI 5: DOKUMENTASI FOTO (AUTO COMPRESS & SCALING + INSTANT PREVIEW) -->
            <div class="bg-white p-6 rounded-3xl border border-gray-200 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-gray-100 pb-3">
                    <div>
                        <h3 class="text-base font-black text-gray-900">5. Dokumentasi Foto Kegiatan (Multi-Upload)</h3>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Bisa upload banyak foto sekaligus. Foto otomatis dikompresi &amp; di-resize di browser agar cepat dan hemat penyimpanan.
                        </p>
                    </div>
                    <span class="text-[11px] font-bold px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-300 self-start sm:self-auto">
                        Auto-Compress &amp; Scaling
                    </span>
                </div>

                <!-- Foto yang sudah tersimpan sebelumnya -->
                @if($laporan && $laporan->photos->isNotEmpty())
                    <div>
                        <div class="text-xs font-bold text-gray-700 mb-2">Foto Dokumentasi Tersimpan:</div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-3">
                            @foreach($laporan->photos as $p)
                                <div class="relative group rounded-xl overflow-hidden border border-gray-200 bg-gray-100 aspect-square">
                                    <img src="{{ $p->url }}" alt="Dokumentasi" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center space-x-2">
                                        <a href="{{ $p->url }}" target="_blank" class="p-1.5 bg-white text-gray-900 rounded-lg text-xs font-bold shadow-xs">
                                            Lihat
                                        </a>
                                        <button type="button" @click="deleteExistingPhoto({{ $p->id }})" class="p-1.5 bg-rose-600 text-white rounded-lg text-xs font-bold shadow-xs">
                                            Hapus
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Upload Area Drag & Drop dengan Kompresi Otomatis -->
                <div class="border-2 border-dashed border-gray-300 hover:border-gray-900 transition rounded-2xl p-6 text-center cursor-pointer bg-gray-50/60 hover:bg-gray-50"
                     @click="$refs.photoInput.click()"
                     @dragover.prevent=""
                     @drop.prevent="handleFileDrop($event)">
                    <input type="file" x-ref="photoInput" multiple accept="image/jpeg,image/png,image/jpg,image/webp"
                           class="hidden" @change="processPhotos($event)">

                    <svg class="mx-auto h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <div class="mt-2 text-xs font-bold text-gray-800">
                        Klik untuk memilih foto atau seret foto ke sini
                    </div>
                    <p class="text-[11px] text-gray-500 mt-1">
                        Format: JPG, JPEG, PNG, WEBP. Ukuran besar akan otomatis di-compress ke resolusi optimal (Maksimal 1600px).
                    </p>
                </div>

                <!-- Processing Spinner -->
                <div x-show="isCompressing" class="p-3 bg-blue-50 border border-blue-200 rounded-xl flex items-center space-x-3 text-blue-900 text-xs font-semibold">
                    <svg class="animate-spin h-4 w-4 text-blue-700" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span x-text="'Sedang mengompresi & meresize ' + compressingCount + ' foto...'"></span>
                </div>

                <!-- Preview Grid Foto Baru Terkompresi -->
                <template x-if="compressedPhotos.length > 0">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-black text-gray-800" x-text="compressedPhotos.length + ' Foto Baru Siap Diunggah:'"></span>
                            <button type="button" @click="compressedPhotos = []" class="text-xs font-bold text-rose-600 hover:underline">
                                Hapus Semua Foto Baru
                            </button>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-3">
                            <template x-for="(p, index) in compressedPhotos" :key="index">
                                <div class="relative group rounded-xl overflow-hidden border border-gray-200 bg-gray-100 aspect-square shadow-xs">
                                    <img :src="p.data" class="w-full h-full object-cover">
                                    <div class="absolute bottom-0 inset-x-0 bg-black/60 text-white text-[9px] px-1.5 py-0.5 truncate text-center" x-text="p.sizeLabel"></div>
                                    <button type="button" @click="removePhoto(index)"
                                            class="absolute top-1 right-1 w-6 h-6 rounded-full bg-rose-600 hover:bg-rose-700 text-white flex items-center justify-center text-xs font-bold shadow-sm transition">
                                        &times;
                                    </button>
                                </div>
                            </template>
                        </div>

                        <!-- Hidden inputs to submit base64 data -->
                        <template x-for="(p, index) in compressedPhotos" :key="'hidden-' + index">
                            <input type="hidden" name="compressed_photos[]" :value="p.data">
                        </template>
                    </div>
                </template>
            </div>

            <!-- SEKSI 6: DOKUMEN LPJ / BERKAS LAPORAN RESMI (OPSIONAL) -->
            <div class="bg-white p-6 rounded-3xl border border-gray-200 shadow-sm space-y-4">
                <div class="border-b border-gray-100 pb-3">
                    <h3 class="text-base font-black text-gray-900">6. Dokumen Berkas LPJ / Laporan Lengkap (Opsional)</h3>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Lampirkan dokumen resmi LPJ, laporan pertanggungjawaban kegiatan, atau nota dinas jika ada.
                    </p>
                </div>

                @if($laporan && $laporan->hasLaporanFile())
                    <div class="p-3 bg-emerald-50 border border-emerald-300 rounded-2xl flex items-center justify-between text-xs">
                        <div class="truncate text-emerald-950 font-bold">
                            Berkas LPJ Aktif: <span class="text-gray-900">{{ $laporan->laporan_original_name }}</span>
                        </div>
                        <div class="flex items-center space-x-3 shrink-0 ml-3">
                            <a href="{{ route('monev.laporan.download', $laporan) }}" class="text-blue-700 hover:underline font-bold">
                                Unduh
                            </a>
                            <label class="inline-flex items-center text-rose-700 font-bold cursor-pointer">
                                <input type="checkbox" name="delete_laporan_file" value="1" class="rounded border-gray-300 text-gray-900 mr-1.5 focus:ring-0">
                                Hapus
                            </label>
                        </div>
                    </div>
                @endif

                <div class="text-xs text-gray-500">
                    Format berkas: PDF, DOC, DOCX, XLS, XLSX (Maksimal 10MB).
                </div>
                <input type="file" name="laporan_file" accept=".pdf,.doc,.docx,.xls,.xlsx"
                       class="block w-full text-xs text-gray-700 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-gray-900 file:text-white hover:file:bg-black file:cursor-pointer border border-gray-300 rounded-2xl p-2 bg-white">
            </div>

            <!-- ================= TOMBOL SIMPAN LAPORAN ================= -->
            <div class="flex items-center justify-between bg-white p-6 rounded-3xl border border-gray-200 shadow-sm">
                <a href="{{ route('monev.index') }}"
                   class="px-6 py-3 rounded-xl text-xs font-bold text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition">
                    Batal
                </a>

                <button type="submit"
                        :disabled="isSubmitting || isCompressing"
                        class="px-8 py-3 bg-gray-900 hover:bg-gray-800 disabled:bg-gray-400 text-white font-black text-sm rounded-xl transition shadow-md flex items-center space-x-2">
                    <span x-show="!isSubmitting">Simpan Laporan Kegiatan</span>
                    <span x-show="isSubmitting" class="flex items-center space-x-1.5" style="display: none;">
                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Menyimpan Laporan...</span>
                    </span>
                </button>
            </div>
        </form>

    </div>

    <!-- Script Alpine.js untuk Kompresi Foto di Sisi Klien -->
    <script>
        function laporanFormHandler() {
            return {
                anggaranUsulan: {{ (float) $kegiatan->anggaran_usulan }},
                realisasiAnggaran: {{ (float) ($laporan?->realisasi_anggaran ?? $kegiatan->anggaran_usulan) }},
                compressedPhotos: [],
                isCompressing: false,
                compressingCount: 0,
                isSubmitting: false,

                getPenyerapanPercent() {
                    if (this.anggaranUsulan <= 0) return 0;
                    return Math.round((this.realisasiAnggaran / this.anggaranUsulan) * 100);
                },

                handleFileDrop(e) {
                    const files = e.dataTransfer.files;
                    if (files && files.length > 0) {
                        this.processFileList(files);
                    }
                },

                processPhotos(e) {
                    const files = e.target.files;
                    if (files && files.length > 0) {
                        this.processFileList(files);
                    }
                },

                processFileList(files) {
                    const imageFiles = Array.from(files).filter(f => f.type.startsWith('image/'));
                    if (imageFiles.length === 0) return;

                    this.isCompressing = true;
                    this.compressingCount = imageFiles.length;

                    const promises = imageFiles.map(file => this.compressAndScaleImage(file));

                    Promise.all(promises).then(results => {
                        results.forEach(res => {
                            if (res) this.compressedPhotos.push(res);
                        });
                        this.isCompressing = false;
                        this.compressingCount = 0;
                    }).catch(err => {
                        console.error('Compression error:', err);
                        this.isCompressing = false;
                    });
                },

                compressAndScaleImage(file) {
                    return new Promise((resolve) => {
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            const img = new Image();
                            img.onload = () => {
                                const canvas = document.createElement('canvas');
                                const ctx = canvas.getContext('2d');

                                // Scaling max 1600px
                                const maxDim = 1600;
                                let width = img.width;
                                let height = img.height;

                                if (width > maxDim || height > maxDim) {
                                    if (width > height) {
                                        height = Math.round((height * maxDim) / width);
                                        width = maxDim;
                                    } else {
                                        width = Math.round((width * maxDim) / height);
                                        height = maxDim;
                                    }
                                }

                                canvas.width = width;
                                canvas.height = height;
                                ctx.drawImage(img, 0, 0, width, height);

                                // Compress to JPEG 82% quality
                                const dataUrl = canvas.toDataURL('image/jpeg', 0.82);

                                // Hitung perkiraan ukuran terkompresi
                                const byteLength = Math.round((dataUrl.length * 3) / 4);
                                const sizeKb = Math.round(byteLength / 1024);

                                resolve({
                                    data: dataUrl,
                                    sizeLabel: sizeKb + ' KB'
                                });
                            };
                            img.src = e.target.result;
                        };
                        reader.readAsDataURL(file);
                    });
                },

                removePhoto(index) {
                    this.compressedPhotos.splice(index, 1);
                },

                deleteExistingPhoto(photoId) {
                    if (!confirm('Apakah Anda yakin ingin menghapus foto dokumentasi ini?')) return;

                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '{{ url('monev/photo') }}/' + photoId;

                    const csrf = document.createElement('input');
                    csrf.type = 'hidden';
                    csrf.name = '_token';
                    csrf.value = '{{ csrf_token() }}';
                    form.appendChild(csrf);

                    const method = document.createElement('input');
                    method.type = 'hidden';
                    method.name = '_method';
                    method.value = 'DELETE';
                    form.appendChild(method);

                    document.body.appendChild(form);
                    form.submit();
                }
            };
        }
    </script>
</x-app-layout>
