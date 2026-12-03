<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-bold text-xl text-gray-900 leading-tight">
                    Pengaturan AI / LLM Integration
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Konfigurasi provider AI (prioritas Gemini API), API key terenkripsi server-side, parameter model, uji koneksi, dan log penggunaan.
                </p>
            </div>
            <a href="{{ route('renbang.monitoring.index') }}" class="inline-flex items-center px-3.5 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">
                Buka RENBANG Management Center &rarr;
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-semibold">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-900 text-xs font-semibold">{{ session('error') }}</div>
            @endif

            <!-- KPI Usage -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl p-4 border border-gray-200">
                    <div class="text-[10px] font-bold uppercase text-gray-400">Status API Key</div>
                    <div class="text-sm font-bold mt-1 {{ $setting->hasApiKey() ? 'text-emerald-700' : 'text-amber-600' }}">
                        {{ $setting->hasApiKey() ? 'Terkonfigurasi' : 'Belum Diatur' }}
                    </div>
                    <div class="text-[11px] text-gray-500 mt-0.5 font-mono">{{ $setting->masked_api_key }}</div>
                </div>
                <div class="bg-white rounded-xl p-4 border border-gray-200">
                    <div class="text-[10px] font-bold uppercase text-gray-400">Total Permintaan AI</div>
                    <div class="text-2xl font-bold text-gray-900 mt-1">{{ $usageStats['total_calls'] }}</div>
                </div>
                <div class="bg-white rounded-xl p-4 border border-gray-200">
                    <div class="text-[10px] font-bold uppercase text-gray-400">Sukses / Error</div>
                    <div class="text-2xl font-bold text-gray-900 mt-1">
                        <span class="text-emerald-700">{{ $usageStats['success_calls'] }}</span> /
                        <span class="text-red-600">{{ $usageStats['error_calls'] }}</span>
                    </div>
                </div>
                <div class="bg-white rounded-xl p-4 border border-gray-200">
                    <div class="text-[10px] font-bold uppercase text-gray-400">Total Token Terpakai</div>
                    <div class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($usageStats['total_tokens'], 0, ',', '.') }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Form Konfigurasi AI -->
                <div class="bg-white rounded-xl border border-gray-200 p-5 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-gray-900">Konfigurasi Provider</h3>
                        <form method="POST" action="{{ route('admin.ai-settings.test') }}">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold">
                                Uji Koneksi
                            </button>
                        </form>
                    </div>

                    @if($setting->last_tested_at)
                        <div class="p-3 rounded-lg text-xs {{ $setting->last_test_status === 'success' ? 'bg-emerald-50 text-emerald-900 border border-emerald-200' : 'bg-red-50 text-red-900 border border-red-200' }}">
                            <strong>Tes Terakhir ({{ $setting->last_tested_at->format('d/m/Y H:i') }}):</strong> {{ $setting->last_test_message }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.ai-settings.update') }}" class="space-y-3 text-xs">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block font-semibold text-gray-700 mb-1">AI Provider</label>
                            <select name="provider" class="w-full rounded-lg border-gray-300 text-xs">
                                <option value="gemini" {{ $setting->provider === 'gemini' ? 'selected' : '' }}>Google Gemini API (Prioritas / Default)</option>
                                <option value="openai_compatible" {{ $setting->provider === 'openai_compatible' ? 'selected' : '' }}>OpenAI-Compatible Provider</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold text-gray-700 mb-1">Model</label>
                            <input type="text" name="model" value="{{ $setting->model }}" required placeholder="gemini-2.5-flash" class="w-full rounded-lg border-gray-300 text-xs">
                            <p class="text-[10px] text-gray-400 mt-0.5">Contoh Gemini: `gemini-2.5-flash`, `gemini-2.5-pro`</p>
                        </div>

                        <div>
                            <label class="block font-semibold text-gray-700 mb-1">API Key Baru (Disimpan Terenkripsi di Server)</label>
                            <input type="password" name="api_key" placeholder="Biarkan kosong jika tidak ingin mengganti" autocomplete="new-password" class="w-full rounded-lg border-gray-300 text-xs">
                            <p class="text-[10px] text-gray-400 mt-0.5">Fallback otomatis ke `.env` (`GEMINI_API_KEY`). Tidak pernah dikirim ke browser.</p>
                        </div>

                        <div>
                            <label class="block font-semibold text-gray-700 mb-1">Custom Endpoint URL (Opsional untuk OpenAI-Compatible)</label>
                            <input type="url" name="endpoint_url" value="{{ $setting->endpoint_url }}" placeholder="https://api.openai.com/v1/chat/completions" class="w-full rounded-lg border-gray-300 text-xs">
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block font-semibold text-gray-700 mb-1">Temperature</label>
                                <input type="number" step="0.05" min="0" max="2" name="temperature" value="{{ $setting->temperature }}" required class="w-full rounded-lg border-gray-300 text-xs">
                            </div>
                            <div>
                                <label class="block font-semibold text-gray-700 mb-1">Max Tokens</label>
                                <input type="number" min="128" max="16384" name="max_tokens" value="{{ $setting->max_tokens }}" required class="w-full rounded-lg border-gray-300 text-xs">
                            </div>
                        </div>

                        <label class="flex items-center gap-2 pt-1">
                            <input type="checkbox" name="is_active" value="1" {{ $setting->is_active ? 'checked' : '' }} class="rounded text-slate-900">
                            <span class="font-semibold text-gray-700">Aktifkan Asisten AI di RENBANG</span>
                        </label>

                        <label class="flex items-center gap-2 text-red-700">
                            <input type="checkbox" name="clear_api_key" value="1" class="rounded text-red-600">
                            <span>Hapus API Key tersimpan di database</span>
                        </label>

                        <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-gray-900 hover:bg-gray-800 text-white font-bold">
                            Simpan Pengaturan AI
                        </button>
                    </form>
                </div>

                <!-- Monitoring Penggunaan AI -->
                <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-200">
                        <h3 class="text-sm font-bold text-gray-900">Log Pemakaian AI &amp; Monitoring API</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left">
                            <thead class="bg-gray-50 text-gray-500 uppercase text-[10px] font-bold border-b border-gray-200">
                                <tr>
                                    <th class="py-2.5 px-4">Waktu</th>
                                    <th class="py-2.5 px-4">Pengguna</th>
                                    <th class="py-2.5 px-4">Fitur</th>
                                    <th class="py-2.5 px-4">Model</th>
                                    <th class="py-2.5 px-4 text-center">Token</th>
                                    <th class="py-2.5 px-4 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($usageLogs as $log)
                                    <tr>
                                        <td class="py-2.5 px-4 text-gray-500">{{ $log->created_at->format('d/m H:i') }}</td>
                                        <td class="py-2.5 px-4 font-semibold">{{ $log->user?->name ?? 'Sistem' }}</td>
                                        <td class="py-2.5 px-4">{{ $log->feature }}</td>
                                        <td class="py-2.5 px-4 font-mono text-[11px]">{{ $log->model }}</td>
                                        <td class="py-2.5 px-4 text-center">{{ $log->prompt_tokens + $log->completion_tokens }}</td>
                                        <td class="py-2.5 px-4 text-center">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $log->status === 'success' ? 'bg-emerald-100 text-emerald-800' : ($log->status === 'fallback' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800') }}">
                                                {{ $log->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="py-8 text-center text-gray-400">Belum ada aktivitas penggunaan AI.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
