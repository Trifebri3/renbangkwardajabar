<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get all roles assigned to this user.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user');
    }

    /**
     * Check if the user has a specific role or any of the given roles.
     *
     * @param  string|array<int, string>  $roles
     */
    public function hasRole(string|array $roles): bool
    {
        if (is_string($roles)) {
            return $this->roles->contains(function (Role $role) use ($roles): bool {
                return $role->slug === $roles || strcasecmp($role->name, $roles) === 0;
            });
        }

        return $this->roles->contains(function (Role $role) use ($roles): bool {
            return in_array($role->slug, $roles, true) || in_array($role->name, $roles, true);
        });
    }

    /**
     * Assign a role to the user.
     */
    public function assignRole(Role|string|int $role): void
    {
        if (is_string($role)) {
            $roleModel = Role::where('slug', $role)->orWhere('name', $role)->firstOrFail();
            $this->roles()->syncWithoutDetaching([$roleModel->id]);
        } elseif (is_int($role)) {
            $this->roles()->syncWithoutDetaching([$role]);
        } else {
            $this->roles()->syncWithoutDetaching([$role->id]);
        }
    }

    /**
     * Determine if the user has a specific permission via any assigned role.
     */
    public function hasPermission(string $permissionSlug): bool
    {
        if ($this->hasRole('admin') || $this->hasRole('administrator')) {
            return true;
        }

        // Direct permission check via assigned roles
        foreach ($this->roles as $role) {
            if ($role->hasPermission($permissionSlug)) {
                return true;
            }
        }

        // Fallback: If checking a granular action (.create, .edit, .delete, .view) and role has legacy .manage
        if (str_ends_with($permissionSlug, '.create') || str_ends_with($permissionSlug, '.edit') || str_ends_with($permissionSlug, '.delete') || str_ends_with($permissionSlug, '.view')) {
            $prefix = preg_replace('/\.(create|edit|delete|view)$/', '', $permissionSlug);
            foreach ($this->roles as $role) {
                if ($role->hasPermission($prefix.'.manage')) {
                    return true;
                }
            }
        }

        // Fallback: If checking legacy .manage and role has granular .edit or .create
        if (str_ends_with($permissionSlug, '.manage')) {
            $prefix = substr($permissionSlug, 0, -7);
            foreach ($this->roles as $role) {
                if ($role->hasPermission($prefix.'.edit') || $role->hasPermission($prefix.'.create')) {
                    return true;
                }
            }
        }

        // Fallback: If checking module view like 'perencanaan.view', grant if user has any 'perencanaan.*' permission
        if ($permissionSlug === 'perencanaan.view') {
            foreach ($this->roles as $role) {
                foreach ($role->permissions as $perm) {
                    if (str_starts_with($perm->slug, 'perencanaan.')) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    /**
     * Get a formatted string of the user's role names.
     */
    public function roleNames(): string
    {
        return $this->roles->pluck('name')->join(', ') ?: 'Pengguna';
    }

    /**
     * Bidang kerja yang ditugaskan kepada pengguna ini.
     */
    public function bidangs(): BelongsToMany
    {
        return $this->belongsToMany(Bidang::class, 'bidang_user');
    }

    /**
     * Cek apakah user memiliki hak akses ke semua bidang (Admin, Pimpinan, Renbang).
     */
    public function canAccessAllBidangs(): bool
    {
        if ($this->hasRole('admin') || $this->hasRole('administrator')) {
            return true;
        }

        return $this->hasRole('pimpinan-kwarda')
            || $this->hasRole('staf-renbang')
            || $this->hasPermission('perencanaan.bidang.manage')
            || $this->hasPermission('perencanaan.bidang.edit')
            || $this->hasPermission('perencanaan.bidang.create');
    }

    /**
     * Dapatkan daftar bidang yang diizinkan untuk diakses pengguna.
     *
     * @return Collection<int, Bidang>
     */
    public function accessibleBidangs(): Collection
    {
        if ($this->canAccessAllBidangs()) {
            return Bidang::where('is_active', true)->orderBy('name')->get();
        }

        return $this->bidangs()->where('is_active', true)->orderBy('name')->get();
    }

    /**
     * Dapatkan array ID bidang yang boleh diakses oleh pengguna ini.
     *
     * @return list<int>
     */
    public function accessibleBidangIds(): array
    {
        if ($this->canAccessAllBidangs()) {
            return Bidang::where('is_active', true)->pluck('id')->toArray();
        }

        return $this->bidangs()->pluck('bidangs.id')->toArray();
    }

    /**
     * Cek apakah user berhak mengakses bidang tertentu.
     */
    public function canAccessBidang(int|Bidang $bidang): bool
    {
        $bidangId = $bidang instanceof Bidang ? $bidang->id : $bidang;

        return in_array($bidangId, $this->accessibleBidangIds(), false);
    }
}
