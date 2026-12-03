<?php

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $permissionsData = [
            ['slug' => 'renbang.view', 'name' => 'Akses RENBANG Management Center', 'module' => 'RENBANG Management Center', 'description' => 'Masuk ke workspace RENBANG Management Center'],
            ['slug' => 'renbang.monitoring.manage', 'name' => 'Kelola Monitoring RENBANG', 'module' => 'RENBANG Management Center', 'description' => 'Menambah catatan monitoring, progres, dan pemantauan program/kegiatan'],
            ['slug' => 'renbang.perencanaan.manage', 'name' => 'Kelola Perencanaan & Anggaran RENBANG', 'module' => 'RENBANG Management Center', 'description' => 'Mengelola perencanaan program, kegiatan, dan rincian anggaran di RENBANG'],
            ['slug' => 'renbang.roadmap.manage', 'name' => 'Kelola Roadmap Studio', 'module' => 'RENBANG Management Center', 'description' => 'Membuat, mengubah, mengatur layout, dan mengekspor roadmap'],
            ['slug' => 'renbang.dataset.manage', 'name' => 'Kelola Dataset & Data Processing', 'module' => 'RENBANG Management Center', 'description' => 'Mengunggah, memvalidasi, membersihkan, dan mengelola versi dataset'],
            ['slug' => 'renbang.analytics.view', 'name' => 'Akses Data Analytics & Dashboard Builder', 'module' => 'RENBANG Management Center', 'description' => 'Menjalankan analisis data dan membuat dashboard kustom'],
            ['slug' => 'renbang.evaluation.manage', 'name' => 'Kelola Evaluasi Program & Kegiatan', 'module' => 'RENBANG Management Center', 'description' => 'Menyusun dan memperbarui formulir evaluasi'],
            ['slug' => 'renbang.report.manage', 'name' => 'Kelola Report Studio & Export', 'module' => 'RENBANG Management Center', 'description' => 'Membuat laporan, mengatur layout studio, dan mengekspor dokumen'],
            ['slug' => 'renbang.report.approve', 'name' => 'Setujui Laporan & Roadmap', 'module' => 'RENBANG Management Center', 'description' => 'Menyetujui/mengesahkan dokumen laporan, evaluasi, dan roadmap'],
            ['slug' => 'admin.ai-settings.manage', 'name' => 'Kelola Pengaturan AI / LLM', 'module' => 'Pengaturan Sistem', 'description' => 'Mengatur provider AI, API key, model, dan memantau log pemakaian AI'],
        ];

        $permissionMap = [];
        foreach ($permissionsData as $item) {
            $perm = Permission::firstOrCreate(['slug' => $item['slug']], $item);
            $permissionMap[$item['slug']] = $perm->id;
        }

        // Berikan akses ke role existing yang relevan
        $existingAdminRoles = Role::whereIn('slug', ['admin', 'administrator', 'staf-renbang'])->get();
        foreach ($existingAdminRoles as $role) {
            $role->permissions()->syncWithoutDetaching(array_values($permissionMap));
        }

        $pimpinanRoles = Role::whereIn('slug', ['pimpinan-kwarda', 'pimpinan'])->get();
        foreach ($pimpinanRoles as $role) {
            $role->permissions()->syncWithoutDetaching([
                $permissionMap['renbang.view'],
                $permissionMap['renbang.analytics.view'],
                $permissionMap['renbang.report.approve'],
            ]);
        }

        $bidangRoles = Role::whereIn('slug', ['pengurus-bidang'])->get();
        foreach ($bidangRoles as $role) {
            $role->permissions()->syncWithoutDetaching([
                $permissionMap['renbang.view'],
                $permissionMap['renbang.monitoring.manage'],
                $permissionMap['renbang.perencanaan.manage'],
                $permissionMap['renbang.dataset.manage'],
                $permissionMap['renbang.analytics.view'],
                $permissionMap['renbang.evaluation.manage'],
                $permissionMap['renbang.report.manage'],
            ]);
        }

        // Role governance baru RENBANG
        $governanceRoles = [
            [
                'slug' => 'data-manager',
                'name' => 'Data Manager',
                'description' => 'Mengelola koleksi, validasi, pembersihan, dan versi dataset RENBANG',
                'perms' => ['renbang.view', 'renbang.dataset.manage', 'renbang.analytics.view', 'renbang.monitoring.manage'],
            ],
            [
                'slug' => 'analyst',
                'name' => 'Data Analyst',
                'description' => 'Melakukan analisis data, dashboard builder, evaluasi, dan penyusunan draft laporan',
                'perms' => ['renbang.view', 'renbang.analytics.view', 'renbang.evaluation.manage', 'renbang.report.manage', 'renbang.roadmap.manage'],
            ],
            [
                'slug' => 'reviewer',
                'name' => 'Reviewer',
                'description' => 'Memeriksa dan menyetujui laporan, evaluasi, serta roadmap',
                'perms' => ['renbang.view', 'renbang.analytics.view', 'renbang.report.approve'],
            ],
            [
                'slug' => 'viewer',
                'name' => 'Viewer',
                'description' => 'Akses baca untuk dashboard monitoring dan laporan RENBANG',
                'perms' => ['renbang.view', 'renbang.analytics.view'],
            ],
        ];

        foreach ($governanceRoles as $roleSpec) {
            $role = Role::firstOrCreate(
                ['slug' => $roleSpec['slug']],
                [
                    'name' => $roleSpec['name'],
                    'description' => $roleSpec['description'],
                    'is_system' => true,
                ]
            );
            $ids = array_map(fn (string $slug): int => $permissionMap[$slug], $roleSpec['perms']);
            $role->permissions()->syncWithoutDetaching($ids);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $slugs = [
            'renbang.view',
            'renbang.monitoring.manage',
            'renbang.perencanaan.manage',
            'renbang.roadmap.manage',
            'renbang.dataset.manage',
            'renbang.analytics.view',
            'renbang.evaluation.manage',
            'renbang.report.manage',
            'renbang.report.approve',
            'admin.ai-settings.manage',
        ];

        $permissions = Permission::whereIn('slug', $slugs)->get();
        foreach ($permissions as $permission) {
            $permission->roles()->detach();
            $permission->delete();
        }
    }
};
