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
        $permission = Permission::firstOrCreate(
            ['slug' => 'dashboard.eksekutif.view'],
            [
                'name' => 'Akses Dashboard Eksekutif & Peta',
                'module' => 'Dashboard Utama',
                'description' => 'Melihat dashboard eksekutif rekapitulasi, peta Jawa Barat, dan indikator kinerja',
            ]
        );

        // Berikan izin ke role admin, pimpinan-kwarda, dan staf-renbang secara default
        $roles = Role::whereIn('slug', ['admin', 'pimpinan-kwarda', 'staf-renbang'])->get();
        foreach ($roles as $role) {
            $role->permissions()->syncWithoutDetaching([$permission->id]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $permission = Permission::where('slug', 'dashboard.eksekutif.view')->first();
        if ($permission) {
            $permission->roles()->detach();
            $permission->delete();
        }
    }
};
