<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center space-x-2 text-xs text-gray-500 mb-0.5">
                    <a href="{{ route('admin.users.index') }}" class="hover:underline">Pengguna</a>
                    <span>/</span>
                    <span class="text-gray-800 font-semibold">Tambah Pengguna</span>
                </div>
                <h2 class="font-bold text-xl text-gray-900 leading-tight">
                    {{ __('Tambah Pengguna Baru') }}
                </h2>
            </div>
            <a href="{{ route('admin.users.index') }}" class="px-3 py-1.5 rounded-lg border border-gray-300 hover:bg-gray-50 text-gray-700 text-xs font-semibold transition">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5">
                @csrf

                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <h3 class="font-bold text-sm text-gray-900 border-b border-gray-100 pb-2.5 mb-4">
                        1. Informasi Akun
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-xs font-semibold text-gray-700 mb-1">
                                Nama Lengkap <span class="text-gray-900">*</span>
                            </label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name') }}"
                                   required
                                   class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:ring-0 focus:border-gray-500 text-xs text-gray-800 transition"
                                   placeholder="Nama lengkap..." />
                            @error('name')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-semibold text-gray-700 mb-1">
                                Alamat Email <span class="text-gray-900">*</span>
                            </label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:ring-0 focus:border-gray-500 text-xs text-gray-800 transition"
                                   placeholder="email@pramukajabar.id" />
                            @error('email')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-xs font-semibold text-gray-700 mb-1">
                                Password <span class="text-gray-900">*</span>
                            </label>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   required
                                   class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:ring-0 focus:border-gray-500 text-xs text-gray-800 transition"
                                   placeholder="Minimal 8 karakter" />
                            @error('password')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold text-gray-700 mb-1">
                                Konfirmasi Password <span class="text-gray-900">*</span>
                            </label>
                            <input type="password"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   required
                                   class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:ring-0 focus:border-gray-500 text-xs text-gray-800 transition"
                                   placeholder="Ulangi password" />
                        </div>
                    </div>
                </div>

                <!-- Penugasan Peran (Role) -->
                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <h3 class="font-bold text-sm text-gray-900 border-b border-gray-100 pb-2.5 mb-4">
                        2. Penugasan Peran (Role)
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ($roles as $role)
                            <label class="flex items-start space-x-2.5 p-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition cursor-pointer">
                                <input type="checkbox"
                                       name="roles[]"
                                       value="{{ $role->id }}"
                                       {{ in_array($role->id, old('roles', [])) ? 'checked' : '' }}
                                       class="mt-0.5 rounded text-gray-900 border-gray-300 focus:ring-0" />
                                <div class="text-xs">
                                    <div class="font-semibold text-gray-900">{{ $role->name }}</div>
                                    @if ($role->description)
                                        <div class="text-gray-500 text-[11px] mt-0.5">{{ $role->description }}</div>
                                    @endif
                                    <div class="text-gray-400 text-[10px] mt-1">{{ $role->permissions_count }} Fitur Sistem</div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('roles')
                        <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                <!-- Penugasan Bidang (Khusus Pengurus Bidang) -->
                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <h3 class="font-bold text-sm text-gray-900 border-b border-gray-100 pb-2.5 mb-2">
                        3. Penugasan Bidang Kerja
                    </h3>
                    <p class="text-xs text-gray-500 mb-3">
                        Pilih bidang kerja yang ditugaskan kepada akun ini. Akun role bidang <strong>hanya dapat mengakses dan melihat data bidangnya sendiri</strong>.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        @foreach ($bidangs as $bidang)
                            <label class="flex items-start space-x-2.5 p-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition cursor-pointer">
                                <input type="checkbox"
                                       name="bidangs[]"
                                       value="{{ $bidang->id }}"
                                       {{ in_array($bidang->id, old('bidangs', [])) ? 'checked' : '' }}
                                       class="mt-0.5 rounded text-gray-900 border-gray-300 focus:ring-0" />
                                <div class="text-xs">
                                    <div class="font-semibold text-gray-900">{{ $bidang->name }}</div>
                                    @if ($bidang->code)
                                        <div class="text-gray-500 text-[10px] font-mono mt-0.5">Kode: {{ $bidang->code }}</div>
                                    @endif
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('bidangs')
                        <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>
                    <a href="{{ route('admin.users.index') }}" class="px-4 py-2 text-xs font-semibold text-gray-600 hover:text-gray-900">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2 bg-gray-900 hover:bg-gray-800 text-white font-semibold rounded-lg text-xs transition">
                        Simpan Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
