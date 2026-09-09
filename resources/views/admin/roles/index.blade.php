<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl text-gray-900 leading-tight">
                    {{ __('Role & Hak Akses') }}
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Buat peran dengan nama bebas serta atur checklist izin fitur sistem
                </p>
            </div>
            @can('roles.create')
                <div>
                    <a href="{{ route('admin.roles.create') }}" class="inline-flex items-center px-3.5 py-1.5 bg-gray-900 hover:bg-gray-800 text-white font-semibold rounded-lg text-xs transition">
                        + Tambah Role Baru
                    </a>
                </div>
            @endcan
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            @if (session('success'))
                <div class="p-3.5 rounded-lg bg-gray-100 border border-gray-300 text-gray-900 text-xs font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="p-3.5 rounded-lg bg-gray-100 border border-gray-300 text-gray-900 text-xs font-medium">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="font-bold text-gray-900 text-sm">Daftar Role Aktif ({{ $roles->count() }})</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-gray-700 border-collapse">
                        <thead class="bg-gray-50 text-gray-600 font-semibold text-[11px] border-b border-gray-200">
                            <tr>
                                <th scope="col" class="px-5 py-3">Nama Role</th>
                                <th scope="col" class="px-5 py-3">Deskripsi</th>
                                <th scope="col" class="px-5 py-3 text-center">Pengguna</th>
                                <th scope="col" class="px-5 py-3">Cakupan Izin Fitur</th>
                                <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($roles as $role)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-5 py-3.5">
                                        <div class="font-bold text-gray-900 text-sm flex items-center gap-2">
                                            {{ $role->name }}
                                            @if ($role->is_system)
                                                <span class="inline-block px-1.5 py-0.5 rounded text-[9px] font-bold bg-gray-200 text-gray-800">
                                                    SYSTEM
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-[10px] text-gray-400 font-mono mt-0.5">slug: {{ $role->slug }}</div>
                                    </td>
                                    <td class="px-5 py-3.5 text-xs text-gray-600 max-w-xs">
                                        {{ $role->description ?: '-' }}
                                    </td>
                                    <td class="px-5 py-3.5 text-center">
                                        <span class="inline-block px-2 py-0.5 rounded text-xs bg-gray-100 text-gray-800 font-medium">
                                            {{ $role->users_count }} User
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-1.5 flex-wrap max-w-md">
                                            <span class="inline-block px-2 py-0.5 rounded text-xs font-semibold bg-gray-100 text-gray-800 border border-gray-200">
                                                {{ $role->permissions_count }} Fitur
                                            </span>
                                            @foreach ($role->permissions->take(3) as $p)
                                                <span class="inline-block text-[11px] px-2 py-0.5 rounded bg-gray-50 text-gray-600 border border-gray-100">
                                                    {{ $p->name }}
                                                </span>
                                            @endforeach
                                            @if ($role->permissions_count > 3)
                                                <span class="text-[10px] text-gray-400">+{{ $role->permissions_count - 3 }} lainnya</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-1">
                                        @can('roles.edit')
                                            <a href="{{ route('admin.roles.edit', $role) }}" class="px-2.5 py-1 text-xs font-medium text-gray-800 hover:bg-gray-100 rounded transition">
                                                Ubah
                                            </a>
                                        @endcan

                                        @can('roles.delete')
                                            @if (!$role->is_system && $role->users_count === 0)
                                                <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus role ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-2 py-1 text-xs text-gray-500 hover:text-gray-900 rounded transition">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-6 text-center text-gray-400">
                                        Belum ada role terdaftar.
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
