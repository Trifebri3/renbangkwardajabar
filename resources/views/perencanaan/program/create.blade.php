<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-2 text-xs text-gray-500">
            <a href="{{ route('perencanaan.program.index') }}" class="hover:underline">Program Kerja</a>
            <span>/</span>
            <span class="font-semibold text-gray-800">Tambah Program Baru</span>
        </div>
        <h1 class="font-bold text-xl sm:text-2xl text-gray-900 leading-tight mt-1">
            Tambah Program Kerja Baru
        </h1>
        <p class="text-xs text-gray-500 mt-0.5">
            Langkah 1: Masukkan judul program kerja. Setelah disimpan, Anda dapat langsung menambahkan rincian kegiatan dan anggarannya.
        </p>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-200 shadow-sm">

                <form method="POST" action="{{ route('perencanaan.program.store') }}" enctype="multipart/form-data" class="space-y-5 text-sm">
                    @csrf

                    <div>
                        <label for="planning_period_id" class="block text-sm font-bold text-gray-800 mb-1.5">
                            Periode Perencanaan <span class="text-gray-900">*</span>
                        </label>
                        <select name="planning_period_id" id="planning_period_id" required
                                class="w-full text-sm rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5 bg-white">
                            <option value="">-- Pilih Periode --</option>
                            @foreach($periods as $p)
                                <option value="{{ $p->id }}" {{ old('planning_period_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }} ({{ $p->start_year }}-{{ $p->end_year }}) {{ $p->is_active ? '(Aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('planning_period_id')
                            <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="bidang_id" class="block text-sm font-bold text-gray-800 mb-1.5">
                            Bidang Pelaksana <span class="text-gray-900">*</span>
                        </label>
                        @if($bidangs->count() === 1)
                            <input type="hidden" name="bidang_id" value="{{ $bidangs->first()->id }}">
                            <div class="w-full text-sm py-2.5 px-3.5 rounded-xl border border-gray-200 bg-gray-50 text-gray-800 font-semibold">
                                {{ $bidangs->first()->name }}
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Akun Anda terikat pada bidang ini.</p>
                        @else
                            <select name="bidang_id" id="bidang_id" required
                                    class="w-full text-sm rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5 bg-white">
                                <option value="">-- Pilih Bidang --</option>
                                @foreach($bidangs as $b)
                                    <option value="{{ $b->id }}" {{ old('bidang_id') == $b->id ? 'selected' : '' }}>
                                        {{ $b->name }}
                                    </option>
                                @endforeach
                            </select>
                        @endif
                        @error('bidang_id')
                            <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="name" class="block text-sm font-bold text-gray-800 mb-1.5">
                            Nama Program Kerja <span class="text-gray-900">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                               placeholder="Nama program kerja..."
                               class="w-full text-sm rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5">
                        @error('name')
                            <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="person_in_charge" class="block text-sm font-bold text-gray-800 mb-1.5">
                            Penanggung Jawab / PIC Bidang
                        </label>
                        <input type="text" name="person_in_charge" id="person_in_charge" value="{{ old('person_in_charge') }}"
                               placeholder="Nama penanggung jawab bidang..."
                               class="w-full text-sm rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5">
                        @error('person_in_charge')
                            <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-bold text-gray-800 mb-1.5">
                            Latar Belakang & Keterangan Sasaran
                        </label>
                        <textarea name="description" id="description" rows="4"
                                  placeholder="Keterangan latar belakang atau sasaran program..."
                                  class="w-full text-sm rounded-xl border-gray-300 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 py-2.5 px-3.5">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-3 border-t border-gray-200">
                        <label for="tor_file" class="block text-sm font-bold text-gray-800 mb-1.5">
                            Dokumen TOR / Proposal (Opsional)
                        </label>
                        <div class="text-xs text-gray-500 mb-2">
                            Boleh dikosongkan jika belum ada berkas. Format: PDF, DOC, DOCX, XLS, atau XLSX (Maksimal 10MB).
                        </div>
                        <input type="file" name="tor_file" id="tor_file" accept=".pdf,.doc,.docx,.xls,.xlsx"
                               class="block w-full text-sm text-gray-700 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-gray-900 file:text-white hover:file:bg-black file:cursor-pointer border border-gray-300 rounded-xl p-2 bg-white">
                        @error('tor_file')
                            <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-5 border-t border-gray-200 flex items-center justify-between">
                        <a href="{{ route('perencanaan.program.index') }}" class="px-5 py-2.5 text-sm font-semibold text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-xl transition">
                            &larr; Batal
                        </a>

                        <button type="submit" class="px-6 py-2.5 bg-gray-900 hover:bg-gray-800 text-white text-sm font-bold rounded-xl transition shadow-sm">
                            Simpan & Lanjut Isi Kegiatan &rarr;
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
