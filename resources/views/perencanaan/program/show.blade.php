<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-2 text-xs text-gray-500 mb-1">
                    <a href="{{ route('perencanaan.dashboard') }}" class="hover:underline">Perencanaan</a>
                    <span>/</span>
                    <a href="{{ route('perencanaan.program.index') }}" class="hover:underline">Program Kerja</a>
                    <span>/</span>
                    <span class="text-gray-900 font-semibold truncate max-w-xs">{{ $program->name }}</span>
                </div>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-900 leading-tight">
                    {{ $program->name }}
                </h1>
                <p class="text-xs text-gray-600 mt-1">
                    <strong>{{ $program->bidang->name }}</strong> &bull; Periode: {{ $program->planningPeriod->name }}
                    @if($program->person_in_charge)
                        &bull; Penanggung Jawab: <strong>{{ $program->person_in_charge }}</strong>
                    @endif
                </p>
            </div>

            <div class="flex items-center space-x-2">
                <a href="{{ route('perencanaan.program.index') }}"
                   class="px-3.5 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-xs font-semibold rounded-lg transition">
                    &larr; Kembali ke Daftar
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6" x-data="{
        showModalKegiatan: false,
        showModalImportKegiatan: false,
        showModalEditProgram: false,
        showModalOutput: false,
        showModalOutcome: false,
        activeKegiatanId: null,
        activeKegiatanName: '',
        activeOutputId: null,
        outputFormData: {
            indikator: '',
            target: '',
            satuan: '',
            keterangan: ''
        },
        editKegiatanData: {
            id: '',
            name: '',
            bulan_pelaksanaan: '',
            rencana_pelaksanaan: '',
            tempat: '',
            kabupaten_id: '',
            kabupaten_nama: '',
            kecamatan_id: '',
            kecamatan_nama: '',
            kelurahan_id: '',
            kelurahan_nama: '',
            detail_lokasi: '',
            is_situasional: false,
            target_peserta: 0,
            anggaran_usulan: 0,
            anggaran_nphd: 0,
            keterangan_anggaran: '',
            tor_original_name: '',
            lokasis: []
        },
        kabupatenList: [],
        kecamatanList: [],
        kelurahanList: [],
        loadingKecamatan: false,
        loadingKelurahan: false,
        lokasiMode: 'wilayah',

        initWilayah() {
            if (this.kabupatenList.length === 0) {
                fetch('{{ route('perencanaan.wilayah.kabupaten') }}')
                    .then(res => res.json())
                    .then(data => {
                        this.kabupatenList = data;
                    })
                    .catch(err => console.error('Gagal memuat kabupaten:', err));
            }
        },

        addLokasiRow() {
            this.editKegiatanData.lokasis.push({
                id: null,
                kabupaten_id: '',
                kabupaten_nama: '',
                kecamatan_id: '',
                kecamatan_nama: '',
                detail_lokasi: '',
                target_peserta: '',
                is_primary: false
            });
            this.updateTempatString();
        },

        removeLokasiRow(index) {
            if (this.editKegiatanData.lokasis.length > 1) {
                this.editKegiatanData.lokasis.splice(index, 1);
                if (!this.editKegiatanData.lokasis.some(l => l.is_primary)) {
                    this.editKegiatanData.lokasis[0].is_primary = true;
                }
                this.updateTempatString();
            }
        },

        onLokasiKabupatenChange(index) {
            const loc = this.editKegiatanData.lokasis[index];
            const found = this.kabupatenList.find(k => k.id === loc.kabupaten_id);
            loc.kabupaten_nama = found ? found.nama : '';
            this.updateTempatString();
        },

        onKabupatenChange() {
            const kab = this.kabupatenList.find(k => k.id === this.editKegiatanData.kabupaten_id);
            this.editKegiatanData.kabupaten_nama = kab ? kab.nama : '';

            this.editKegiatanData.kecamatan_id = '';
            this.editKegiatanData.kecamatan_nama = '';
            this.editKegiatanData.kelurahan_id = '';
            this.editKegiatanData.kelurahan_nama = '';
            this.kecamatanList = [];
            this.kelurahanList = [];

            if (this.editKegiatanData.kabupaten_id) {
                this.loadingKecamatan = true;
                fetch('{{ url('perencanaan/wilayah/kecamatan') }}/' + this.editKegiatanData.kabupaten_id)
                    .then(res => res.json())
                    .then(data => {
                        this.kecamatanList = data;
                        this.loadingKecamatan = false;
                    })
                    .catch(() => { this.loadingKecamatan = false; });
            }
            this.updateTempatString();
        },

        onKecamatanChange() {
            const kec = this.kecamatanList.find(k => k.id === this.editKegiatanData.kecamatan_id);
            this.editKegiatanData.kecamatan_nama = kec ? kec.nama : '';

            this.editKegiatanData.kelurahan_id = '';
            this.editKegiatanData.kelurahan_nama = '';
            this.kelurahanList = [];

            if (this.editKegiatanData.kecamatan_id) {
                this.loadingKelurahan = true;
                fetch('{{ url('perencanaan/wilayah/kelurahan') }}/' + this.editKegiatanData.kecamatan_id)
                    .then(res => res.json())
                    .then(data => {
                        this.kelurahanList = data;
                        this.loadingKelurahan = false;
                    })
                    .catch(() => { this.loadingKelurahan = false; });
            }
            this.updateTempatString();
        },

        onKelurahanChange() {
            const kel = this.kelurahanList.find(k => k.id === this.editKegiatanData.kelurahan_id);
            this.editKegiatanData.kelurahan_nama = kel ? kel.nama : '';
            this.updateTempatString();
        },

        updateTempatString() {
            if (this.lokasiMode === 'wilayah') {
                const parts = [];
                if (this.editKegiatanData.lokasis && this.editKegiatanData.lokasis.length > 0) {
                    this.editKegiatanData.lokasis.forEach(loc => {
                        const kab = loc.kabupaten_nama || '';
                        const venue = loc.detail_lokasi ? loc.detail_lokasi.trim() : '';
                        if (kab && venue) {
                            parts.push(kab + ' (' + venue + ')');
                        } else if (kab) {
                            parts.push(kab);
                        } else if (venue) {
                            parts.push(venue);
                        }
                    });

                    const prim = this.editKegiatanData.lokasis.find(l => l.is_primary) || this.editKegiatanData.lokasis[0];
                    if (prim) {
                        this.editKegiatanData.kabupaten_id = prim.kabupaten_id;
                        this.editKegiatanData.kabupaten_nama = prim.kabupaten_nama;
                        this.editKegiatanData.detail_lokasi = prim.detail_lokasi;
                    }
                }
                this.editKegiatanData.tempat = parts.join('; ');
            }
        },

        openEditKegiatan(keg) {
            this.initWilayah();
            this.editKegiatanData = Object.assign({}, keg);
            this.editKegiatanData.is_situasional = Boolean(keg.is_situasional);
            if (this.editKegiatanData.is_situasional) {
                this.editKegiatanData.anggaran_nphd = 0;
            }

            if (keg.lokasis && keg.lokasis.length > 0) {
                this.editKegiatanData.lokasis = keg.lokasis.map(l => ({
                    id: l.id,
                    kabupaten_id: l.kabupaten_id || '',
                    kabupaten_nama: l.kabupaten_nama || '',
                    kecamatan_id: l.kecamatan_id || '',
                    kecamatan_nama: l.kecamatan_nama || '',
                    detail_lokasi: l.detail_lokasi || '',
                    target_peserta: l.target_peserta || '',
                    is_primary: Boolean(l.is_primary)
                }));
            } else {
                this.editKegiatanData.lokasis = [
                    {
                        id: null,
                        kabupaten_id: keg.kabupaten_id || '',
                        kabupaten_nama: keg.kabupaten_nama || '',
                        kecamatan_id: keg.kecamatan_id || '',
                        kecamatan_nama: keg.kecamatan_nama || '',
                        detail_lokasi: keg.detail_lokasi || '',
                        target_peserta: keg.target_peserta || '',
                        is_primary: true
                    }
                ];
            }

            this.editKegiatanData.kabupaten_id = keg.kabupaten_id || (this.editKegiatanData.lokasis[0] ? this.editKegiatanData.lokasis[0].kabupaten_id : '');
            this.editKegiatanData.kabupaten_nama = keg.kabupaten_nama || (this.editKegiatanData.lokasis[0] ? this.editKegiatanData.lokasis[0].kabupaten_nama : '');
            this.editKegiatanData.detail_lokasi = keg.detail_lokasi || (this.editKegiatanData.lokasis[0] ? this.editKegiatanData.lokasis[0].detail_lokasi : '');

            if (this.editKegiatanData.lokasis.some(l => l.kabupaten_id)) {
                this.lokasiMode = 'wilayah';
            } else if (keg.tempat) {
                this.lokasiMode = 'manual';
            } else {
                this.lokasiMode = 'wilayah';
            }

            this.activeKegiatanId = keg.slug || keg.id;
            this.showModalKegiatan = true;
        },

        openCreateKegiatan() {
            this.initWilayah();
            this.editKegiatanData = {
                id: '',
                name: '',
                bulan_pelaksanaan: '',
                rencana_pelaksanaan: '',
                tempat: '',
                kabupaten_id: '',
                kabupaten_nama: '',
                kecamatan_id: '',
                kecamatan_nama: '',
                kelurahan_id: '',
                kelurahan_nama: '',
                detail_lokasi: '',
                is_situasional: false,
                target_peserta: '',
                anggaran_usulan: '',
                anggaran_nphd: '',
                keterangan_anggaran: '',
                tor_original_name: '',
                lokasis: [
                    {
                        id: null,
                        kabupaten_id: '',
                        kabupaten_nama: '',
                        detail_lokasi: '',
                        target_peserta: '',
                        is_primary: true
                    }
                ]
            };
            this.lokasiMode = 'wilayah';
            this.kecamatanList = [];
            this.kelurahanList = [];
            this.activeKegiatanId = null;
            this.showModalKegiatan = true;
        },
        openOutputModal(kegId, kegName) {
            this.activeKegiatanId = kegId;
            this.activeKegiatanName = kegName;
            this.activeOutputId = null;
            this.outputFormData = {
                indikator: '',
                target: '',
                satuan: '',
                keterangan: ''
            };
            this.showModalOutput = true;
        },
        openEditOutput(kegId, kegName, out) {
            this.activeKegiatanId = kegId;
            this.activeKegiatanName = kegName;
            this.activeOutputId = out.id;
            this.outputFormData = {
                indikator: out.indikator,
                target: parseFloat(out.target),
                satuan: out.satuan,
                keterangan: out.keterangan || ''
            };
            this.showModalOutput = true;
        },
        openOutcomeModal(kegId, kegName) {
            this.activeKegiatanId = kegId;
            this.activeKegiatanName = kegName;
            this.showModalOutcome = true;
        }
    }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Flash Alert -->
            @if(session('success'))
                <div class="p-4 rounded-xl bg-gray-100 border border-gray-300 text-gray-900 text-xs font-semibold flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                    <button type="button" @click="$el.parentElement.remove()" class="text-gray-500 hover:text-gray-900 font-bold ml-4">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs font-semibold flex items-center justify-between">
                    <span>{{ session('error') }}</span>
                    <button type="button" @click="$el.parentElement.remove()" class="text-red-500 hover:text-red-900 font-bold ml-4">&times;</button>
                </div>
            @endif

            <!-- KOTAK 1: RINGKASAN ANGGARAN PROGRAM -->
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-gray-100 pb-3 mb-4">
                    <div>
                        <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider">
                            Ringkasan Anggaran Program
                        </h2>
                        <p class="text-xs text-gray-500">
                            Total perhitungan dari seluruh rincian kegiatan di bawah ini
                        </p>
                    </div>
                    @can('perencanaan.program.edit')
                        <button type="button" @click="showModalEditProgram = true"
                                class="text-xs font-semibold px-3 py-1.5 rounded-lg border border-gray-300 hover:bg-gray-50 text-gray-700 transition">
                            Ubah Identitas Program
                        </button>
                    @endcan
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <!-- Total Usulan -->
                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                        <div class="text-xs font-medium text-gray-600">Total Kebutuhan Usulan</div>
                        <div class="text-xl font-extrabold text-gray-900 mt-1">
                            Rp {{ number_format($program->total_usulan, 0, ',', '.') }}
                        </div>
                        <div class="text-[11px] text-gray-500 mt-0.5">Diusulkan oleh {{ $program->bidang->name }}</div>
                    </div>

                    <!-- Plafon NPHD -->
                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                        <div class="text-xs font-medium text-gray-600">Bantuan Hibah (NPHD)</div>
                        <div class="text-xl font-extrabold text-gray-900 mt-1">
                            Rp {{ number_format($program->total_nphd, 0, ',', '.') }}
                        </div>
                        <div class="text-[11px] text-gray-500 mt-0.5">Alokasi anggaran NPHD</div>
                    </div>

                    <!-- Selisih Anggaran -->
                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                        <div class="text-xs font-medium text-gray-600">Selisih Anggaran (Swadaya / Sponsor)</div>
                        <div class="text-xl font-extrabold text-gray-900 mt-1">
                            Rp {{ number_format($program->total_selisih, 0, ',', '.') }}
                        </div>
                        <div class="text-[11px] text-gray-500 mt-0.5">Usulan dikurangi alokasi NPHD</div>
                    </div>
                </div>

                @if($program->description)
                    <div class="mt-4 pt-3 border-t border-gray-100 text-xs text-gray-700 leading-relaxed">
                        <span class="font-semibold text-gray-900">Latar Belakang & Tujuan:</span> {{ $program->description }}
                    </div>
                @endif

                <!-- Dokumen TOR / Proposal Program (Opsional) -->
                <div class="mt-4 pt-4 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-gray-50 p-3.5 rounded-lg border border-gray-200">
                    <div class="flex items-start sm:items-center space-x-3">
                        <div class="w-8 h-8 rounded-lg bg-gray-200 text-gray-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="text-xs font-bold text-gray-900">Dokumen TOR / Proposal Program:</span>
                                @if($program->hasTor())
                                    <span class="inline-block px-2 py-0.5 text-[10px] font-bold rounded bg-gray-900 text-white">Terlampir</span>
                                @else
                                    <span class="inline-block px-2 py-0.5 text-[10px] font-medium rounded bg-gray-200 text-gray-600">Opsional (Belum Diunggah)</span>
                                @endif
                            </div>
                            <div class="text-xs text-gray-600 mt-0.5">
                                @if($program->hasTor())
                                    {{ $program->tor_original_name }}
                                @else
                                    Anda dapat melampirkan berkas kerangka acuan kerja atau proposal program (PDF/Word/Excel) jika tersedia.
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 shrink-0">
                        @if($program->hasTor())
                            <a href="{{ route('perencanaan.program.tor.download', $program) }}"
                               class="inline-flex items-center px-3 py-1.5 text-xs font-bold text-gray-900 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 transition shadow-sm">
                                <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                                Unduh Berkas
                            </a>
                        @endif
                        @can('perencanaan.program.edit')
                            <button type="button" @click="showModalEditProgram = true"
                                    class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 transition">
                                {{ $program->hasTor() ? 'Ubah / Ganti Berkas' : '+ Unggah Berkas' }}
                            </button>
                        @endcan
                    </div>
                </div>
            </div>

            <!-- KOTAK 2: DAFTAR RINCIAN KEGIATAN -->
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-gray-200 pb-4 mb-5">
                    <div>
                        <h2 class="text-base font-bold text-gray-900">
                            Daftar Rincian Kegiatan ({{ $program->kegiatans->count() }} Kegiatan)
                        </h2>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Tambahkan satu per satu kegiatan yang direncanakan di bawah program ini.
                        </p>
                    </div>

                    @php
                        $canManagePeriod = auth()->user()->hasRole(['superadmin', 'admin_perencanaan', 'pimpinan']);
                        $isSubmissionOpen = $program->planningPeriod ? $program->planningPeriod->isSubmissionOpen() : true;
                    @endphp

                    <div class="flex flex-wrap items-center gap-2">
                        <!-- Unduh Template Kegiatan Excel -->
                        <a href="{{ route('perencanaan.kegiatan.template') }}"
                           class="inline-flex items-center px-3 py-2 bg-white hover:bg-gray-50 text-gray-700 text-xs font-bold rounded-lg border border-gray-300 transition shadow-xs">
                            <svg class="w-3.5 h-3.5 mr-1.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            Template Excel
                        </a>

                        <!-- Export Excel Kegiatan -->
                        <a href="{{ route('perencanaan.kegiatan.export-excel', ['program_id' => $program->id]) }}"
                           class="inline-flex items-center px-3 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-lg transition shadow-xs">
                            <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Export Excel
                        </a>

                        <!-- Import Excel Kegiatan -->
                        @can('perencanaan.kegiatan.create')
                            <button type="button"
                                    @click="showModalImportKegiatan = true"
                                    class="inline-flex items-center px-3 py-2 bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold rounded-lg transition shadow-xs">
                                <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l4-4m0 0l4 4m-4-4v12" />
                                </svg>
                                Import Excel
                            </button>
                        @endcan

                        @can('perencanaan.kegiatan.create')
                            @if($isSubmissionOpen || $canManagePeriod)
                                <button type="button" @click="openCreateKegiatan()"
                                        class="inline-flex items-center justify-center px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white text-xs font-bold rounded-lg transition shadow-sm">
                                    <span class="text-base leading-none mr-1.5">+</span> Tambah Kegiatan Baru
                                </button>
                            @else
                                <span class="inline-flex items-center px-3 py-1.5 bg-rose-100 text-rose-800 text-xs font-bold rounded-lg border border-rose-200">
                                    Jendela Pengajuan Ditutup
                                </span>
                            @endif
                        @endcan
                    </div>
                </div>

                @if($isNphdPhaseActive ?? false)
                    @php
                        $pendingKegiatans = $program->kegiatans->filter(fn($k) => $k->needsNphdUpdate());
                        $completedKegiatans = $program->kegiatans->filter(fn($k) => $k->isNphdUpdated());
                    @endphp
                    @if($pendingKegiatans->isNotEmpty())
                        <div class="mb-5 p-4 rounded-xl border-2 border-amber-400 bg-amber-50 text-amber-950 shadow-sm">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded text-xs font-black bg-amber-500 text-white uppercase tracking-wider shadow-sm">
                                            Fase Fiksasi NPHD Aktif
                                        </span>
                                        <span class="text-xs font-bold text-amber-900">
                                            {{ $pendingKegiatans->count() }} dari {{ $program->kegiatans->count() }} Kegiatan Memerlukan Fiksasi Anggaran NPHD
                                        </span>
                                    </div>
                                    <p class="text-xs text-amber-800 mt-1">
                                        Periode perencanaan mewajibkan pengisian nominal bantuan NPHD resmi. Silakan perbarui nilai NPHD pada kegiatan yang ditandai di bawah.
                                    </p>
                                </div>
                                <div class="shrink-0">
                                    <span class="inline-flex items-center px-3 py-1 rounded-lg bg-amber-200 text-amber-900 text-xs font-bold">
                                        Progres: {{ $completedKegiatans->count() }} / {{ $program->kegiatans->count() }} Terfiksasi
                                    </span>
                                </div>
                            </div>

                            <div class="mt-3 pt-3 border-t border-amber-200">
                                <div class="text-[11px] font-bold text-amber-900 uppercase tracking-wider mb-2">
                                    Kegiatan yang Memerlukan Update:
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($pendingKegiatans as $pkeg)
                                        @can('perencanaan.kegiatan.edit')
                                            <button type="button"
                                                    @click="openEditKegiatan({{ json_encode($pkeg) }})"
                                                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold transition shadow-sm">
                                                <span>{{ $pkeg->name }}</span>
                                                <span class="text-[10px] bg-amber-700 px-1.5 py-0.5 rounded text-white uppercase font-black">Isi NPHD</span>
                                            </button>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded bg-amber-200 text-amber-900 text-xs font-bold">
                                                {{ $pkeg->name }}
                                            </span>
                                        @endcan
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="mb-5 p-4 rounded-xl border-2 border-emerald-400 bg-emerald-50 text-emerald-950 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 shadow-sm">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-black text-sm shrink-0">
                                    OK
                                </div>
                                <div>
                                    <h4 class="text-xs font-black uppercase text-emerald-900 tracking-wider">Fiksasi NPHD Selesai</h4>
                                    <p class="text-xs text-emerald-800 mt-0.5">
                                        Semua rincian kegiatan pada program ini telah memiliki nominal NPHD terfiksasi atau berkategori situasional.
                                    </p>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 bg-emerald-600 text-white text-xs font-black rounded-lg uppercase tracking-wider shrink-0">
                                Lengkap (100%)
                            </span>
                        </div>
                    @endif
                @endif

                @if($program->kegiatans->isEmpty())
                    <!-- State Kosong: Ramah & Jelas (Tanpa Emotikon) -->
                    <div class="text-center py-12 px-4 border-2 border-dashed border-gray-200 rounded-xl">
                        <div class="w-12 h-12 rounded-full bg-gray-100 text-gray-500 mx-auto flex items-center justify-center mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-sm font-bold text-gray-900">Belum Ada Rincian Kegiatan</h3>
                        <p class="text-xs text-gray-500 max-w-md mx-auto mt-1 mb-4">
                            Silakan klik tombol di bawah untuk memasukkan kegiatan pertama Anda (Nama kegiatan, waktu, lokasi, dan anggarannya).
                        </p>
                        @can('perencanaan.kegiatan.create')
                            @if($isSubmissionOpen || $canManagePeriod)
                                <button type="button" @click="openCreateKegiatan()"
                                        class="inline-flex items-center px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white text-xs font-semibold rounded-lg transition">
                                    + Tambah Kegiatan Pertama
                                </button>
                            @endif
                        @endcan
                    </div>
                @else
                    <!-- Daftar Kegiatan: Format Kartu Formulir yang Bersih & Mudah Dibaca -->
                    <div class="space-y-5">
                        @foreach($program->kegiatans as $index => $keg)
                            <div class="border border-gray-200 rounded-xl overflow-hidden hover:border-gray-300 transition">
                                <!-- Baris Judul Kegiatan & Aksi -->
                                <div class="bg-gray-50 px-4 py-3 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                    <div class="flex items-center space-x-3">
                                        <span class="w-6 h-6 rounded-full bg-gray-800 text-white text-xs font-bold flex items-center justify-center shrink-0">
                                            {{ $index + 1 }}
                                        </span>
                                        <div class="flex items-center flex-wrap gap-2">
                                            <h3 class="text-sm font-bold text-gray-900">
                                                {{ $keg->name }}
                                            </h3>
                                            @if($keg->is_situasional)
                                                <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-bold rounded bg-gray-900 text-white tracking-wide uppercase">
                                                    Situasional / Kondisional
                                                </span>
                                                <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-semibold rounded bg-gray-200 text-gray-800">
                                                    Bebas NPHD
                                                </span>
                                            @elseif($keg->isNphdUpdated())
                                                <span class="inline-flex items-center px-2.5 py-0.5 text-[11px] font-black rounded-md bg-emerald-600 text-white tracking-wide shadow-sm">
                                                    NPHD Terfiksasi: Rp {{ number_format($keg->anggaran_nphd, 0, ',', '.') }}
                                                </span>
                                            @elseif($isNphdPhaseActive ?? false)
                                                <span class="inline-flex items-center px-2.5 py-0.5 text-[11px] font-black rounded-md bg-amber-500 text-white tracking-wide">
                                                    Wajib Update NPHD
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        @if($keg->hasTor())
                                            <a href="{{ route('perencanaan.kegiatan.tor.download', $keg) }}"
                                               class="inline-flex items-center px-2 py-1 text-xs font-semibold text-gray-800 bg-white border border-gray-300 hover:bg-gray-100 rounded transition"
                                               title="{{ $keg->tor_original_name }}">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                                </svg>
                                                Unduh TOR
                                            </a>
                                        @endif
                                        @can('perencanaan.kegiatan.edit')
                                            @if(($isNphdPhaseActive ?? false) && $keg->needsNphdUpdate())
                                                <button type="button"
                                                        @click="openEditKegiatan({{ json_encode($keg) }})"
                                                        class="px-3 py-1 text-xs font-black text-white bg-amber-500 hover:bg-amber-600 rounded-md transition shadow-sm">
                                                    Isi NPHD Sekarang
                                                </button>
                                            @endif
                                            <button type="button"
                                                    @click="openEditKegiatan({{ json_encode($keg) }})"
                                                    class="px-2.5 py-1 text-xs font-semibold text-gray-700 bg-white border border-gray-300 hover:bg-gray-100 rounded transition">
                                                Ubah Kegiatan
                                            </button>
                                        @endcan
                                        @can('perencanaan.kegiatan.delete')
                                            <form method="POST" action="{{ route('perencanaan.kegiatan.destroy', $keg) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kegiatan ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2 py-1 text-xs text-gray-500 hover:text-red-700 transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </div>

                                <!-- Rincian Kegiatan -->
                                <div class="p-4 space-y-4 text-xs">
                                    <!-- Detail Pelaksanaan & Anggaran -->
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 bg-white p-3 rounded-lg border border-gray-100">
                                        <div>
                                            <span class="text-gray-500 block text-[11px]">Waktu Pelaksanaan</span>
                                            <span class="font-bold text-gray-900 mt-0.5 block">
                                                @if($keg->is_situasional && ! $keg->bulan_pelaksanaan && ! $keg->rencana_pelaksanaan)
                                                    Situasional (Kondisional)
                                                @else
                                                    {{ $keg->bulan_pelaksanaan ?: ($keg->rencana_pelaksanaan ?: ($keg->is_situasional ? 'Situasional' : '-')) }}
                                                @endif
                                            </span>
                                            @if($keg->is_situasional)
                                                <span class="text-[10px] text-gray-500 block mt-0.5">Menyesuaikan kondisi</span>
                                            @endif
                                        </div>
                                        <div>
                                            <span class="text-gray-500 block text-[11px]">Tempat / Lokasi</span>
                                            @if($keg->lokasis->count() > 1)
                                                <div class="mt-1 space-y-1">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-black bg-blue-100 text-blue-900 border border-blue-200">
                                                        Multi-Lokasi ({{ $keg->lokasis->count() }} Titik)
                                                    </span>
                                                    <div class="flex flex-wrap gap-1 mt-0.5">
                                                        @foreach($keg->lokasis as $loc)
                                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-gray-100 text-gray-800 border border-gray-200">
                                                                {{ $loc->label_ringkas }}
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @else
                                                <span class="font-bold text-gray-900 mt-0.5 block">
                                                    {{ $keg->tempat ?: '-' }}
                                                </span>
                                            @endif
                                        </div>
                                        <div>
                                            <span class="text-gray-500 block text-[11px]">Perkiraan Peserta</span>
                                            <span class="font-bold text-gray-900 mt-0.5 block">
                                                {{ $keg->target_peserta ? number_format($keg->target_peserta, 0, ',', '.') . ' Orang' : '-' }}
                                            </span>
                                        </div>
                                        <div>
                                            <span class="text-gray-500 block text-[11px]">{{ $keg->is_situasional ? 'Anggaran' : 'Anggaran Usulan' }}</span>
                                            <span class="font-bold text-gray-900 mt-0.5 block">
                                                Rp {{ number_format($keg->anggaran_usulan, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>

                                    @if(! $keg->is_situasional)
                                        <!-- Anggaran NPHD & Selisih -->
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs p-3 rounded-lg border {{ $keg->isNphdUpdated() ? 'bg-emerald-50/60 border-emerald-200' : 'bg-amber-50/60 border-amber-300' }}">
                                            <div>
                                                <span class="text-gray-600 font-medium">Bantuan NPHD:</span>
                                                @if($keg->anggaran_nphd > 0)
                                                    <span class="font-black text-emerald-800 ml-1">
                                                        Rp {{ number_format($keg->anggaran_nphd, 0, ',', '.') }}
                                                    </span>
                                                @else
                                                    <span class="font-bold text-amber-800 ml-1">
                                                        Belum Terisi (Rp 0)
                                                    </span>
                                                @endif
                                            </div>
                                            <div>
                                                <span class="text-gray-600 font-medium">Selisih (Swadaya/Sponsor):</span>
                                                <span class="font-bold text-gray-900 ml-1">
                                                    Rp {{ number_format($keg->selisih, 0, ',', '.') }}
                                                </span>
                                            </div>
                                            @if($keg->keterangan_anggaran)
                                                <div class="sm:col-span-2 text-[11px] text-gray-500">
                                                    <span class="font-semibold text-gray-700">Catatan Anggaran:</span> {{ $keg->keterangan_anggaran }}
                                                </div>
                                            @endif
                                        </div>
                                    @elseif($keg->keterangan_anggaran)
                                        <div class="text-xs bg-gray-50/60 p-3 rounded-lg border border-gray-100 text-[11px] text-gray-500">
                                            <span class="font-semibold text-gray-700">Catatan Anggaran:</span> {{ $keg->keterangan_anggaran }}
                                        </div>
                                    @endif

                                    <!-- Indikator Output & Outcome (Hasil yang Diharapkan) -->
                                    <div class="pt-4 border-t border-gray-200">
                                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4 bg-gray-50/90 p-4 rounded-xl border border-gray-200">
                                            <div>
                                                <div class="font-bold text-gray-900 text-sm flex items-center gap-2.5">
                                                    <span>Target Capaian & Output Kegiatan</span>
                                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-200 text-gray-800">
                                                        {{ $keg->outputs->count() }} Target
                                                    </span>
                                                </div>
                                                <p class="text-xs text-gray-500 mt-1">
                                                    Indikator keluaran dan target keberhasilan yang akan dicapai pada kegiatan ini.
                                                </p>
                                            </div>
                                            @can('perencanaan.kegiatan.edit')
                                                <button type="button"
                                                        @click="openOutputModal('{{ $keg->slug }}', '{{ addslashes($keg->name) }}')"
                                                        class="inline-flex items-center justify-center px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white font-bold text-xs sm:text-sm rounded-xl transition shadow-sm self-start sm:self-auto shrink-0">
                                                    <span class="mr-1.5 leading-none font-bold text-base">+</span> Tambah Target Capaian
                                                </button>
                                            @endcan
                                        </div>

                                        @if($keg->outputs->isEmpty() && $keg->outcomes->isEmpty())
                                            <div class="p-6 rounded-xl bg-gray-50/60 border border-dashed border-gray-300 text-center">
                                                <p class="text-sm text-gray-600 font-medium">Belum ada target capaian yang dicatat.</p>
                                                @can('perencanaan.kegiatan.edit')
                                                    <button type="button"
                                                            @click="openOutputModal('{{ $keg->slug }}', '{{ addslashes($keg->name) }}')"
                                                            class="mt-3 inline-flex items-center px-4 py-2 text-xs sm:text-sm font-bold text-gray-800 bg-white border border-gray-300 hover:bg-gray-100 rounded-xl transition shadow-sm">
                                                        + Tambah Target Capaian Sekarang
                                                    </button>
                                                @endcan
                                            </div>
                                        @else
                                            <div class="space-y-2.5">
                                                @foreach($keg->outputs as $out)
                                                    <div class="p-4 rounded-xl bg-white border border-gray-200 hover:border-gray-400 transition flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 shadow-sm">
                                                        <div class="space-y-1.5">
                                                            <div class="flex items-center flex-wrap gap-2.5">
                                                                <span class="font-bold text-gray-900 text-sm">{{ $out->indikator }}</span>
                                                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-gray-100 text-gray-900 border border-gray-300">
                                                                    Target: {{ rtrim(rtrim(number_format($out->target, 2, ',', '.'), '0'), ',') }} {{ $out->satuan }}
                                                                </span>
                                                            </div>
                                                            @if($out->keterangan)
                                                                <div class="text-xs text-gray-600">
                                                                    <span class="font-semibold text-gray-700">Catatan:</span> {{ $out->keterangan }}
                                                                </div>
                                                            @endif
                                                        </div>

                                                        <div class="flex items-center space-x-2 shrink-0 self-end sm:self-auto">
                                                            @can('perencanaan.kegiatan.edit')
                                                                <button type="button"
                                                                        @click="openEditOutput('{{ $keg->slug }}', '{{ addslashes($keg->name) }}', {{ json_encode($out) }})"
                                                                        class="px-3.5 py-1.5 text-xs font-bold text-gray-800 bg-white border border-gray-300 hover:bg-gray-100 rounded-lg shadow-sm transition">
                                                                    Ubah
                                                                </button>
                                                            @endcan
                                                            @can('perencanaan.kegiatan.delete')
                                                                <form method="POST" action="{{ route('perencanaan.output.destroy', $out) }}" class="inline" onsubmit="return confirm('Hapus target capaian ini?');">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="px-3.5 py-1.5 text-xs font-bold text-red-600 hover:text-red-700 bg-white hover:bg-red-50 border border-red-200 rounded-lg shadow-sm transition">
                                                                        Hapus
                                                                    </button>
                                                                </form>
                                                            @endcan
                                                        </div>
                                                    </div>
                                                @endforeach

                                                @foreach($keg->outcomes as $outcome)
                                                    <div class="p-4 rounded-xl bg-white border border-gray-200 hover:border-gray-400 transition flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 shadow-sm">
                                                        <div class="space-y-1.5">
                                                            <div class="flex items-center flex-wrap gap-2.5">
                                                                <span class="font-bold text-gray-900 text-sm">Dampak/Outcome: {{ $outcome->indikator }}</span>
                                                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-gray-100 text-gray-900 border border-gray-300">
                                                                    Target: {{ rtrim(rtrim(number_format($outcome->target, 2, ',', '.'), '0'), ',') }} {{ $outcome->satuan }}
                                                                </span>
                                                            </div>
                                                        </div>

                                                        <div class="flex items-center space-x-2 shrink-0 self-end sm:self-auto">
                                                            @can('perencanaan.kegiatan.delete')
                                                                <form method="POST" action="{{ route('perencanaan.outcome.destroy', $outcome) }}" class="inline" onsubmit="return confirm('Hapus dampak/outcome ini?');">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="px-3.5 py-1.5 text-xs font-bold text-red-600 hover:text-red-700 bg-white hover:bg-red-50 border border-red-200 rounded-lg shadow-sm transition">
                                                                        Hapus
                                                                    </button>
                                                                </form>
                                                            @endcan
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

        @if(auth()->user()->can('perencanaan.kegiatan.create') || auth()->user()->can('perencanaan.kegiatan.edit'))
        <!-- ================= MODAL: TAMBAH / UBAH KEGIATAN ================= -->
        <div x-show="showModalKegiatan"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-3 sm:p-6 bg-gray-900/60 backdrop-blur-sm"
             style="display: none;">
            <div @click.outside="showModalKegiatan = false"
                 class="bg-white rounded-3xl max-w-3xl w-full shadow-2xl border border-gray-200 flex flex-col max-h-[90vh] sm:max-h-[88vh] my-auto overflow-hidden">

                <!-- Modal Header (Pinned / Sticky) -->
                <div class="flex items-center justify-between border-b border-gray-200 p-5 sm:px-7 bg-white shrink-0 rounded-t-3xl">
                    <div>
                        <h3 class="text-lg sm:text-xl font-black text-gray-900" x-text="activeKegiatanId ? 'Ubah Rincian Kegiatan' : 'Tambah Kegiatan Baru'"></h3>
                        <p class="text-xs text-gray-500 mt-0.5">Lengkapi rincian pelaksanaan, anggaran, dan lokasi kegiatan di bawah ini.</p>
                    </div>
                    <button type="button" @click="showModalKegiatan = false" class="text-gray-400 hover:text-gray-900 font-bold text-2xl p-1 leading-none rounded-lg hover:bg-gray-100 transition">&times;</button>
                </div>

                <!-- Form & Scrollable Body -->
                <form :action="activeKegiatanId ? '{{ url('perencanaan/kegiatan') }}/' + activeKegiatanId : '{{ route('perencanaan.kegiatan.store', $program) }}'"
                      method="POST" enctype="multipart/form-data"
                      class="flex flex-col flex-1 min-h-0 overflow-hidden">
                    @csrf
                    <template x-if="activeKegiatanId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <!-- Scrollable Content Area -->
                    <div class="flex-1 min-h-0 overflow-y-auto p-5 sm:p-7 space-y-5 text-sm overscroll-contain focus:outline-none custom-scrollbar">
                        <div>
                            <label class="block font-bold text-gray-800 text-sm mb-1.5">
                                Nama Kegiatan <span class="text-gray-900">*</span>
                            </label>
                            <input type="text" name="name" x-model="editKegiatanData.name" required
                                   placeholder="Contoh: Rapat Koordinasi Wilayah, Lomba Tingkat Daerah..."
                                   class="w-full text-sm rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5">
                        </div>

                        <!-- Opsi Situasional & Kondisional -->
                        <div class="p-4 sm:p-5 bg-gray-50/90 border border-gray-200 rounded-xl">
                            <label class="flex items-start space-x-3 cursor-pointer">
                                <input type="checkbox" name="is_situasional" value="1"
                                       x-model="editKegiatanData.is_situasional"
                                       @change="if (editKegiatanData.is_situasional) { editKegiatanData.anggaran_nphd = 0; if (!editKegiatanData.bulan_pelaksanaan) { editKegiatanData.bulan_pelaksanaan = 'Kondisional / Sewaktu-waktu'; } }"
                                       class="mt-1 w-4 h-4 rounded text-gray-900 border-gray-300 focus:ring-0">
                                <div>
                                    <span class="font-bold text-gray-900 text-sm">Tandai sebagai Kegiatan Situasional / Kondisional</span>
                                    <p class="text-xs text-gray-600 mt-1 leading-relaxed">
                                        Centang jika kegiatan ini tidak memiliki tanggal/bulan pasti dan dilaksanakan sewaktu-waktu sesuai kebutuhan lapangan (misal: tanggap bencana, penugasan khusus kwartir, apel darurat/insidental).
                                    </p>
                                </div>
                            </label>
                        </div>

                        <!-- ================= WAKTU & BULAN PELAKSANAAN (PILIHAN STANDAR) ================= -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-bold text-gray-800 text-sm mb-1.5">
                                    Bulan Pelaksanaan <span class="text-gray-900">*</span>
                                    <span x-show="editKegiatanData.is_situasional" class="text-gray-500 font-normal">(Opsional)</span>
                                </label>
                                <select name="bulan_pelaksanaan" x-model="editKegiatanData.bulan_pelaksanaan"
                                        class="w-full text-sm font-bold rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5 bg-white text-gray-900 shadow-sm">
                                    <option value="">-- Pilih Bulan Pelaksanaan --</option>
                                    <option value="Januari">Januari</option>
                                    <option value="Februari">Februari</option>
                                    <option value="Maret">Maret</option>
                                    <option value="April">April</option>
                                    <option value="Mei">Mei</option>
                                    <option value="Juni">Juni</option>
                                    <option value="Juli">Juli</option>
                                    <option value="Agustus">Agustus</option>
                                    <option value="September">September</option>
                                    <option value="Oktober">Oktober</option>
                                    <option value="November">November</option>
                                    <option value="Desember">Desember</option>
                                    <option value="Kondisional / Sewaktu-waktu">Kondisional / Sewaktu-waktu</option>
                                </select>
                                <p class="text-[11px] text-gray-500 mt-1">
                                    Pilihan baku bulan agar seragam dan otomatis terdata pada grafik analitik.
                                </p>
                            </div>

                            <div>
                                <label class="block font-bold text-gray-800 text-sm mb-1.5">
                                    Rincian Tanggal / Jadwal
                                    <span class="text-gray-400 font-normal">(Opsional)</span>
                                </label>
                                <input type="text" name="rencana_pelaksanaan" x-model="editKegiatanData.rencana_pelaksanaan"
                                       placeholder="Contoh: 14-17 Agustus, Minggu ke-3..."
                                       class="w-full text-sm rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5 bg-white shadow-sm">
                                <p class="text-[11px] text-gray-500 mt-1">
                                    Tanggal rinci pelaksanaan (bisa dikosongkan jika belum pasti).
                                </p>
                            </div>
                        </div>

                        <!-- ================= PEMILIH WILAYAH LOKASI KEGIATAN JAWA BARAT ================= -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-gray-50/90 border border-gray-200 space-y-3.5">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                <div>
                                    <label class="block font-black text-gray-900 text-sm">
                                        Lokasi &amp; Wilayah Kegiatan
                                    </label>
                                    <p class="text-[11px] text-gray-500 mt-0.5">
                                        Pilih wilayah di Jawa Barat. Bisa hanya Kabupaten/Kota saja, atau lengkap hingga Kecamatan dan Kelurahan/Desa.
                                    </p>
                                </div>
                                <div class="inline-flex rounded-xl p-1 bg-gray-200/80 text-xs font-bold shrink-0 self-start sm:self-auto">
                                    <button type="button" @click="lokasiMode = 'wilayah'; updateTempatString()"
                                            class="px-3 py-1 rounded-lg transition"
                                            :class="lokasiMode === 'wilayah' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900'">
                                        Wilayah Jawa Barat
                                    </button>
                                    <button type="button" @click="lokasiMode = 'manual'"
                                            class="px-3 py-1 rounded-lg transition"
                                            :class="lokasiMode === 'manual' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900'">
                                        Input Manual / Bebas
                                    </button>
                                </div>
                            </div>

                            <!-- Mode 1: Pemilih Multi-Titik Wilayah Jawa Barat -->
                            <div x-show="lokasiMode === 'wilayah'" class="space-y-3 pt-1">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-gray-700">Daftar Titik Lokasi Pelaksanaan</span>
                                    <button type="button" @click="addLokasiRow()"
                                            class="inline-flex items-center px-2.5 py-1 text-xs font-bold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-300 rounded-lg transition shadow-2xs">
                                        + Tambah Titik Lokasi
                                    </button>
                                </div>

                                <div class="space-y-3">
                                    <template x-for="(loc, idx) in editKegiatanData.lokasis" :key="idx">
                                        <div class="p-3.5 rounded-2xl bg-gray-50 border border-gray-200 shadow-2xs space-y-2.5 relative">
                                            <!-- Header Baris Titik -->
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center space-x-2">
                                                    <span class="w-5 h-5 rounded-full bg-gray-900 text-white text-[10px] font-black flex items-center justify-center" x-text="idx + 1"></span>
                                                    <span class="text-xs font-black text-gray-900" x-text="'Titik Lokasi ' + (idx + 1)"></span>
                                                    <span x-show="idx === 0" class="text-[9px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-full border border-emerald-300">
                                                        Titik Utama
                                                    </span>
                                                </div>
                                                <button type="button" x-show="editKegiatanData.lokasis.length > 1" @click="removeLokasiRow(idx)"
                                                        class="text-[11px] font-bold text-rose-600 hover:text-rose-800 transition">
                                                    Hapus Titik
                                                </button>
                                            </div>

                                            <!-- Hidden Inputs per baris -->
                                            <input type="hidden" :name="'lokasis[' + idx + '][id]'" x-model="loc.id">
                                            <input type="hidden" :name="'lokasis[' + idx + '][kabupaten_nama]'" x-model="loc.kabupaten_nama">
                                            <input type="hidden" :name="'lokasis[' + idx + '][is_primary]'" :value="idx === 0 ? '1' : '0'">

                                            <!-- Grid Kabupaten & Detail Tempat -->
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                                <div>
                                                    <label class="block text-[11px] font-bold text-gray-700 mb-1">
                                                        Kabupaten / Kota Jawa Barat
                                                    </label>
                                                    <select :name="'lokasis[' + idx + '][kabupaten_id]'"
                                                            x-model="loc.kabupaten_id"
                                                            @change="onLokasiKabupatenChange(idx)"
                                                            class="w-full text-xs font-bold rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2 px-3 bg-white text-gray-900 shadow-sm">
                                                        <option value="">-- Pilih Kabupaten / Kota --</option>
                                                        <template x-for="kab in kabupatenList" :key="kab.id">
                                                            <option :value="kab.id" x-text="kab.nama" :selected="loc.kabupaten_id === kab.id"></option>
                                                        </template>
                                                    </select>
                                                </div>

                                                <div>
                                                    <label class="block text-[11px] font-bold text-gray-700 mb-1">
                                                        Nama Gedung / Buper / Tempat Spesifik
                                                    </label>
                                                    <input type="text"
                                                           :name="'lokasis[' + idx + '][detail_lokasi]'"
                                                           x-model="loc.detail_lokasi"
                                                           @input="updateTempatString()"
                                                           placeholder="Contoh: Gedung Kwarda, Buper Cikole..."
                                                           class="w-full text-xs rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2 px-3 bg-white shadow-2xs">
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>

                                <!-- Tombol Tambah Titik Bawah -->
                                <button type="button" @click="addLokasiRow()"
                                        class="w-full py-2 px-3 rounded-xl border-2 border-dashed border-gray-300 hover:border-gray-400 bg-white hover:bg-gray-50 text-gray-700 text-xs font-bold transition flex items-center justify-center space-x-1">
                                    <span>+ Tambah Titik Lokasi Baru (Bisa Multi-Kabupaten / Multi-Venue)</span>
                                </button>

                                <!-- Format Lokasi Tersimpan (Live Preview & Hidden Input Tempat) -->
                                <div class="p-3 rounded-xl bg-white border border-gray-200 shadow-2xs">
                                    <div class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Format Alamat / Seluruh Titik Tersimpan:</div>
                                    <div class="text-xs font-black text-gray-900 mt-1 break-words"
                                         x-text="editKegiatanData.tempat || '(Pilih minimal Kabupaten/Kota di atas)'"></div>
                                    <!-- Hidden backward compatibility inputs -->
                                    <input type="hidden" name="tempat" x-model="editKegiatanData.tempat">
                                    <input type="hidden" name="kabupaten_id" x-model="editKegiatanData.kabupaten_id">
                                    <input type="hidden" name="kabupaten_nama" x-model="editKegiatanData.kabupaten_nama">
                                    <input type="hidden" name="detail_lokasi" x-model="editKegiatanData.detail_lokasi">
                                </div>
                            </div>

                            <!-- Mode 2: Input Manual / Luar Wilayah -->
                            <div x-show="lokasiMode === 'manual'" class="pt-1">
                                <label class="block text-xs font-bold text-gray-700 mb-1">
                                    Ketik Bebas Nama Tempat / Lokasi
                                </label>
                                <input type="text" name="tempat" x-model="editKegiatanData.tempat"
                                       placeholder="Contoh: Daring via Zoom Meeting, Cibubur Jakarta Timur, Aula Kwarda Jabar..."
                                       class="w-full text-sm rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5 bg-white">
                                <p class="text-[11px] text-gray-500 mt-1">
                                    Gunakan opsi ini jika kegiatan dilaksanakan secara daring (online) atau di lokasi khusus.
                                </p>
                            </div>
                        </div>

                        <div class="grid gap-4" :class="editKegiatanData.is_situasional ? 'grid-cols-1 sm:grid-cols-2' : 'grid-cols-1 sm:grid-cols-3'">
                            <div>
                                <label class="block font-bold text-gray-800 text-sm mb-1.5">
                                    Target Peserta (Orang)
                                </label>
                                <input type="number" name="target_peserta" x-model="editKegiatanData.target_peserta" min="0"
                                       placeholder="Contoh: 150"
                                       class="w-full text-sm rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5">
                            </div>

                            <div>
                                <label class="block font-bold text-gray-800 text-sm mb-1.5">
                                    <span x-text="editKegiatanData.is_situasional ? 'Anggaran (Rp)' : 'Anggaran Usulan (Rp)'"></span> <span class="text-gray-900">*</span>
                                </label>
                                <input type="number" name="anggaran_usulan" x-model="editKegiatanData.anggaran_usulan" required min="0" step="1000"
                                       placeholder="Contoh: 25000000"
                                       class="w-full text-sm rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5">
                            </div>

                            <div x-show="!editKegiatanData.is_situasional">
                                <label class="block font-bold text-gray-800 text-sm mb-1.5">
                                    Bantuan NPHD (Rp)
                                    @if($isNphdPhaseActive ?? false)
                                        <span class="text-xs text-amber-700 font-bold ml-1">(Fase Fiksasi Aktif)</span>
                                    @endif
                                </label>
                                <input type="number" name="anggaran_nphd"
                                       :value="editKegiatanData.is_situasional ? 0 : editKegiatanData.anggaran_nphd"
                                       @input="editKegiatanData.anggaran_nphd = $event.target.value"
                                       min="0" step="1000"
                                       placeholder="Contoh: 20000000"
                                       class="w-full text-sm rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5 @if($isNphdPhaseActive ?? false) ring-2 ring-amber-400 bg-amber-50/20 @endif">
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-gray-800 text-sm mb-1.5">
                                Keterangan Sumber Anggaran
                            </label>
                            <textarea name="keterangan_anggaran" x-model="editKegiatanData.keterangan_anggaran" rows="3"
                                      placeholder="Contoh: Sisa selisih dipenuhi dari kontribusi peserta atau sponsor..."
                                      class="w-full text-sm rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5"></textarea>
                        </div>

                        <div class="pt-3 border-t border-gray-200">
                            <label class="block font-bold text-gray-800 text-sm mb-1.5">
                                Dokumen TOR / Proposal Kegiatan (Opsional)
                            </label>
                            <template x-if="activeKegiatanId && editKegiatanData.tor_original_name">
                                <div class="mb-3 p-3 bg-gray-50 border border-gray-200 rounded-xl flex items-center justify-between">
                                    <div class="truncate text-xs text-gray-800">
                                        Berkas aktif saat ini: <span class="font-bold" x-text="editKegiatanData.tor_original_name"></span>
                                    </div>
                                    <label class="inline-flex items-center text-xs text-red-700 font-semibold cursor-pointer ml-3">
                                        <input type="checkbox" name="delete_tor" value="1" class="rounded border-gray-300 text-gray-900 focus:ring-0 mr-1.5">
                                        Hapus Berkas
                                    </label>
                                </div>
                            </template>
                            <div class="text-xs text-gray-500 mb-2">
                                Format berkas: PDF, DOC, DOCX, XLS, XLSX (Maksimal 10MB). Boleh dikosongkan jika belum ada.
                            </div>
                            <input type="file" name="tor_file" accept=".pdf,.doc,.docx,.xls,.xlsx"
                                   class="block w-full text-sm text-gray-700 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-gray-900 file:text-white hover:file:bg-black file:cursor-pointer border border-gray-300 rounded-xl p-2 bg-white">
                        </div>
                    </div>

                    <!-- Modal Footer (Sticky / Fixed at bottom of modal) -->
                    <div class="flex items-center justify-end space-x-3 p-4 sm:px-7 border-t border-gray-200 bg-gray-50/90 rounded-b-3xl shrink-0">
                        <button type="button" @click="showModalKegiatan = false"
                                class="px-5 py-2.5 text-sm font-semibold text-gray-600 hover:text-gray-900 hover:bg-gray-200 rounded-xl transition">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-6 py-2.5 bg-gray-900 hover:bg-gray-800 text-white font-bold rounded-xl text-sm transition shadow-sm">
                            Simpan Kegiatan
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif

        @can('perencanaan.program.edit')
        <!-- ================= MODAL: UBAH IDENTITAS PROGRAM ================= -->
        <div x-show="showModalEditProgram"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-3 sm:p-6 bg-gray-900/60 backdrop-blur-sm"
             style="display: none;">
            <div @click.outside="showModalEditProgram = false"
                 class="bg-white rounded-3xl max-w-2xl w-full shadow-2xl border border-gray-200 flex flex-col max-h-[90vh] sm:max-h-[88vh] my-auto overflow-hidden">
                <div class="flex items-center justify-between border-b border-gray-200 p-5 sm:px-7 bg-white shrink-0 rounded-t-3xl">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Ubah Identitas Program Kerja</h3>
                        <p class="text-xs text-gray-500 mt-1">Perbarui judul, penanggung jawab, atau berkas TOR/Proposal program.</p>
                    </div>
                    <button type="button" @click="showModalEditProgram = false" class="text-gray-400 hover:text-gray-900 font-bold text-2xl p-1 leading-none rounded-lg hover:bg-gray-100 transition">&times;</button>
                </div>

                <form action="{{ route('perencanaan.program.update', $program) }}" method="POST" enctype="multipart/form-data"
                      class="flex flex-col flex-1 min-h-0 overflow-hidden">
                    @csrf
                    @method('PUT')

                    <div class="flex-1 min-h-0 overflow-y-auto p-5 sm:p-7 space-y-5 text-sm overscroll-contain focus:outline-none custom-scrollbar">
                        <div>
                            <label class="block font-bold text-gray-800 text-sm mb-1.5">
                                Nama Program Kerja <span class="text-gray-900">*</span>
                            </label>
                            <input type="text" name="name" value="{{ $program->name }}" required
                                   class="w-full text-sm rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5">
                        </div>

                        <div>
                            <label class="block font-bold text-gray-800 text-sm mb-1.5">
                                Penanggung Jawab / PIC Bidang
                            </label>
                            <input type="text" name="person_in_charge" value="{{ $program->person_in_charge }}"
                                   placeholder="Nama penanggung jawab..."
                                   class="w-full text-sm rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5">
                        </div>

                        <div>
                            <label class="block font-bold text-gray-800 text-sm mb-1.5">
                                Latar Belakang & Keterangan
                            </label>
                            <textarea name="description" rows="4"
                                      class="w-full text-sm rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5">{{ $program->description }}</textarea>
                        </div>

                        <div class="pt-3 border-t border-gray-200">
                            <label class="block font-bold text-gray-800 text-sm mb-1.5">
                                Dokumen TOR / Proposal Program (Opsional)
                            </label>
                            @if($program->hasTor())
                                <div class="mb-3 p-3 bg-gray-50 border border-gray-200 rounded-xl flex items-center justify-between">
                                    <div class="truncate text-xs text-gray-800 font-medium">
                                        Berkas aktif: <span class="font-bold">{{ $program->tor_original_name }}</span>
                                    </div>
                                    <label class="inline-flex items-center text-xs text-red-700 font-semibold cursor-pointer ml-3">
                                        <input type="checkbox" name="delete_tor" value="1" class="rounded border-gray-300 text-gray-900 focus:ring-0 mr-1.5">
                                        Hapus Berkas
                                    </label>
                                </div>
                            @endif
                            <div class="text-xs text-gray-500 mb-2">
                                {{ $program->hasTor() ? 'Pilih berkas baru jika ingin mengganti berkas yang sudah ada:' : 'Format: PDF, DOC, DOCX, XLS, atau XLSX (Maksimal 10MB).' }}
                            </div>
                            <input type="file" name="tor_file" accept=".pdf,.doc,.docx,.xls,.xlsx"
                                   class="block w-full text-sm text-gray-700 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-gray-900 file:text-white hover:file:bg-black file:cursor-pointer border border-gray-300 rounded-xl p-2 bg-white">
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-3 p-4 sm:px-7 border-t border-gray-200 bg-gray-50/90 rounded-b-3xl shrink-0">
                        <button type="button" @click="showModalEditProgram = false"
                                class="px-5 py-2.5 text-sm font-semibold text-gray-600 hover:text-gray-900 hover:bg-gray-200 rounded-xl transition">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-6 py-2.5 bg-gray-900 hover:bg-gray-800 text-white font-bold rounded-xl text-sm transition shadow-sm">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endcan

        @can('perencanaan.kegiatan.edit')
        <!-- ================= MODAL: TAMBAH / UBAH TARGET CAPAIAN (OUTPUT) ================= -->
        <div x-show="showModalOutput"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-3 sm:p-6 bg-gray-900/60 backdrop-blur-sm"
             style="display: none;">
            <div @click.outside="showModalOutput = false"
                 class="bg-white rounded-3xl max-w-xl w-full shadow-2xl border border-gray-200 flex flex-col max-h-[90vh] sm:max-h-[88vh] my-auto overflow-hidden">
                <div class="flex items-center justify-between border-b border-gray-200 p-5 sm:px-7 bg-white shrink-0 rounded-t-3xl">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900" x-text="activeOutputId ? 'Ubah Target Capaian' : 'Tambah Target Capaian'"></h3>
                        <p class="text-xs text-gray-500 mt-1 font-medium" x-text="'Kegiatan: ' + activeKegiatanName"></p>
                    </div>
                    <button type="button" @click="showModalOutput = false" class="text-gray-400 hover:text-gray-900 font-bold text-2xl p-1 leading-none rounded-lg hover:bg-gray-100 transition">&times;</button>
                </div>

                <form :action="activeOutputId ? '{{ url('perencanaan/output') }}/' + activeOutputId : '{{ url('perencanaan/kegiatan') }}/' + activeKegiatanId + '/output'"
                      method="POST"
                      class="flex flex-col flex-1 min-h-0 overflow-hidden">
                    @csrf
                    <template x-if="activeOutputId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="flex-1 min-h-0 overflow-y-auto p-5 sm:p-7 space-y-5 text-sm overscroll-contain focus:outline-none custom-scrollbar">
                        <div>
                            <label class="block font-bold text-gray-800 text-sm mb-1.5">
                                Uraian Target / Output Hasil Kegiatan <span class="text-gray-900">*</span>
                            </label>
                            <input type="text" name="indikator" x-model="outputFormData.indikator" required
                                   placeholder="Contoh: Jumlah Pembina Lulus KPD, Kwarcab yang Terlibat..."
                                   class="w-full text-sm rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-bold text-gray-800 text-sm mb-1.5">
                                    Jumlah Target <span class="text-gray-900">*</span>
                                </label>
                                <input type="number" name="target" x-model="outputFormData.target" required min="0.01" step="any" placeholder="Contoh: 50"
                                       class="w-full text-sm rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5">
                            </div>
                            <div>
                                <label class="block font-bold text-gray-800 text-sm mb-1.5">
                                    Satuan Ukuran <span class="text-gray-900">*</span>
                                </label>
                                <input type="text" name="satuan" x-model="outputFormData.satuan" required placeholder="Contoh: Orang, Dokumen, Kwarcab..."
                                       class="w-full text-sm rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5">
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-gray-800 text-sm mb-1.5">
                                Keterangan / Catatan Tambahan (Opsional)
                            </label>
                            <input type="text" name="keterangan" x-model="outputFormData.keterangan" placeholder="Contoh: Melibatkan 27 Kwarcab se-Jawa Barat"
                                   class="w-full text-sm rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5">
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-3 p-4 sm:px-7 border-t border-gray-200 bg-gray-50/90 rounded-b-3xl shrink-0">
                        <button type="button" @click="showModalOutput = false"
                                class="px-5 py-2.5 text-sm font-semibold text-gray-600 hover:text-gray-900 hover:bg-gray-200 rounded-xl transition">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-6 py-2.5 bg-gray-900 hover:bg-gray-800 text-white font-bold rounded-xl text-sm transition shadow-sm"
                                x-text="activeOutputId ? 'Simpan Perubahan Target' : 'Simpan Target'">
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endcan

        <!-- Modal Import Excel Kegiatan -->
        <div x-show="showModalImportKegiatan"
             x-cloak
             class="fixed inset-0 z-50 overflow-y-auto"
             style="display: none;">
            <div class="fixed inset-0 bg-black/60 backdrop-blur-xs transition-opacity" @click="showModalImportKegiatan = false"></div>
            <div class="flex min-h-screen items-center justify-center p-4">
                <div class="relative w-full max-w-lg bg-white rounded-3xl p-6 sm:p-8 shadow-2xl border border-gray-100 z-10 space-y-5"
                     @click.stop>
                    <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                        <div>
                            <span class="px-2.5 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-indigo-100 text-indigo-800 border border-indigo-200">
                                Unggah Rincian Kegiatan
                            </span>
                            <h3 class="text-lg font-black text-gray-900 mt-1">Import Kegiatan &amp; Dual Anggaran</h3>
                        </div>
                        <button type="button" @click="showModalImportKegiatan = false" class="text-gray-400 hover:text-gray-700 p-1 rounded-xl">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form action="{{ route('perencanaan.kegiatan.import-excel') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <input type="hidden" name="program_id" value="{{ $program->id }}">

                        <div class="bg-indigo-50/70 border border-indigo-200 rounded-2xl p-4 text-xs text-indigo-900 space-y-2">
                            <div class="font-bold text-indigo-950">Target Program: {{ $program->name }}</div>
                            <ul class="list-disc list-inside space-y-1 text-indigo-800 text-[11px]">
                                <li>Format file: .xlsx, .xls, atau .csv</li>
                                <li>Kolom: Kode Program, Nama Kegiatan, Bulan/Waktu, Tempat, Target Peserta, Pagu Usulan, Alokasi NPHD, Keterangan Anggaran, Nama Kabupaten / Kota</li>
                                <li>Nama Kabupaten/Kota diisi sesuai 27 daerah Jawa Barat (contoh: Kota Bandung, Kab. Bogor, dll) untuk visualisasi spasial otomatis.</li>
                            </ul>
                            <div class="pt-2 border-t border-indigo-200/60">
                                <a href="{{ route('perencanaan.kegiatan.template') }}" class="font-black text-indigo-700 hover:text-indigo-900 underline inline-flex items-center">
                                    Unduh Template Excel Rincian Kegiatan
                                </a>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-black uppercase tracking-wider text-gray-700 mb-2">
                                Pilih File Excel / CSV Kegiatan
                            </label>
                            <input type="file"
                                   name="file"
                                   required
                                   accept=".xlsx,.xls,.csv"
                                   class="block w-full text-xs text-gray-700 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-gray-900 file:text-white hover:file:bg-black file:cursor-pointer border border-gray-300 rounded-2xl p-2 bg-gray-50 focus:outline-hidden" />
                        </div>

                        <div class="flex items-center justify-end space-x-2 pt-3 border-t border-gray-100">
                            <button type="button"
                                    @click="showModalImportKegiatan = false"
                                    class="px-4 py-2.5 text-xs font-bold text-gray-700 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 rounded-xl transition">
                                Batal
                            </button>
                            <button type="submit"
                                    class="px-5 py-2.5 text-xs font-black text-white bg-indigo-700 hover:bg-indigo-800 rounded-xl shadow-sm transition">
                                Upload &amp; Simpan Kegiatan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
