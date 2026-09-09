<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-bold text-xl sm:text-2xl text-gray-900 leading-tight">
                    Program Kerja &amp; Kegiatan
                </h1>
                <p class="text-xs text-gray-500 mt-1">
                    Daftar rencana program dan rincian kegiatan per bidang Kwarda Jawa Barat &bull; Periode: <strong>{{ $selectedPeriod?->name ?? 'Semua' }}</strong>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <!-- Unduh Template Excel -->
                <a href="{{ route('perencanaan.program.template') }}"
                   class="inline-flex items-center px-3 py-2 bg-white hover:bg-gray-50 text-gray-700 text-xs font-bold rounded-xl border border-gray-300 transition shadow-xs">
                    <svg class="w-3.5 h-3.5 mr-1.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Template Excel
                </a>

                <!-- Export Excel Data -->
                <a href="{{ route('perencanaan.program.export-excel', request()->query()) }}"
                   class="inline-flex items-center px-3 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl transition shadow-xs">
                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export Excel
                </a>

                <!-- Import Excel Modal Trigger -->
                @can('perencanaan.program.create')
                    <button type="button"
                            @click="$dispatch('open-import-program-modal')"
                            class="inline-flex items-center px-3 py-2 bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold rounded-xl transition shadow-xs">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l4-4m0 0l4 4m-4-4v12" />
                        </svg>
                        Import Excel
                    </button>
                @endcan

                @if(!$isSubmissionOpen)
                    <span class="inline-flex items-center px-3 py-2 rounded-xl bg-rose-600 text-white text-xs font-bold shadow-xs">
                        Jendela Ditutup
                    </span>
                    @can('perencanaan.program.create')
                        @if(auth()->user()->hasRole(['admin', 'staf-renbang', 'pimpinan-kwarda']))
                            <a href="{{ route('perencanaan.program.create') }}"
                               class="inline-flex items-center justify-center px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white text-xs font-bold rounded-xl transition shadow-xs">
                                <span class="text-sm font-bold mr-1.5">+</span> Tambah (Bypass Admin)
                            </a>
                        @endif
                    @endcan
                @else
                    @can('perencanaan.program.create')
                        <a href="{{ route('perencanaan.program.create') }}"
                           class="inline-flex items-center justify-center px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white text-xs font-bold rounded-xl transition shadow-xs">
                            <span class="text-sm font-bold mr-1.5">+</span> Tambah Program Baru
                        </a>
                    @endcan
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-6" x-data="{ importModalOpen: false }" @open-import-program-modal.window="importModalOpen = true">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            <!-- Flash Alert -->
            @if(session('success'))
                <div class="p-3.5 rounded-xl bg-gray-100 border border-gray-300 text-gray-900 text-xs font-semibold flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                    <button type="button" @click="$el.parentElement.remove()" class="text-gray-500 hover:text-gray-900 font-bold ml-4">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center justify-between">
                    <span>{{ session('error') }}</span>
                    <button type="button" @click="$el.parentElement.remove()" class="text-rose-500 hover:text-rose-900 font-bold ml-4">&times;</button>
                </div>
            @endif

            <!-- Banner Peringatan Jendela Pengajuan Ditutup -->
            @if(!$isSubmissionOpen)
                <div class="p-4 rounded-2xl bg-rose-50 border-2 border-rose-200 text-rose-900 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <div class="font-bold text-sm text-rose-900">
                            Jendela Pengajuan Program Kerja Sedang Ditutup
                        </div>
                        <p class="text-xs text-rose-700 mt-0.5">
                            Periode {{ $selectedPeriod?->name }} saat ini tidak menerima pembuatan usulan program baru.
                            @if($selectedPeriod?->submission_notes)
                                <span class="font-bold">Informasi: {{ $selectedPeriod->submission_notes }}</span>
                            @endif
                        </p>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-bold bg-rose-600 text-white shrink-0">
                        Mode Hanya Baca
                    </span>
                </div>
            @endif

            <!-- ================= BANNER NAVIGASI WAJIB UPDATE NPHD & FIKSASI ================= -->
            @if($isNphdPhaseActive)
                <div class="p-5 rounded-2xl bg-gradient-to-r from-amber-50 via-orange-50 to-amber-50 border-2 border-amber-300 shadow-sm space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-amber-200/80 pb-3">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-black bg-amber-500 text-white uppercase tracking-wider shadow-sm">
                                    Fase Wajib Update NPHD &amp; Fiksasi
                                </span>
                                <span class="text-xs font-bold text-amber-900">
                                    Instruksi Renbang / Admin
                                </span>
                            </div>
                            <p class="text-xs text-amber-900 mt-1">
                                {{ $selectedPeriod?->nphd_phase_notes ?: 'Silakan lakukan penyesuaian dan pengisian nilai alokasi anggaran NPHD definitif untuk seluruh kegiatan reguler pada bidang Anda.' }}
                            </p>
                        </div>

                        <!-- Progress Bar & Count -->
                        <div class="sm:text-right shrink-0">
                            <div class="text-xs font-bold text-amber-900">
                                Progres Fiksasi: <span class="text-emerald-700 font-black">{{ $completedNphdKegiatans }} Selesai</span> &bull; <span class="text-amber-700 font-black">{{ $pendingNphdKegiatans }} Perlu Update</span>
                            </div>
                            <div class="w-48 bg-amber-200/80 rounded-full h-2 mt-1.5 overflow-hidden">
                                <div class="bg-emerald-600 h-2 rounded-full transition-all duration-300" style="width: {{ $nphdProgressPercent }}%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Navigasi Pintar 1-Klik -->
                    <div class="flex flex-wrap items-center gap-2 pt-1 text-xs">
                        <span class="font-bold text-amber-950 mr-1">Navigasi Cepat:</span>

                        <a href="{{ route('perencanaan.program.index', array_merge(request()->query(), ['filter_nphd' => 'need_update'])) }}"
                           class="inline-flex items-center px-3.5 py-2 rounded-xl font-bold transition shadow-sm {{ $filterNphd === 'need_update' ? 'bg-amber-500 text-white' : 'bg-white text-amber-900 border border-amber-300 hover:bg-amber-100' }}">
                            Wajib Update NPHD ({{ $pendingNphdKegiatans }} Kegiatan)
                        </a>

                        <a href="{{ route('perencanaan.program.index', array_merge(request()->query(), ['filter_nphd' => 'completed'])) }}"
                           class="inline-flex items-center px-3.5 py-2 rounded-xl font-bold transition shadow-sm {{ $filterNphd === 'completed' ? 'bg-emerald-600 text-white' : 'bg-white text-emerald-900 border border-emerald-300 hover:bg-emerald-50' }}">
                            Sudah Selesai ({{ $completedNphdKegiatans }} Kegiatan)
                        </a>

                        <a href="{{ route('perencanaan.program.index', array_merge(request()->query(), ['filter_nphd' => null])) }}"
                           class="inline-flex items-center px-3 py-2 rounded-xl font-medium transition {{ empty($filterNphd) ? 'bg-gray-900 text-white font-bold' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-100' }}">
                            Tampilkan Semua
                        </a>
                    </div>
                </div>
            @endif

            <!-- Kotak Pencarian & Filter -->
            <div class="bg-white rounded-2xl p-4 border border-gray-200 shadow-sm">
                <form method="GET" action="{{ route('perencanaan.program.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Periode Perencanaan</label>
                        <select name="period_id" onchange="this.form.submit()" class="w-full text-xs rounded-xl border-gray-300 focus:border-gray-900 focus:ring-0 bg-white">
                            @foreach($periods as $p)
                                <option value="{{ $p->id }}" {{ $selectedPeriod?->id == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }} ({{ $p->start_year }}-{{ $p->end_year }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    @if($bidangs->count() > 1)
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Bidang</label>
                            <select name="bidang_id" onchange="this.form.submit()" class="w-full text-xs rounded-xl border-gray-300 focus:border-gray-900 focus:ring-0 bg-white">
                                <option value="">Semua Bidang</option>
                                @foreach($bidangs as $b)
                                    <option value="{{ $b->id }}" {{ request('bidang_id') == $b->id ? 'selected' : '' }}>
                                        {{ $b->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @elseif($bidangs->count() === 1)
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Bidang Anda</label>
                            <div class="w-full text-xs py-2.5 px-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-900 font-semibold truncate">
                                {{ $bidangs->first()->name }}
                            </div>
                        </div>
                    @endif

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Cari Program</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik nama program / PIC..."
                               class="w-full text-xs rounded-xl border-gray-300 focus:border-gray-900 focus:ring-0">
                    </div>

                    <div class="flex items-end space-x-2">
                        <button type="submit" class="w-full px-4 py-2.5 bg-gray-900 hover:bg-gray-800 text-white text-xs font-bold rounded-xl transition shadow-sm">
                            Terapkan Filter
                        </button>
                        @if(request()->hasAny(['period_id', 'bidang_id', 'search', 'filter_nphd']))
                            <a href="{{ route('perencanaan.program.index', ['period_id' => $selectedPeriod?->id]) }}"
                               class="px-3.5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition whitespace-nowrap">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Tabel Daftar Program Kerja -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-4 border-b border-gray-200 bg-gray-50 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-gray-900">
                            Daftar Dokumen Program ({{ $programs->total() }} Program)
                        </h2>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Klik nama program atau tombol "Buka &amp; Kelola" untuk mengelola rincian kegiatan dan anggaran.
                        </p>
                    </div>

                    @if($filterNphd)
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold {{ $filterNphd === 'need_update' ? 'bg-amber-100 text-amber-800 border border-amber-300' : 'bg-emerald-100 text-emerald-800 border border-emerald-300' }}">
                            Filter: {{ $filterNphd === 'need_update' ? 'Perlu Update NPHD' : 'Selesai Terupdate' }}
                        </span>
                    @endif
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-gray-700 border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-gray-800 font-bold border-b border-gray-300 text-[11px] uppercase tracking-wider">
                                <th class="py-3 px-3 w-10 text-center border-r border-gray-200">No</th>
                                <th class="py-3 px-4 border-r border-gray-200">Nama Program &amp; Penanggung Jawab</th>
                                <th class="py-3 px-4 border-r border-gray-200">Bidang</th>
                                <th class="py-3 px-3 text-center border-r border-gray-200">Status Fiksasi NPHD</th>
                                <th class="py-3 px-3 text-center border-r border-gray-200">Jml Kegiatan</th>
                                <th class="py-3 px-3 text-right border-r border-gray-200">Total Usulan</th>
                                <th class="py-3 px-3 text-right border-r border-gray-200">Bantuan NPHD</th>
                                <th class="py-3 px-3 text-right border-r border-gray-200">Selisih</th>
                                <th class="py-3 px-3 text-center w-36">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($programs as $index => $prog)
                                @php
                                    $pendingCount = $prog->pendingNphdKegiatansCount();
                                    $completedCount = $prog->completedNphdKegiatansCount();
                                    $hasKeg = $prog->kegiatans->isNotEmpty();
                                @endphp
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="py-3.5 px-3 text-center text-gray-400 font-bold border-r border-gray-200">
                                        {{ $programs->firstItem() + $index }}
                                    </td>
                                    <td class="py-3.5 px-4 border-r border-gray-200">
                                        <a href="{{ route('perencanaan.program.show', $prog) }}" class="font-bold text-gray-900 text-sm hover:underline block">
                                            {{ $prog->name }}
                                        </a>
                                        <div class="text-[11px] text-gray-500 mt-0.5">
                                            Periode: {{ $prog->planningPeriod->name }}
                                            @if($prog->person_in_charge)
                                                &bull; PIC: <span class="text-gray-700 font-medium">{{ $prog->person_in_charge }}</span>
                                            @endif
                                            @if($prog->hasTor())
                                                &bull; <span class="font-semibold text-gray-700">TOR Ada</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 font-semibold text-gray-900 border-r border-gray-200">
                                        {{ $prog->bidang->name }}
                                    </td>

                                    <!-- Status Fiksasi NPHD (Warna Menonjol) -->
                                    <td class="py-3.5 px-3 text-center border-r border-gray-200">
                                        @if($isNphdPhaseActive)
                                            @if($pendingCount > 0)
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-bold bg-amber-500 text-white shadow-sm">
                                                    Wajib Update ({{ $pendingCount }} Kegiatan)
                                                </span>
                                            @elseif($hasKeg)
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-600 text-white shadow-sm">
                                                    NPHD Terfiksasi
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-gray-100 text-gray-600">
                                                    Belum Ada Kegiatan
                                                </span>
                                            @endif
                                        @else
                                            @if($prog->status === 'disetujui')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-600 text-white">
                                                    Disetujui
                                                </span>
                                            @elseif($prog->status === 'revisi')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-rose-600 text-white">
                                                    Revisi
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-gray-100 text-gray-800 border border-gray-300">
                                                    {{ ucfirst($prog->status) }}
                                                </span>
                                            @endif
                                        @endif
                                    </td>

                                    <td class="py-3.5 px-3 text-center font-bold text-gray-900 border-r border-gray-200">
                                        {{ $prog->kegiatans->count() }} Kegiatan
                                    </td>
                                    <td class="py-3.5 px-3 text-right font-bold text-gray-900 border-r border-gray-200">
                                        Rp {{ number_format($prog->total_usulan, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-3 text-right font-bold text-gray-900 border-r border-gray-200">
                                        Rp {{ number_format($prog->total_nphd, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-3 text-right font-medium text-gray-600 border-r border-gray-200">
                                        Rp {{ number_format($prog->total_selisih, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-3 text-center whitespace-nowrap space-x-1.5">
                                        <a href="{{ route('perencanaan.program.show', $prog) }}"
                                           class="inline-block px-3 py-1.5 text-xs font-bold text-white bg-gray-900 hover:bg-gray-800 rounded-lg transition shadow-sm">
                                            Buka &amp; Kelola
                                        </a>

                                        @can('perencanaan.program.delete')
                                            <form method="POST" action="{{ route('perencanaan.program.destroy', $prog) }}" class="inline-block" onsubmit="return confirm('Hapus program kerja ini beserta seluruh rincian kegiatannya?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2 py-1.5 text-xs text-gray-400 hover:text-rose-700 rounded transition" title="Hapus">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="py-12 text-center text-gray-400">
                                        <div class="text-base font-bold text-gray-700 mb-1">Belum Ada Program Kerja</div>
                                        <p class="text-xs text-gray-500">Tidak ada data program kerja yang sesuai dengan filter yang dipilih.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($programs->hasPages())
                    <div class="px-4 py-3 border-t border-gray-200 bg-gray-50 flex items-center justify-between">
                        <div class="text-xs text-gray-600">
                            Menampilkan <span class="font-bold text-gray-900">{{ $programs->firstItem() }}</span> sampai <span class="font-bold text-gray-900">{{ $programs->lastItem() }}</span> dari <span class="font-bold text-gray-900">{{ $programs->total() }}</span> program
                        </div>
                        <div>
                            {{ $programs->links() }}
                        </div>
                    </div>
                @endif
            </div>

            <!-- Modal Import Excel Program -->
            <div x-show="importModalOpen"
                 x-cloak
                 class="fixed inset-0 z-50 overflow-y-auto"
                 style="display: none;">
                <div class="fixed inset-0 bg-black/60 backdrop-blur-xs transition-opacity" @click="importModalOpen = false"></div>
                <div class="flex min-h-screen items-center justify-center p-4">
                    <div class="relative w-full max-w-lg bg-white rounded-3xl p-6 sm:p-8 shadow-2xl border border-gray-100 z-10 space-y-5"
                         @click.stop>
                        <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                            <div>
                                <span class="px-2.5 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-blue-100 text-blue-800 border border-blue-200">
                                    Unggah Data Massal
                                </span>
                                <h3 class="text-lg font-black text-gray-900 mt-1">Import Program Kerja</h3>
                            </div>
                            <button type="button" @click="importModalOpen = false" class="text-gray-400 hover:text-gray-700 p-1 rounded-xl">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <form action="{{ route('perencanaan.program.import-excel') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                            @csrf
                            <div class="bg-blue-50/70 border border-blue-200 rounded-2xl p-4 text-xs text-blue-900 space-y-2">
                                <div class="font-bold text-blue-950">Petunjuk Pengisian:</div>
                                <ul class="list-disc list-inside space-y-1 text-blue-800 text-[11px]">
                                    <li>Gunakan file spreadsheet berformat .xlsx, .xls, atau .csv</li>
                                    <li>Pastikan kolom sesuai: Periode, Kode Bidang, Kode Program, Nama Program, Sasaran, Target Kinerja, Indikator, Prioritas</li>
                                    <li>Format kode bidang: 1 (ORG), 2 (BINAMUDA), 3 (BINADEWASA), 4 (SARPRAS), dll</li>
                                </ul>
                                <div class="pt-2 border-t border-blue-200/60">
                                    <a href="{{ route('perencanaan.program.template') }}" class="font-black text-blue-700 hover:text-blue-900 underline inline-flex items-center">
                                        Unduh Format Template Excel Resmi
                                    </a>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-black uppercase tracking-wider text-gray-700 mb-2">
                                    Pilih File Excel / CSV
                                </label>
                                <input type="file"
                                       name="file"
                                       required
                                       accept=".xlsx,.xls,.csv"
                                       class="block w-full text-xs text-gray-700 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-gray-900 file:text-white hover:file:bg-black file:cursor-pointer border border-gray-300 rounded-2xl p-2 bg-gray-50 focus:outline-hidden" />
                            </div>

                            <div class="flex items-center justify-end space-x-2 pt-3 border-t border-gray-100">
                                <button type="button"
                                        @click="importModalOpen = false"
                                        class="px-4 py-2.5 text-xs font-bold text-gray-700 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 rounded-xl transition">
                                    Batal
                                </button>
                                <button type="submit"
                                        class="px-5 py-2.5 text-xs font-black text-white bg-blue-700 hover:bg-blue-800 rounded-xl shadow-sm transition">
                                    Upload &amp; Proses Import
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
