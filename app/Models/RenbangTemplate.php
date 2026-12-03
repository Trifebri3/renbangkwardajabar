<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class RenbangTemplate extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'type',
        'category',
        'description',
        'page_settings',
        'branding',
        'sections',
        'is_system',
        'created_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'page_settings' => 'array',
            'branding' => 'array',
            'sections' => 'array',
            'is_system' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (RenbangTemplate $template): void {
            if (empty($template->slug)) {
                $template->slug = Str::slug($template->name).'-'.strtolower(Str::random(5));
            }
        });
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Pastikan template bawaan sistem (Template Library) selalu tersedia.
     */
    public static function ensureSystemTemplates(): void
    {
        if (static::where('is_system', true)->count() >= 7) {
            return;
        }

        $defaultBranding = [
            'organization_name' => 'Kwartir Daerah Gerakan Pramuka Jawa Barat',
            'unit_name' => 'Badan Perencanaan dan Pengembangan (RENBANG)',
            'logo_path' => 'logo.png',
            'primary_color' => '#0F172A',
            'secondary_color' => '#0D9488',
            'font_family' => 'DejaVu Sans, Arial, sans-serif',
            'address' => 'Jl. Cikutra No. 276A, Neglasari, Kec. Cibeunying Kaler, Kota Bandung, Jawa Barat 40124',
        ];

        $defaultPortrait = [
            'orientation' => 'portrait',
            'paper_size' => 'a4',
            'margin_top' => 15,
            'margin_right' => 15,
            'margin_bottom' => 15,
            'margin_left' => 15,
            'header_text' => 'RENBANG Management Center — Kwarda Jawa Barat',
            'footer_text' => 'Dokumen Resmi Perencanaan, Monitoring & Evaluasi',
            'show_page_numbers' => true,
            'spacing' => 'normal',
        ];

        $defaultLandscape = array_merge($defaultPortrait, ['orientation' => 'landscape']);

        $templates = [
            [
                'slug' => 'tpl-executive-summary-report',
                'name' => 'Executive Summary Report',
                'type' => 'report',
                'category' => 'Eksekutif',
                'description' => 'Ringkasan eksekutif untuk pimpinan dengan KPI utama, temuan strategis, dan rekomendasi.',
                'page_settings' => $defaultPortrait,
                'branding' => $defaultBranding,
                'sections' => [
                    ['id' => 'sec-cover', 'type' => 'cover', 'title' => 'Halaman Sampul', 'content' => 'Laporan Ringkasan Eksekutif Kinerja Program & Anggaran'],
                    ['id' => 'sec-exec', 'type' => 'executive_summary', 'title' => 'Ringkasan Eksekutif', 'content' => 'Ringkasan capaian utama program, penyerapan anggaran, dan indikator kinerja periode berjalan.'],
                    ['id' => 'sec-kpi', 'type' => 'kpi_card', 'title' => 'Indikator Kinerja Utama (KPI)', 'content' => 'Metrik otomatis dari data aktual sistem RENBANG.'],
                    ['id' => 'sec-chart', 'type' => 'chart', 'title' => 'Visualisasi Capaian & Serapan', 'content' => 'Perbandingan anggaran dan realisasi antar bidang pelaksana.'],
                    ['id' => 'sec-findings', 'type' => 'callout', 'title' => 'Temuan Utama', 'content' => 'Poin temuan kunci berdasarkan analisis data aktual.'],
                    ['id' => 'sec-rec', 'type' => 'paragraph', 'title' => 'Rekomendasi Strategis', 'content' => 'Langkah tindak lanjut yang direkomendasikan untuk periode berikutnya.'],
                    ['id' => 'sec-sign', 'type' => 'signature_block', 'title' => 'Lembar Pengesahan', 'content' => 'Pengesahan pimpinan organisasi.'],
                ],
            ],
            [
                'slug' => 'tpl-program-monitoring-report',
                'name' => 'Program Monitoring Report',
                'type' => 'report',
                'category' => 'Monitoring',
                'description' => 'Laporan pemantauan progres program, kegiatan, serapan anggaran, dan status keterlambatan.',
                'page_settings' => $defaultLandscape,
                'branding' => $defaultBranding,
                'sections' => [
                    ['id' => 'sec-cover', 'type' => 'cover', 'title' => 'Halaman Sampul', 'content' => 'Laporan Monitoring Pelaksanaan Program & Kegiatan'],
                    ['id' => 'sec-intro', 'type' => 'paragraph', 'title' => 'Pendahuluan', 'content' => 'Latar belakang, ruang lingkup, dan tujuan monitoring pelaksanaan program kerja.'],
                    ['id' => 'sec-kpi', 'type' => 'kpi_card', 'title' => 'Ringkasan Progres & Anggaran', 'content' => 'Ikhtisar kepatuhan pelaporan, penyerapan anggaran, dan capaian peserta.'],
                    ['id' => 'sec-table', 'type' => 'table', 'title' => 'Matriks Monitoring Program & Kegiatan', 'content' => 'Tabel aktual seluruh program dan kegiatan pada periode terpilih.'],
                    ['id' => 'sec-conc', 'type' => 'paragraph', 'title' => 'Kesimpulan & Tindak Lanjut', 'content' => 'Kesimpulan pemantauan dan daftar aksi percepatan.'],
                    ['id' => 'sec-sign', 'type' => 'signature_block', 'title' => 'Pengesahan', 'content' => 'Tanda tangan pejabat berwenang.'],
                ],
            ],
            [
                'slug' => 'tpl-data-analysis-report',
                'name' => 'Data Analysis & Quality Report',
                'type' => 'report',
                'category' => 'Analisis Data',
                'description' => 'Laporan terstruktur hasil pengelolaan dataset, asesmen kualitas data, analisis statistik, dan insight.',
                'page_settings' => $defaultPortrait,
                'branding' => $defaultBranding,
                'sections' => [
                    ['id' => 'sec-cover', 'type' => 'cover', 'title' => 'Halaman Sampul', 'content' => 'Laporan Pengolahan & Analisis Data RENBANG'],
                    ['id' => 'sec-toc', 'type' => 'toc', 'title' => 'Daftar Isi', 'content' => 'Daftar bagian dokumen otomatis.'],
                    ['id' => 'sec-method', 'type' => 'paragraph', 'title' => 'Metodologi Pengolahan Data', 'content' => 'Tahapan pengumpulan, validasi, pembersihan, dan analisis statistik data.'],
                    ['id' => 'sec-overview', 'type' => 'kpi_card', 'title' => 'Gambaran Umum & Kualitas Dataset', 'content' => 'Ringkasan kelengkapan, validitas, konsistensi, dan duplikasi data.'],
                    ['id' => 'sec-analysis', 'type' => 'table', 'title' => 'Hasil Analisis Statistik', 'content' => 'Statistik deskriptif, tren, dan perbandingan variabel utama.'],
                    ['id' => 'sec-findings', 'type' => 'callout', 'title' => 'Insight & Temuan Utama', 'content' => 'Interpretasi objektif berbasis data aktual.'],
                    ['id' => 'sec-rec', 'type' => 'paragraph', 'title' => 'Rekomendasi Kebijakan', 'content' => 'Rekomendasi operasional berbasis bukti data.'],
                ],
            ],
            [
                'slug' => 'tpl-program-evaluation-report',
                'name' => 'Program Evaluation Report',
                'type' => 'report',
                'category' => 'Evaluasi',
                'description' => 'Laporan evaluasi efektivitas, efisiensi anggaran, kendala, faktor pendukung, dan rekomendasi perbaikan.',
                'page_settings' => $defaultPortrait,
                'branding' => $defaultBranding,
                'sections' => [
                    ['id' => 'sec-cover', 'type' => 'cover', 'title' => 'Halaman Sampul', 'content' => 'Laporan Evaluasi Kinerja Program & Kegiatan'],
                    ['id' => 'sec-exec', 'type' => 'executive_summary', 'title' => 'Ringkasan Eksekutif Evaluasi', 'content' => 'Ikhtisar capaian efektivitas dan efisiensi program kerja.'],
                    ['id' => 'sec-table', 'type' => 'table', 'title' => 'Matriks Hasil Evaluasi', 'content' => 'Ringkasan target, realisasi, efektivitas, efisiensi, dan status evaluasi.'],
                    ['id' => 'sec-callout', 'type' => 'callout', 'title' => 'Kendala & Faktor Pendukung', 'content' => 'Identifikasi hambatan lapangan serta faktor keberhasilan.'],
                    ['id' => 'sec-rec', 'type' => 'paragraph', 'title' => 'Rekomendasi Perbaikan', 'content' => 'Rekomendasi terukur untuk siklus perencanaan berikutnya.'],
                    ['id' => 'sec-sign', 'type' => 'signature_block', 'title' => 'Lembar Pengesahan', 'content' => 'Pengesahan hasil evaluasi.'],
                ],
            ],
            [
                'slug' => 'tpl-comprehensive-annual-report',
                'name' => 'Comprehensive Annual Report',
                'type' => 'report',
                'category' => 'Tahunan',
                'description' => 'Laporan tahunan komprehensif: kata pengantar, daftar isi, monitoring, anggaran, evaluasi, dan lampiran.',
                'page_settings' => $defaultPortrait,
                'branding' => $defaultBranding,
                'sections' => [
                    ['id' => 'sec-cover', 'type' => 'cover', 'title' => 'Halaman Sampul', 'content' => 'Laporan Tahunan Komprehensif Kwarda Jawa Barat'],
                    ['id' => 'sec-foreword', 'type' => 'paragraph', 'title' => 'Kata Pengantar', 'content' => 'Sambutan dan pengantar penyampaian laporan tahunan.'],
                    ['id' => 'sec-toc', 'type' => 'toc', 'title' => 'Daftar Isi', 'content' => 'Daftar struktur isi laporan tahunan.'],
                    ['id' => 'sec-exec', 'type' => 'executive_summary', 'title' => 'Executive Summary', 'content' => 'Gambaran umum capaian strategis satu tahun anggaran.'],
                    ['id' => 'sec-kpi', 'type' => 'kpi_card', 'title' => 'Capaian Kinerja & Serapan', 'content' => 'Indikator kinerja utama organisasi.'],
                    ['id' => 'sec-table', 'type' => 'table', 'title' => 'Rekapitulasi Program & Realisasi Anggaran', 'content' => 'Tabel lengkap seluruh program, anggaran, dan serapan per bidang.'],
                    ['id' => 'sec-rec', 'type' => 'paragraph', 'title' => 'Kesimpulan & Rekomendasi', 'content' => 'Penutup dan arah pengembangan tahun berikutnya.'],
                    ['id' => 'sec-sign', 'type' => 'signature_block', 'title' => 'Halaman Pengesahan', 'content' => 'Tanda tangan pengesahan resmi.'],
                ],
            ],
            [
                'slug' => 'tpl-strategic-roadmap',
                'name' => 'Strategic Multi-Year Roadmap',
                'type' => 'roadmap',
                'category' => 'Strategic Roadmap',
                'description' => 'Template roadmap strategis multi-tahun dengan cover, ringkasan eksekutif, timeline visual, tabel milestone, dan indikator.',
                'page_settings' => $defaultLandscape,
                'branding' => $defaultBranding,
                'sections' => [
                    ['id' => 'rm-cover', 'type' => 'cover', 'title' => 'Cover Roadmap', 'enabled' => true],
                    ['id' => 'rm-exec', 'type' => 'executive_summary', 'title' => 'Executive Summary', 'enabled' => true],
                    ['id' => 'rm-timeline', 'type' => 'timeline_visual', 'title' => 'Timeline Visual Strategis', 'enabled' => true],
                    ['id' => 'rm-milestones', 'type' => 'milestone_table', 'title' => 'Tabel Milestone & Tahapan', 'enabled' => true],
                    ['id' => 'rm-indicators', 'type' => 'indicators', 'title' => 'Indikator Keberhasilan', 'enabled' => true],
                    ['id' => 'rm-closing', 'type' => 'closing', 'title' => 'Penutup & Pengesahan', 'enabled' => true],
                ],
            ],
            [
                'slug' => 'tpl-annual-implementation-roadmap',
                'name' => 'Annual Implementation Roadmap',
                'type' => 'roadmap',
                'category' => 'Annual Roadmap',
                'description' => 'Template roadmap implementasi tahunan per triwulan (Q1–Q4) lengkap dengan PIC dan prioritas.',
                'page_settings' => $defaultLandscape,
                'branding' => $defaultBranding,
                'sections' => [
                    ['id' => 'rm-cover', 'type' => 'cover', 'title' => 'Cover Roadmap Tahunan', 'enabled' => true],
                    ['id' => 'rm-exec', 'type' => 'executive_summary', 'title' => 'Ringkasan Arah Implementasi', 'enabled' => true],
                    ['id' => 'rm-timeline', 'type' => 'timeline_visual', 'title' => 'Timeline Triwulanan (Q1–Q4)', 'enabled' => true],
                    ['id' => 'rm-milestones', 'type' => 'milestone_table', 'title' => 'Daftar Milestone & PIC', 'enabled' => true],
                    ['id' => 'rm-indicators', 'type' => 'indicators', 'title' => 'Target & Indikator Kinerja', 'enabled' => true],
                    ['id' => 'rm-closing', 'type' => 'closing', 'title' => 'Penutup', 'enabled' => true],
                ],
            ],
        ];

        foreach ($templates as $tpl) {
            static::firstOrCreate(
                ['slug' => $tpl['slug']],
                array_merge($tpl, ['is_system' => true])
            );
        }
    }
}
