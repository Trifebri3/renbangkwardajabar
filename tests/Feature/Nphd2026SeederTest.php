<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\KegiatanLokasi;
use App\Models\PlanningPeriod;
use App\Models\RenbangBudgetItem;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RealRenbangJabar2026Seeder;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Nphd2026SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_nphd_2026_seeder_populates_exact_five_billion_breakdown_and_locations(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $this->seed(RealRenbangJabar2026Seeder::class);

        $this->assertSame(70, Kegiatan::count());
        $this->assertSame(5000000000.0, round((float) Kegiatan::sum('anggaran_nphd'), 2));
        $this->assertSame(5000000000.0, round((float) Kegiatan::sum('anggaran_usulan'), 2));
        $this->assertSame(5000000000.0, round((float) RenbangBudgetItem::sum('total_anggaran'), 2));
        $this->assertSame(27, KegiatanLokasi::distinct('kabupaten_id')->count('kabupaten_id'));

        $expectedByBidang = [
            'ORG' => 479997500.0,
            'LITBANG' => 415000000.0,
            'RENBANG' => 100000000.0,
            'BM' => 185000000.0,       // IV (125 jt) + XVI Partisipasi (60 jt)
            'BW' => 349999800.0,
            'MITRA' => 100000000.0,
            'ABM' => 1350000000.0,
            'KOMDIGI' => 450000000.0,  // VIII A-B (302.082.500) + C Pusdatin (96.362.500) + D Protokol (51.555.000)
            'SAKASAKO' => 49999500.0,
            'MENSPRIT' => 180000000.0,
            'WASBANG' => 100000000.0,
            'SARPRAS' => 50000000.0,
            'EKRAF' => 80000000.0,
            'SEKR' => 1110003200.0,    // XIV Kesekretariatan (625.398.244) + XV Keuangan (484.604.956)
        ];

        foreach ($expectedByBidang as $code => $expectedTotal) {
            $bidang = Bidang::where('code', $code)->firstOrFail();
            $actualTotal = (float) Kegiatan::whereHas('program', fn ($q) => $q->where('bidang_id', $bidang->id))
                ->sum('anggaran_nphd');

            $this->assertSame(
                $expectedTotal,
                round($actualTotal, 2),
                "Total NPHD untuk bidang {$code} tidak sesuai NPHD 2026 resmi."
            );
        }

        $period = PlanningPeriod::where('name', 'Renja 2026')->firstOrFail();
        $this->assertStringContainsString('1360/KU.03.11.02/Bidyanmud', (string) $period->description);
    }

    public function test_renbang_and_dashboard_routes_render_with_updated_nphd_2026_data(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $this->seed(RealRenbangJabar2026Seeder::class);

        $admin = User::factory()->create();
        $adminRole = Role::where('slug', 'admin')->firstOrFail();
        $admin->roles()->attach($adminRole->id);

        $this->actingAs($admin)->get(route('renbang.monitoring.index'))
            ->assertOk()
            ->assertSee('Kegiatan Pembekalan Pengurus Kwarda Masa Bakti 2025-2030');
        $this->actingAs($admin)->get(route('renbang.perencanaan.index'))
            ->assertOk()
            ->assertSee('Penyusunan Road Map Rencana Kerja Kwarda Jawa Barat Tahun 2025-2030');
        $this->actingAs($admin)->get(route('renbang.evaluasi.index'))->assertOk();
        $this->actingAs($admin)->get(route('new-dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('perencanaan.rekap.index'))->assertOk();
    }
}
