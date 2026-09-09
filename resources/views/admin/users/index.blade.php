<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl text-gray-900 leading-tight">
                    {{ __('Manajemen Pengguna') }}
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Kelola akun pengguna dan penugasan peran (role)
                </p>
            </div>
            @can('users.create')
                <div>
                    <a href="{{ route('admin.users.create') }}" class="inline-flex items-center px-3.5 py-1.5 bg-gray-900 hover:bg-gray-800 text-white font-semibold rounded-lg text-xs transition">
                        + Tambah Pengguna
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
                    <h3 class="font-bold text-gray-900 text-sm">Daftar Pengguna ({{ $users->total() }})</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-gray-700 border-collapse">
                        <thead class="bg-gray-50 text-gray-600 font-semibold text-[11px] border-b border-gray-200">
                            <tr>
                                <th scope="col" class="px-5 py-3">Nama Pengguna</th>
                                <th scope="col" class="px-5 py-3">Email</th>
                                <th scope="col" class="px-5 py-3">Peran (Role)</th>
                                <th scope="col" class="px-5 py-3">Bidang Penugasan</th>
                                <th scope="col" class="px-5 py-3">Tanggal Dibuat</th>
                                <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($users as $user)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-5 py-3.5 font-bold text-gray-900">
                                        {{ $user->name }}
                                        @if ($user->id === auth()->id())
                                            <span class="inline-block px-1.5 py-0.5 rounded text-[9px] font-bold bg-gray-200 text-gray-800 ml-1">
                                                ANDA
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-gray-600 font-mono text-[11px]">
                                        {{ $user->email }}
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <div class="flex flex-wrap gap-1">
                                            @forelse ($user->roles as $role)
                                                <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold bg-gray-100 text-gray-800 border border-gray-200">
                                                    {{ $role->name }}
                                                </span>
                                            @empty
                                                <span class="text-gray-400 italic text-[11px]">Tanpa Peran</span>
                                            @endforelse
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        @if($user->hasRole(['admin', 'pimpinan-kwarda', 'staf-renbang']))
                                            <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                                Akses Seluruh Bidang
                                            </span>
                                        @elseif($user->bidangs->isNotEmpty())
                                            <div class="flex flex-wrap gap-1">
                                                @foreach($user->bidangs as $b)
                                                    <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                        {{ $b->name }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-gray-400 italic text-[11px]">Belum Ditugaskan</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-gray-500 font-mono text-[11px]">
                                        {{ $user->created_at->format('d M Y') }}
                                    </td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-1.5">
                                        @if ($user->id !== auth()->id())
                                            <form action="{{ route('admin.impersonate', $user) }}" method="POST" class="inline-block">
                                                @csrf
                                                <button type="submit"
                                                        class="px-2.5 py-1 text-xs font-bold text-amber-900 bg-amber-100 hover:bg-amber-200 border border-amber-300 rounded-lg shadow-2xs transition"
                                                        title="Login Sebagai Pengguna Ini">
                                                    Impersonate
                                                </button>
                                            </form>
                                        @endif

                                        @can('users.edit')
                                            <a href="{{ route('admin.users.edit', $user) }}" class="px-2.5 py-1 text-xs font-medium text-gray-800 hover:bg-gray-100 rounded transition">
                                                Ubah
                                            </a>
                                        @endcan

                                        @can('users.delete')
                                            @if ($user->id !== auth()->id())
                                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus akun pengguna ini?');">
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
                                    <td colspan="5" class="px-5 py-6 text-center text-gray-400">
                                        Belum ada data pengguna.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($users->hasPages())
                    <div class="px-5 py-3 border-t border-gray-200">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
