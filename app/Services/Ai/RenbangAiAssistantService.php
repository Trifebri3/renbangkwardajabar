<?php

namespace App\Services\Ai;

use App\Models\AiSetting;
use App\Models\AiUsageLog;
use Illuminate\Support\Facades\Auth;
use Throwable;

class RenbangAiAssistantService
{
    public function __construct(
        protected AiManager $aiManager
    ) {}

    /**
     * Jalankan asisten AI berbasis data aktual (source-grounded, anti-halusinasi).
     *
     * @param  string  $feature  data_assistant|analytics_assistant|report_assistant|evaluation_assistant|roadmap_assistant|writing_assistant
     * @param  array<string, mixed>  $groundingData
     * @param  list<string>  $dataSources
     * @return array{ok: bool, mode: string, content: string, data_sources: list<string>, warning: ?string, model: string}
     */
    public function assist(string $feature, string $instruction, array $groundingData, array $dataSources = []): array
    {
        $setting = AiSetting::current();
        $startedAt = microtime(true);

        $warning = null;
        if (empty($groundingData)) {
            $warning = 'Data sumber masih minim atau kosong. AI hanya memberikan panduan struktur dan tidak akan mengarang angka.';
        }

        $systemPrompt = $this->buildSystemPrompt($feature);
        $userPrompt = "INSTRUKSI PENGGUNA:\n{$instruction}\n\n"
            ."SUMBER DATA AKTUAL YANG TERSEDIA (JSON):\n"
            .json_encode($groundingData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            ."\n\nATURAN WAJIB:\n"
            ."1. Gunakan HANYA angka, nama program, bidang, dan fakta dari JSON di atas.\n"
            ."2. DILARANG KERAS mengarang angka, persentase, nama kegiatan, atau temuan di luar data sumber.\n"
            ."3. Jika data tidak mencukupi untuk menjawab sebagian permintaan, jelaskan keterbatasannya secara transparan.\n"
            ."4. Gunakan Bahasa Indonesia formal pemerintahan yang jelas, ringkas, dan terstruktur.\n"
            .'5. Hasil ini adalah DRAFT yang akan diperiksa dan diedit pengguna sebelum pengesahan.';

        if (! $setting->is_active || ! $setting->hasApiKey()) {
            $fallbackText = $this->buildGroundedFallback($feature, $instruction, $groundingData, $dataSources);
            $this->logUsage($setting, $feature, 0, 0, 'fallback', 'API Key belum diatur — menggunakan analisis terstruktur lokal.', $startedAt);

            return [
                'ok' => true,
                'mode' => 'local_grounded',
                'content' => $fallbackText,
                'data_sources' => $dataSources,
                'warning' => 'Mode Draft Terstruktur Lokal aktif (Gemini API Key belum diatur di Pengaturan AI). Seluruh angka bersumber langsung dari data aktual sistem.',
                'model' => 'local-grounded-engine',
            ];
        }

        try {
            $provider = $this->aiManager->resolve($setting);
            $result = $provider->generate($systemPrompt, $userPrompt);
            $this->logUsage($setting, $feature, $result['prompt_tokens'], $result['completion_tokens'], 'success', null, $startedAt);

            return [
                'ok' => true,
                'mode' => 'llm',
                'content' => $result['text'],
                'data_sources' => $dataSources,
                'warning' => $warning,
                'model' => $result['model'],
            ];
        } catch (Throwable $e) {
            $this->logUsage($setting, $feature, 0, 0, 'error', $e->getMessage(), $startedAt);
            $fallbackText = $this->buildGroundedFallback($feature, $instruction, $groundingData, $dataSources);

            return [
                'ok' => true,
                'mode' => 'fallback_after_error',
                'content' => $fallbackText,
                'data_sources' => $dataSources,
                'warning' => 'Koneksi LLM gagal ('.$e->getMessage().'). Sistem menampilkan draft berbasis data aktual secara lokal agar pekerjaan tetap berjalan.',
                'model' => 'local-fallback',
            ];
        }
    }

    protected function buildSystemPrompt(string $feature): string
    {
        return match ($feature) {
            'data_assistant' => 'Anda adalah Data Assistant RENBANG Management Center. Bantu memahami struktur dataset, kualitas data, anomali, missing value, dan langkah pembersihan hanya berdasarkan metadata dan sampel aktual.',
            'analytics_assistant' => 'Anda adalah Analytics Assistant RENBANG Management Center. Interpretasikan hasil statistik deskriptif, tren, komparasi, dan korelasi secara objektif tanpa mengarang angka baru.',
            'report_assistant' => 'Anda adalah Report Assistant RENBANG Management Center. Susun draft naskah laporan pemerintahan yang formal, terstruktur, dan akurat mengutip data aktual.',
            'evaluation_assistant' => 'Anda adalah Evaluation Assistant RENBANG Management Center. Bantu menyusun temuan evaluasi, analisis efektivitas/efisiensi, dan rekomendasi perbaikan berbasis bukti data.',
            'roadmap_assistant' => 'Anda adalah Roadmap Assistant RENBANG Management Center. Susun ringkasan strategis, fase, milestone, dan indikator keberhasilan berdasarkan data perencanaan aktual.',
            'writing_assistant' => 'Anda adalah Writing Assistant RENBANG Management Center. Perbaiki tata bahasa Indonesia formal, kejelasan struktur, dan keringkasan naskah tanpa mengubah fakta atau angka.',
            default => 'Anda adalah Asisten AI RENBANG Management Center yang akurat, objektif, dan selalu berbasis data aktual.',
        };
    }

    /**
     * Generator draft berbasis data aktual tanpa halusinasi ketika API Key belum diisi.
     *
     * @param  array<string, mixed>  $data
     * @param  list<string>  $sources
     */
    protected function buildGroundedFallback(string $feature, string $instruction, array $data, array $sources): string
    {
        $lines = [];
        $lines[] = '=== DRAFT BERBASIS DATA AKTUAL ('.strtoupper(str_replace('_', ' ', $feature)).') ===';

        if (! empty($sources)) {
            $lines[] = 'Sumber Data: '.implode('; ', $sources);
        }

        if (isset($data['kpis']) && is_array($data['kpis'])) {
            $kpis = $data['kpis'];
            $lines[] = '';
            $lines[] = '1. Ringkasan Capaian Aktual:';
            $lines[] = '- Total Program: '.($kpis['total_program'] ?? 0).' program | Total Kegiatan: '.($kpis['total_kegiatan'] ?? 0).' kegiatan.';
            $lines[] = '- Kepatuhan Pelaporan: '.($kpis['sudah_lapor'] ?? 0).' terlapor ('.($kpis['persen_progres'] ?? 0).'%), '.($kpis['belum_lapor'] ?? 0).' belum lapor.';
            $lines[] = '- Anggaran Usulan: Rp '.number_format((float) ($kpis['total_usulan'] ?? 0), 0, ',', '.').' | Plafon NPHD: Rp '.number_format((float) ($kpis['total_nphd'] ?? 0), 0, ',', '.').'.';
            $lines[] = '- Realisasi Penyerapan: Rp '.number_format((float) ($kpis['total_realisasi'] ?? 0), 0, ',', '.').' ('.($kpis['persen_penyerapan'] ?? 0).'%) | Sisa Anggaran: Rp '.number_format((float) ($kpis['sisa_anggaran'] ?? 0), 0, ',', '.').'.';
            $lines[] = '- Peserta: '.number_format((int) ($kpis['realisasi_peserta'] ?? 0), 0, ',', '.').' dari target '.number_format((int) ($kpis['target_peserta'] ?? 0), 0, ',', '.').' orang ('.($kpis['persen_peserta'] ?? 0).'%).';
        }

        if (isset($data['insights']) && is_array($data['insights'])) {
            $lines[] = '';
            $lines[] = '2. Temuan Analisis Data Aktual:';
            foreach ($data['insights'] as $insight) {
                $lines[] = '- '.$insight;
            }
        }

        if (isset($data['quality']) && is_array($data['quality'])) {
            $q = $data['quality'];
            $lines[] = '';
            $lines[] = '2. Ringkasan Kualitas Dataset:';
            $lines[] = '- Jumlah Baris: '.($q['row_count'] ?? 0).' | Kolom: '.($q['column_count'] ?? 0).' | Skor Kualitas: '.($q['quality_score'] ?? 0).'%.';
            $lines[] = '- Missing Values: '.($q['missing_count'] ?? 0).' sel | Duplikat: '.($q['duplicate_count'] ?? 0).' baris.';
            foreach (array_slice((array) ($q['issues'] ?? []), 0, 5) as $issue) {
                $lines[] = '- Perhatian: '.$issue;
            }
        }

        if (isset($data['limitations']) && is_array($data['limitations']) && ! empty($data['limitations'])) {
            $lines[] = '';
            $lines[] = 'Keterbatasan Data:';
            foreach ($data['limitations'] as $lim) {
                $lines[] = '- '.$lim;
            }
        }

        if ($feature === 'writing_assistant' && isset($data['original_text'])) {
            $cleanText = trim(preg_replace('/\s+/', ' ', (string) $data['original_text']) ?? '');
            $lines[] = '';
            $lines[] = 'Hasil Penyempurnaan Struktur Teks:';
            $lines[] = $cleanText !== '' ? $cleanText : '(Teks sumber kosong)';
        }

        $lines[] = '';
        $lines[] = 'Rekomendasi Tindak Lanjut:';
        $lines[] = '- Lakukan verifikasi silang terhadap kegiatan yang belum menyelesaikan pelaporan realisasi.';
        $lines[] = '- Pastikan seluruh dataset telah melewati proses validasi dan pembersihan sebelum dijadikan lampiran laporan resmi.';
        $lines[] = '- Periksa dan sesuaikan naskah draft ini sebelum diajukan untuk persetujuan pimpinan.';

        return implode("\n", $lines);
    }

    protected function logUsage(
        AiSetting $setting,
        string $feature,
        int $promptTokens,
        int $completionTokens,
        string $status,
        ?string $errorMessage,
        float $startedAt
    ): void {
        AiUsageLog::create([
            'user_id' => Auth::id(),
            'provider' => $setting->provider,
            'model' => $setting->model,
            'feature' => $feature,
            'prompt_tokens' => $promptTokens,
            'completion_tokens' => $completionTokens,
            'status' => $status,
            'error_message' => $errorMessage,
            'duration_ms' => (int) round((microtime(true) - $startedAt) * 1000),
        ]);
    }
}
