<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\AiSetting;
use App\Models\AiUsageLog;
use App\Models\RenbangAuditLog;
use App\Services\Ai\AiManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\View\View;
use Throwable;

class AiSettingController extends Controller
{
    public function __construct(
        protected AiManager $aiManager
    ) {}

    /**
     * Tampilkan halaman Pengaturan AI / LLM di Settings aplikasi utama.
     */
    public function index(): View
    {
        $setting = AiSetting::current();
        $usageLogs = AiUsageLog::with('user')->latest()->limit(30)->get();

        $usageStats = [
            'total_calls' => AiUsageLog::count(),
            'success_calls' => AiUsageLog::where('status', 'success')->count(),
            'error_calls' => AiUsageLog::where('status', 'error')->count(),
            'total_tokens' => (int) AiUsageLog::sum('prompt_tokens') + (int) AiUsageLog::sum('completion_tokens'),
        ];

        return view('admin.ai-settings.index', compact('setting', 'usageLogs', 'usageStats'));
    }

    /**
     * Simpan konfigurasi provider AI dan API key terenkripsi (server-side only).
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'provider' => ['required', 'in:gemini,openai_compatible'],
            'model' => ['required', 'string', 'max:100'],
            'endpoint_url' => ['nullable', 'url', 'max:255'],
            'api_key' => ['nullable', 'string', 'max:300'],
            'clear_api_key' => ['nullable', 'boolean'],
            'temperature' => ['required', 'numeric', 'min:0', 'max:2'],
            'max_tokens' => ['required', 'integer', 'min:128', 'max:16384'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $setting = AiSetting::current();

        $updateData = [
            'provider' => $validated['provider'],
            'model' => $validated['model'],
            'endpoint_url' => $validated['endpoint_url'] ?? null,
            'temperature' => $validated['temperature'],
            'max_tokens' => $validated['max_tokens'],
            'is_active' => (bool) ($validated['is_active'] ?? false),
            'updated_by' => Auth::id(),
        ];

        if (! empty($validated['clear_api_key'])) {
            $updateData['api_key_encrypted'] = null;
        } elseif (! empty($validated['api_key'])) {
            $updateData['api_key_encrypted'] = Crypt::encryptString(trim($validated['api_key']));
        }

        $setting->update($updateData);

        RenbangAuditLog::record(
            'ai_settings_updated',
            $setting,
            'Konfigurasi AI diperbarui (Provider: '.$setting->provider.', Model: '.$setting->model.')'
        );

        return back()->with('success', 'Pengaturan AI berhasil disimpan secara aman di server.');
    }

    /**
     * Uji koneksi ke provider AI yang aktif.
     */
    public function testConnection(): RedirectResponse
    {
        $setting = AiSetting::current();
        $startedAt = microtime(true);

        try {
            $provider = $this->aiManager->resolve($setting);
            $result = $provider->testConnection();

            $setting->update([
                'last_tested_at' => now(),
                'last_test_status' => $result['ok'] ? 'success' : 'error',
                'last_test_message' => $result['message'],
            ]);

            AiUsageLog::create([
                'user_id' => Auth::id(),
                'provider' => $setting->provider,
                'model' => $result['model'],
                'feature' => 'connection_test',
                'status' => $result['ok'] ? 'success' : 'error',
                'duration_ms' => (int) round((microtime(true) - $startedAt) * 1000),
            ]);

            return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
        } catch (Throwable $e) {
            $setting->update([
                'last_tested_at' => now(),
                'last_test_status' => 'error',
                'last_test_message' => $e->getMessage(),
            ]);

            AiUsageLog::create([
                'user_id' => Auth::id(),
                'provider' => $setting->provider,
                'model' => $setting->model,
                'feature' => 'connection_test',
                'status' => 'error',
                'error_message' => $e->getMessage(),
                'duration_ms' => (int) round((microtime(true) - $startedAt) * 1000),
            ]);

            return back()->with('error', 'Uji koneksi gagal: '.$e->getMessage());
        }
    }
}
