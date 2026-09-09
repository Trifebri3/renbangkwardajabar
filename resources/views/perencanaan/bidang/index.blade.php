<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl text-gray-900 leading-tight">
                    Master Bidang Pelaksana
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Kelola bidang Kwarda Jawa Barat dan penugasan staf penanggung jawab pengisian
                </p>
            </div>

            @can('perencanaan.bidang.create')
            <div x-data="{ createBidangModal: false }">
                <button @click="createBidangModal = true"
                        class="inline-flex items-center px-3.5 py-1.5 bg-gray-900 hover:bg-gray-800 text-white text-xs font-semibold rounded-lg transition">
                    + Tambah Bidang
                </button>

                <!-- Modal Create Bidang -->
                <div x-show="createBidangModal"
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm"
                     style="display: none;">
                    <div @click.outside="createBidangModal = false" class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl border border-gray-200">
                        <div class="flex items-center justify-between pb-3 border-b border-gray-200">
                            <h3 class="text-sm font-bold text-gray-900">Tambah Bidang</h3>
                            <button @click="createBidangModal = false" class="text-gray-400 hover:text-gray-700 text-lg font-bold">&times;</button>
                        </div>

                        <form method="POST" action="{{ route('perencanaan.bidang.store') }}" class="mt-4 space-y-3">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Bidang <span class="text-gray-900">*</span></label>
                                <input type="text" name="name" placeholder="Nama bidang..." required
                                       class="w-full text-xs rounded-lg border-gray-300 focus:border-gray-500 focus:ring-0">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Kode Singkatan</label>
                                <input type="text" name="code" placeholder="Contoh: BM, ORG, ABM"
                                       class="w-full text-xs rounded-lg border-gray-300 focus:border-gray-500 focus:ring-0">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Deskripsi Tugas</label>
                                <textarea name="description" rows="3" placeholder="Deskripsi tupoksi..."
                                          class="w-full text-xs rounded-lg border-gray-300 focus:border-gray-500 focus:ring-0"></textarea>
                            </div>

                            <div class="pt-3 flex justify-end space-x-2 border-t border-gray-200">
                                <button type="button" @click="createBidangModal = false" class="px-3.5 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-100 rounded-lg transition">
                                    Batal
                                </button>
                                <button type="submit" class="px-4 py-1.5 text-xs font-semibold text-white bg-gray-900 hover:bg-gray-800 rounded-lg transition">
                                    Simpan Bidang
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
                <div class="p-3.5 rounded-lg bg-gray-100 border border-gray-300 text-gray-900 text-xs font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-3.5 rounded-lg bg-gray-100 border border-gray-300 text-gray-900 text-xs font-medium">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Grid: Clean Minimalist White Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($bidangs as $b)
                    <div class="bg-white rounded-xl p-5 border border-gray-200 flex flex-col justify-between"
                         x-data="{ assignModal: false, editModal: false }">
                        <div>
                            <div class="flex items-start justify-between">
                                <span class="px-2 py-0.5 text-[10px] font-mono font-bold rounded bg-gray-100 text-gray-800 border border-gray-200">
                                    {{ $b->code ?? 'N/A' }}
                                </span>
                                <span class="text-xs text-gray-500">
                                    {{ $b->programs_count }} Program
                                </span>
                            </div>

                            <h3 class="font-bold text-sm text-gray-900 mt-2">
                                {{ $b->name }}
                            </h3>
                            <p class="text-xs text-gray-500 mt-1 line-clamp-2">
                                {{ $b->description ?? '-' }}
                            </p>

                            <!-- Assigned Users -->
                            <div class="mt-4 pt-3 border-t border-gray-100">
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Penanggung Jawab</span>
                                    @can('perencanaan.bidang.edit')
                                        <button @click="assignModal = true" class="text-[11px] font-medium text-gray-700 hover:text-gray-900 underline">
                                            Atur
                                        </button>
                                    @endcan
                                </div>

                                <div class="flex flex-wrap gap-1">
                                    @forelse($b->users as $u)
                                        <span class="inline-block px-2 py-0.5 rounded text-[11px] bg-gray-100 text-gray-800">
                                            {{ $u->name }}
                                        </span>
                                    @empty
                                        <span class="text-xs text-gray-400 italic">Belum ada akun PIC</span>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
                            <a href="{{ route('perencanaan.program.index', ['bidang_id' => $b->id]) }}"
                               class="font-semibold text-gray-800 hover:underline">
                                Program Kerja &rarr;
                            </a>

                            <div class="space-x-1">
                                @can('perencanaan.bidang.edit')
                                    <button @click="editModal = true" class="px-2 py-1 text-gray-700 hover:bg-gray-100 rounded">
                                        Edit
                                    </button>
                                @endcan
                                @can('perencanaan.bidang.delete')
                                    @if($b->programs_count == 0)
                                        <form method="POST" action="{{ route('perencanaan.bidang.destroy', $b) }}" class="inline-block" onsubmit="return confirm('Hapus bidang ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2 py-1 text-gray-500 hover:text-gray-900 rounded">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                @endcan
                            </div>
                        </div>

                        <!-- Modal Assign Users -->
                        <div x-show="assignModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm" style="display: none;">
                            <div @click.outside="assignModal = false" class="bg-white rounded-xl max-w-md w-full p-6 border border-gray-200 text-left">
                                <div class="flex items-center justify-between pb-3 border-b border-gray-200">
                                    <div>
                                        <h3 class="text-sm font-bold text-gray-900">Atur Penanggung Jawab</h3>
                                        <p class="text-xs text-gray-500">{{ $b->name }}</p>
                                    </div>
                                    <button @click="assignModal = false" class="text-gray-400 hover:text-gray-700 text-lg font-bold">&times;</button>
                                </div>

                                <form method="POST" action="{{ route('perencanaan.bidang.assign-users', $b) }}" class="mt-3 space-y-3">
                                    @csrf
                                    <div class="max-h-56 overflow-y-auto space-y-2 border border-gray-200 rounded-lg p-3">
                                        @foreach($allUsers as $u)
                                            <label class="flex items-center space-x-2.5 cursor-pointer text-xs">
                                                <input type="checkbox" name="user_ids[]" value="{{ $u->id }}"
                                                       {{ $b->users->contains($u->id) ? 'checked' : '' }}
                                                       class="rounded text-gray-800 border-gray-300">
                                                <span class="text-gray-900 font-medium">{{ $u->name }}</span>
                                                <span class="text-gray-400 text-[10px]">({{ $u->roleNames() }})</span>
                                            </label>
                                        @endforeach
                                    </div>

                                    <div class="pt-2 flex justify-end space-x-2 border-t border-gray-200">
                                        <button type="button" @click="assignModal = false" class="px-3 py-1.5 text-xs text-gray-700">Batal</button>
                                        <button type="submit" class="px-4 py-1.5 text-xs font-semibold text-white bg-gray-900 rounded-lg">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Modal Edit Bidang -->
                        <div x-show="editModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm" style="display: none;">
                            <div @click.outside="editModal = false" class="bg-white rounded-xl max-w-md w-full p-6 border border-gray-200 text-left">
                                <div class="flex items-center justify-between pb-3 border-b border-gray-200">
                                    <h3 class="text-sm font-bold text-gray-900">Ubah Bidang</h3>
                                    <button @click="editModal = false" class="text-gray-400 hover:text-gray-700 text-lg font-bold">&times;</button>
                                </div>

                                <form method="POST" action="{{ route('perencanaan.bidang.update', $b) }}" class="mt-3 space-y-3">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Bidang</label>
                                        <input type="text" name="name" value="{{ $b->name }}" required class="w-full text-xs rounded-lg border-gray-300">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Kode Singkatan</label>
                                        <input type="text" name="code" value="{{ $b->code }}" class="w-full text-xs rounded-lg border-gray-300">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Deskripsi</label>
                                        <textarea name="description" rows="3" class="w-full text-xs rounded-lg border-gray-300">{{ $b->description }}</textarea>
                                    </div>
                                    <div class="pt-2 flex justify-end space-x-2 border-t border-gray-200">
                                        <button type="button" @click="editModal = false" class="px-3 py-1.5 text-xs text-gray-700">Batal</button>
                                        <button type="submit" class="px-4 py-1.5 text-xs font-semibold text-white bg-gray-900 rounded-lg">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>
                @empty
                    <div class="col-span-3 py-8 text-center text-gray-400 bg-white rounded-xl border border-gray-200">
                        Belum ada data bidang.
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
