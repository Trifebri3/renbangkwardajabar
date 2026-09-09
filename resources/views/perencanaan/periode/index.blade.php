<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl text-gray-900 leading-tight">
                    Periode Perencanaan
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Kendali tahun perencanaan, buka/tutup jendela pengajuan usulan, dan aktivasi fase wajib update NPHD Kwarda Jabar.
                </p>
            </div>

            @can('perencanaan.periode.create')
                <div x-data="{ createModalOpen: false }">
                    <button @click="createModalOpen = true"
                            class="inline-flex items-center px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white text-xs font-bold rounded-xl transition shadow-sm">
                        <span class="text-sm font-bold mr-1.5">+</span> Tambah Periode
                    </button>

                    <!-- Modal Create Periode -->
                    <div x-show="createModalOpen"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm"
                         style="display: none;">
                        <div @click.outside="createModalOpen = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-gray-200">
                            <div class="flex items-center justify-between pb-3 border-b border-gray-200">
                                <h3 class="text-sm font-bold text-gray-900">Tambah Periode Perencanaan</h3>
                                <button @click="createModalOpen = false" class="text-gray-400 hover:text-gray-700 text-lg font-bold">&times;</button>
                            </div>

                            <form method="POST" action="{{ route('perencanaan.periode.store') }}" class="mt-4 space-y-3">
                                @csrf
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Periode <span class="text-gray-900">*</span></label>
                                    <input type="text" name="name" placeholder="Contoh: Renja 2026 atau Perencanaan 2026–2027" required
                                           class="w-full text-xs rounded-lg border-gray-300 focus:border-gray-500 focus:ring-0">
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Tahun Mulai</label>
                                        <input type="number" name="start_year" min="2020" max="2050" value="{{ date('Y') }}" required
                                               class="w-full text-xs rounded-lg border-gray-300 focus:border-gray-500 focus:ring-0">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Tahun Akhir</label>
                                        <input type="number" name="end_year" min="2020" max="2050" value="{{ date('Y') }}" required
                                               class="w-full text-xs rounded-lg border-gray-300 focus:border-gray-500 focus:ring-0">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Status Periode</label>
                                    <select name="status" required class="w-full text-xs rounded-lg border-gray-300 focus:border-gray-500 focus:ring-0 bg-white">
                                        <option value="aktif">Aktif</option>
                                        <option value="draft">Draft</option>
                                        <option value="selesai">Selesai</option>
                                        <option value="arsip">Arsip</option>
                                    </select>
                                </div>

                                <!-- Pengaturan Jendela Pengajuan -->
                                <div class="p-3 bg-gray-50 rounded-xl border border-gray-200 space-y-2">
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" name="is_submission_open" value="1" checked class="rounded text-emerald-600 focus:ring-0 border-gray-300">
                                        <span class="ms-2 text-xs font-bold text-gray-900">Buka Jendela Pengajuan Usulan Program</span>
                                    </label>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">Jadwal / Catatan Pengajuan (Misal: Nov - Des)</label>
                                        <input type="text" name="submission_notes" placeholder="Contoh: Pengajuan Usulan Dibuka 1 November - 31 Desember"
                                               class="w-full text-xs rounded-lg border-gray-300 focus:border-gray-500 focus:ring-0 bg-white">
                                    </div>
                                </div>

                                <!-- Pengaturan Fase Wajib Update NPHD -->
                                <div class="p-3 bg-amber-50/60 rounded-xl border border-amber-200 space-y-2">
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" name="is_nphd_fiksasi_phase" value="1" class="rounded text-amber-600 focus:ring-0 border-gray-300">
                                        <span class="ms-2 text-xs font-bold text-gray-900">Aktifkan Fase Wajib Update NPHD & Fiksasi</span>
                                    </label>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">Instruksi Penyesuaian NPHD untuk Bidang</label>
                                        <textarea name="nphd_phase_notes" rows="2" placeholder="Contoh: Silakan sesuaikan alokasi NPHD definitif berdasarkan penetapan pagu..."
                                                  class="w-full text-xs rounded-lg border-gray-300 focus:border-gray-500 focus:ring-0 bg-white"></textarea>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Keterangan Umum</label>
                                    <textarea name="description" rows="2" placeholder="Keterangan periode..."
                                              class="w-full text-xs rounded-lg border-gray-300 focus:border-gray-500 focus:ring-0"></textarea>
                                </div>

                                <div class="flex items-center pt-1">
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" name="is_active" value="1" checked class="rounded text-gray-800 focus:ring-0 border-gray-300">
                                        <span class="ms-2 text-xs text-gray-700">Set sebagai Periode Aktif Utama</span>
                                    </label>
                                </div>

                                <div class="pt-3 flex justify-end space-x-2 border-t border-gray-200">
                                    <button type="button" @click="createModalOpen = false" class="px-3.5 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-100 rounded-lg transition">
                                        Batal
                                    </button>
                                    <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-gray-900 hover:bg-gray-800 rounded-lg transition">
                                        Simpan Periode
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endcan
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            @if(session('success'))
                <div class="p-3.5 rounded-xl bg-gray-100 border border-gray-300 text-gray-900 text-xs font-semibold flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                    <button type="button" @click="$el.parentElement.remove()" class="text-gray-500 hover:text-gray-900 font-bold ml-4">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs font-semibold flex items-center justify-between">
                    <span>{{ session('error') }}</span>
                    <button type="button" @click="$el.parentElement.remove()" class="text-red-500 hover:text-red-900 font-bold ml-4">&times;</button>
                </div>
            @endif

            <!-- Tabel Daftar Periode Perencanaan -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-4 border-b border-gray-200 bg-gray-50 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-gray-900">Daftar Periode Perencanaan</h3>
                    <span class="text-xs text-gray-500">{{ $periods->count() }} Periode Terdaftar</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-gray-700 border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-gray-800 font-bold border-b border-gray-300 text-[11px] uppercase tracking-wider">
                                <th class="py-3 px-3 w-10 text-center border-r border-gray-200">No</th>
                                <th class="py-3 px-4 border-r border-gray-200">Nama Periode</th>
                                <th class="py-3 px-4 text-center border-r border-gray-200">Tahun</th>
                                <th class="py-3 px-4 text-center border-r border-gray-200">Program</th>
                                <th class="py-3 px-4 text-center border-r border-gray-200">Jendela Pengajuan</th>
                                <th class="py-3 px-4 text-center border-r border-gray-200">Fase Wajib Update NPHD</th>
                                <th class="py-3 px-4 text-center border-r border-gray-200">Fase Pelaporan Monev</th>
                                <th class="py-3 px-4 text-center border-r border-gray-200">Keaktifan</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($periods as $index => $p)
                                <tr class="hover:bg-gray-50 transition" x-data="{ editModalOpen: false }">
                                    <td class="py-3.5 px-3 text-center text-gray-400 font-bold border-r border-gray-200">{{ $index + 1 }}</td>
                                    <td class="py-3.5 px-4 border-r border-gray-200">
                                        <div class="font-bold text-gray-900 text-xs">{{ $p->name }}</div>
                                        <div class="text-[11px] text-gray-500 mt-0.5">{{ $p->description ?? '-' }}</div>
                                    </td>
                                    <td class="py-3.5 px-4 text-center font-medium border-r border-gray-200">
                                        {{ $p->start_year }} @if($p->start_year != $p->end_year) &ndash; {{ $p->end_year }} @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-center font-bold text-gray-900 border-r border-gray-200">
                                        {{ $p->programs_count }} Program
                                    </td>

                                    <!-- Kolom Jendela Pengajuan (Buka/Tutup) -->
                                    <td class="py-3.5 px-4 text-center border-r border-gray-200">
                                        @if($p->is_submission_open)
                                            <div>
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-600 text-white shadow-sm">
                                                    Pengajuan Dibuka
                                                </span>
                                                @if($p->submission_notes)
                                                    <div class="text-[10px] text-gray-500 mt-1 font-medium">{{ $p->submission_notes }}</div>
                                                @endif
                                                @can('perencanaan.periode.edit')
                                                    <form method="POST" action="{{ route('perencanaan.periode.toggle-submission', $p) }}" class="mt-1">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="text-[10px] text-red-600 hover:text-red-800 font-bold underline transition"
                                                                onclick="return confirm('Tutup jendela pengajuan usulan program untuk periode ini?')">
                                                            Tutup Pengajuan
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        @else
                                            <div>
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-bold bg-rose-600 text-white shadow-sm">
                                                    Pengajuan Ditutup
                                                </span>
                                                @if($p->submission_notes)
                                                    <div class="text-[10px] text-gray-500 mt-1 font-medium">{{ $p->submission_notes }}</div>
                                                @endif
                                                @can('perencanaan.periode.edit')
                                                    <form method="POST" action="{{ route('perencanaan.periode.toggle-submission', $p) }}" class="mt-1">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="text-[10px] text-emerald-700 hover:text-emerald-900 font-bold underline transition">
                                                            Buka Pengajuan
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        @endif
                                    </td>

                                    <!-- Kolom Fase Wajib Update NPHD -->
                                    <td class="py-3.5 px-4 text-center border-r border-gray-200">
                                        @if($p->is_nphd_fiksasi_phase)
                                            <div>
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-bold bg-amber-500 text-white shadow-sm">
                                                    Wajib Update NPHD Aktif
                                                </span>
                                                @if($p->nphd_phase_notes)
                                                    <div class="text-[10px] text-amber-800 mt-1 font-medium max-w-xs mx-auto line-clamp-2">{{ $p->nphd_phase_notes }}</div>
                                                @endif
                                                @can('perencanaan.periode.edit')
                                                    <form method="POST" action="{{ route('perencanaan.periode.toggle-nphd', $p) }}" class="mt-1">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="text-[10px] text-gray-600 hover:text-gray-900 font-bold underline transition"
                                                                onclick="return confirm('Nonaktifkan fase wajib update NPHD untuk periode ini?')">
                                                            Nonaktifkan Fase
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        @else
                                            <div>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-gray-100 text-gray-700 border border-gray-200">
                                                    Fase Normal
                                                </span>
                                                @can('perencanaan.periode.edit')
                                                    <form method="POST" action="{{ route('perencanaan.periode.toggle-nphd', $p) }}" class="mt-1">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="text-[10px] text-amber-700 hover:text-amber-900 font-bold underline transition">
                                                            Aktifkan Wajib NPHD
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        @endif
                                    </td>

                                    <!-- Kolom Fase Monev & Pelaporan -->
                                    <td class="py-3.5 px-4 text-center border-r border-gray-200">
                                        @if($p->is_monev_open)
                                            <div>
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-600 text-white shadow-sm">
                                                    Pelaporan Dibuka
                                                </span>
                                                @can('perencanaan.periode.edit')
                                                    <form method="POST" action="{{ route('perencanaan.periode.toggle-monev', $p) }}" class="mt-1">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="text-[10px] text-gray-600 hover:text-gray-900 font-bold underline transition"
                                                                onclick="return confirm('Tutup fase pelaporan monev untuk periode ini?')">
                                                            Tutup Monev
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        @else
                                            <div>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-gray-100 text-gray-700 border border-gray-200">
                                                    Ditutup
                                                </span>
                                                @can('perencanaan.periode.edit')
                                                    <form method="POST" action="{{ route('perencanaan.periode.toggle-monev', $p) }}" class="mt-1">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="text-[10px] text-emerald-700 hover:text-emerald-900 font-bold underline transition">
                                                            Buka Pelaporan
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        @endif
                                    </td>

                                    <!-- Keaktifan Utama -->
                                    <td class="py-3.5 px-4 text-center border-r border-gray-200">
                                        @can('perencanaan.periode.edit')
                                            <form method="POST" action="{{ route('perencanaan.periode.toggle-active', $p) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-xs font-bold underline {{ $p->is_active ? 'text-emerald-700' : 'text-gray-400' }}">
                                                    {{ $p->is_active ? 'Aktif Utama' : 'Nonaktif' }}
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs font-bold {{ $p->is_active ? 'text-emerald-700' : 'text-gray-400' }}">
                                                {{ $p->is_active ? 'Aktif Utama' : 'Nonaktif' }}
                                            </span>
                                        @endcan
                                    </td>

                                    <!-- Aksi -->
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap space-x-1">
                                        @can('perencanaan.periode.edit')
                                            <button @click="editModalOpen = true" class="px-2.5 py-1 text-xs font-semibold text-gray-700 hover:bg-gray-100 rounded transition border border-gray-200">
                                                Edit
                                            </button>
                                        @endcan

                                        @can('perencanaan.periode.delete')
                                            @if($p->programs_count == 0)
                                                <form method="POST" action="{{ route('perencanaan.periode.destroy', $p) }}" class="inline-block" onsubmit="return confirm('Hapus periode ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-2.5 py-1 text-xs text-gray-500 hover:text-red-700 rounded transition">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan

                                        <!-- Modal Edit Periode -->
                                        <div x-show="editModalOpen"
                                             x-transition:enter="transition ease-out duration-150"
                                             x-transition:enter-start="opacity-0"
                                             x-transition:enter-end="opacity-100"
                                             x-transition:leave="transition ease-in duration-100"
                                             x-transition:leave-start="opacity-100"
                                             x-transition:leave-end="opacity-0"
                                             class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm"
                                             style="display: none;">
                                            <div @click.outside="editModalOpen = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-gray-200 text-left">
                                                <div class="flex items-center justify-between pb-3 border-b border-gray-200">
                                                    <h3 class="text-sm font-bold text-gray-900">Ubah Periode Perencanaan</h3>
                                                    <button @click="editModalOpen = false" class="text-gray-400 hover:text-gray-700 text-lg font-bold">&times;</button>
                                                </div>

                                                <form method="POST" action="{{ route('perencanaan.periode.update', $p) }}" class="mt-4 space-y-3">
                                                    @csrf
                                                    @method('PUT')
                                                    <div>
                                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Periode</label>
                                                        <input type="text" name="name" value="{{ $p->name }}" required
                                                               class="w-full text-xs rounded-lg border-gray-300 focus:border-gray-500 focus:ring-0">
                                                    </div>

                                                    <div class="grid grid-cols-2 gap-3">
                                                        <div>
                                                            <label class="block text-xs font-semibold text-gray-700 mb-1">Tahun Mulai</label>
                                                            <input type="number" name="start_year" min="2020" max="2050" value="{{ $p->start_year }}" required
                                                                   class="w-full text-xs rounded-lg border-gray-300 focus:border-gray-500 focus:ring-0">
                                                        </div>
                                                        <div>
                                                            <label class="block text-xs font-semibold text-gray-700 mb-1">Tahun Akhir</label>
                                                            <input type="number" name="end_year" min="2020" max="2050" value="{{ $p->end_year }}" required
                                                                   class="w-full text-xs rounded-lg border-gray-300 focus:border-gray-500 focus:ring-0">
                                                        </div>
                                                    </div>

                                                    <div>
                                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Status</label>
                                                        <select name="status" required class="w-full text-xs rounded-lg border-gray-300 focus:border-gray-500 focus:ring-0 bg-white">
                                                            <option value="aktif" {{ $p->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                                            <option value="draft" {{ $p->status == 'draft' ? 'selected' : '' }}>Draft</option>
                                                            <option value="selesai" {{ $p->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                                            <option value="arsip" {{ $p->status == 'arsip' ? 'selected' : '' }}>Arsip</option>
                                                        </select>
                                                    </div>

                                                    <!-- Pengaturan Jendela Pengajuan Edit -->
                                                    <div class="p-3 bg-gray-50 rounded-xl border border-gray-200 space-y-2">
                                                        <label class="inline-flex items-center">
                                                            <input type="checkbox" name="is_submission_open" value="1" {{ $p->is_submission_open ? 'checked' : '' }} class="rounded text-emerald-600 focus:ring-0 border-gray-300">
                                                            <span class="ms-2 text-xs font-bold text-gray-900">Buka Jendela Pengajuan Usulan Program</span>
                                                        </label>
                                                        <div>
                                                            <label class="block text-[11px] font-semibold text-gray-600 mb-1">Jadwal / Catatan Pengajuan (Misal: Nov - Des)</label>
                                                            <input type="text" name="submission_notes" value="{{ $p->submission_notes }}" placeholder="Contoh: Pengajuan Usulan Dibuka 1 November - 31 Desember"
                                                                   class="w-full text-xs rounded-lg border-gray-300 focus:border-gray-500 focus:ring-0 bg-white">
                                                        </div>
                                                    </div>

                                                    <!-- Pengaturan Fase Wajib Update NPHD Edit -->
                                                    <div class="p-3 bg-amber-50/60 rounded-xl border border-amber-200 space-y-2">
                                                        <label class="inline-flex items-center">
                                                            <input type="checkbox" name="is_nphd_fiksasi_phase" value="1" {{ $p->is_nphd_fiksasi_phase ? 'checked' : '' }} class="rounded text-amber-600 focus:ring-0 border-gray-300">
                                                            <span class="ms-2 text-xs font-bold text-gray-900">Aktifkan Fase Wajib Update NPHD & Fiksasi</span>
                                                        </label>
                                                        <div>
                                                            <label class="block text-[11px] font-semibold text-gray-600 mb-1">Instruksi Penyesuaian NPHD untuk Bidang</label>
                                                            <textarea name="nphd_phase_notes" rows="2" placeholder="Contoh: Silakan sesuaikan alokasi NPHD definitif..."
                                                                      class="w-full text-xs rounded-lg border-gray-300 focus:border-gray-500 focus:ring-0 bg-white">{{ $p->nphd_phase_notes }}</textarea>
                                                        </div>
                                                    </div>

                                                    <div>
                                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Keterangan</label>
                                                        <textarea name="description" rows="2"
                                                                  class="w-full text-xs rounded-lg border-gray-300 focus:border-gray-500 focus:ring-0">{{ $p->description }}</textarea>
                                                    </div>

                                                    <div class="flex items-center pt-1">
                                                        <label class="inline-flex items-center">
                                                            <input type="checkbox" name="is_active" value="1" {{ $p->is_active ? 'checked' : '' }} class="rounded text-gray-800 focus:ring-0 border-gray-300">
                                                            <span class="ms-2 text-xs text-gray-700">Set sebagai Periode Aktif Utama</span>
                                                        </label>
                                                    </div>

                                                    <div class="pt-3 flex justify-end space-x-2 border-t border-gray-200">
                                                        <button type="button" @click="editModalOpen = false" class="px-3.5 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-100 rounded-lg transition">
                                                            Batal
                                                        </button>
                                                        <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-gray-900 hover:bg-gray-800 rounded-lg transition">
                                                            Simpan Perubahan
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-8 text-center text-gray-400 italic">
                                        Belum ada data periode perencanaan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
