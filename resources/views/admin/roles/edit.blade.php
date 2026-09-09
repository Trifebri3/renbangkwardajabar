<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center space-x-2 text-xs text-gray-500 mb-0.5">
                    <a href="{{ route('admin.roles.index') }}" class="hover:underline">Role & Hak Akses</a>
                    <span>/</span>
                    <span class="text-gray-800 font-semibold">Ubah Role: {{ $role->name }}</span>
                </div>
                <h2 class="font-bold text-xl text-gray-900 leading-tight">
                    {{ __('Ubah Role & Hak Akses Fitur') }}
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Perbarui nama peran atau sesuaikan checklist izin fitur sistem
                </p>
            </div>
            <a href="{{ route('admin.roles.index') }}" class="px-3 py-1.5 rounded-lg border border-gray-300 hover:bg-gray-50 text-gray-700 text-xs font-semibold transition">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('admin.roles.update', $role) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <!-- Informasi Dasar Role -->
                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <h3 class="font-bold text-sm text-gray-900 border-b border-gray-100 pb-2.5 mb-4">
                        1. Informasi Role
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-xs font-semibold text-gray-700 mb-1">
                                Nama Role / Peran <span class="text-gray-900">*</span>
                            </label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $role->name) }}"
                                   required
                                   {{ $role->is_system ? 'readonly' : '' }}
                                   class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:ring-0 focus:border-gray-500 text-xs text-gray-800 transition {{ $role->is_system ? 'bg-gray-100 cursor-not-allowed' : '' }}" />
                            @if ($role->is_system)
                                <p class="text-[11px] text-gray-500 mt-1">Role sistem bawaan (nama tidak dapat diubah).</p>
                            @else
                                <p class="text-[11px] text-gray-400 mt-1">Bebas diubah sesuai kebutuhan organisasi.</p>
                            @endif
                            @error('name')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="description" class="block text-xs font-semibold text-gray-700 mb-1">
                                Deskripsi (Opsional)
                            </label>
                            <input type="text"
                                   id="description"
                                   name="description"
                                   value="{{ old('description', $role->description) }}"
                                   class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:ring-0 focus:border-gray-500 text-xs text-gray-800 transition" />
                            @error('description')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Checklist Hak Akses Fitur -->
                <div class="bg-white rounded-xl border border-gray-200 p-5">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between border-b border-gray-100 pb-3 mb-4 gap-2">
                        <h3 class="font-bold text-sm text-gray-900">
                            2. Checklist Hak Akses Fitur Sistem
                        </h3>
                        <div class="flex items-center space-x-2">
                            <button type="button" onclick="toggleAllPermissions(true)" class="text-xs font-medium px-2.5 py-1 rounded bg-gray-100 hover:bg-gray-200 text-gray-800 transition">
                                Pilih Semua
                            </button>
                            <button type="button" onclick="toggleAllPermissions(false)" class="text-xs font-medium px-2.5 py-1 rounded bg-gray-100 hover:bg-gray-200 text-gray-800 transition">
                                Kosongkan
                            </button>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @foreach ($modules as $moduleName => $permissions)
                            <div class="border border-gray-200 rounded-lg overflow-hidden">
                                <div class="bg-gray-50 px-4 py-2.5 flex items-center justify-between border-b border-gray-200">
                                    <div class="font-bold text-xs text-gray-800">
                                        Modul: {{ $moduleName }} ({{ count($permissions) }} Fitur)
                                    </div>
                                    <button type="button"
                                            onclick="toggleModule('module-{{ Str::slug($moduleName) }}')"
                                            class="text-xs text-gray-700 hover:underline font-medium">
                                        Pilih Modul Ini
                                    </button>
                                </div>

                                <div class="p-4 grid grid-cols-1 md:grid-cols-2 gap-3 bg-white module-{{ Str::slug($moduleName) }}">
                                    @foreach ($permissions as $perm)
                                        <label class="flex items-start space-x-2.5 p-2.5 rounded-lg border border-gray-100 hover:bg-gray-50 transition cursor-pointer">
                                            <input type="checkbox"
                                                   name="permissions[]"
                                                   value="{{ $perm->id }}"
                                                   {{ in_array($perm->id, old('permissions', $currentPermissionIds ?? $rolePermissionIds ?? [])) ? 'checked' : '' }}
                                                   class="mt-0.5 rounded text-gray-900 border-gray-300 focus:ring-0 perm-checkbox" />
                                            <div class="text-xs">
                                                <div class="font-semibold text-gray-900">{{ $perm->name }}</div>
                                                <div class="text-gray-400 text-[10px] font-mono mt-0.5">{{ $perm->slug }}</div>
                                                @if ($perm->description)
                                                    <div class="text-gray-500 text-[11px] mt-0.5">{{ $perm->description }}</div>
                                                @endif
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex items-center justify-end space-x-3 pt-2">
                    <a href="{{ route('admin.roles.index') }}" class="px-4 py-2 text-xs font-semibold text-gray-600 hover:text-gray-900">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2 bg-gray-900 hover:bg-gray-800 text-white font-semibold rounded-lg text-xs transition">
                        Perbarui Role & Hak Akses
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleAllPermissions(check) {
            document.querySelectorAll('.perm-checkbox').forEach(function(checkbox) {
                checkbox.checked = check;
            });
        }

        function toggleModule(className) {
            var checkboxes = document.querySelectorAll('.' + className + ' .perm-checkbox');
            var allChecked = Array.from(checkboxes).every(function(cb) { return cb.checked; });
            checkboxes.forEach(function(cb) {
                cb.checked = !allChecked;
            });
        }
    </script>
</x-app-layout>
