<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    // Kolom asli di tabel users adalah `id` (huruf kecil), auto-increment
    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'username',
        'password_hash',
        'email',
        'first_name',
        'last_name',
        'Role_id',
        'location_ids',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    /**
     * Kolom yang dipakai Laravel sebagai password (skema CI4 Shield/INLISLite).
     */
    protected $authPasswordName = 'password_hash';

    protected $appends = ['is_admin'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_admin' => 'boolean',
        ];
    }

    /**
     * Daftar ID location_library yang bisa diakses user.
     * Menggantikan tabel pivot lama `userloclibforcol`.
     */
    public function accessibleLibraryIds(): array
    {
        if (empty($this->location_ids)) {
            return [];
        }

        return array_values(array_filter(
            array_map('intval', explode(',', (string) $this->location_ids))
        ));
    }

    public function hasAccessToLibrary($libraryId): bool
    {
        return in_array((int) $libraryId, $this->accessibleLibraryIds(), true);
    }

    /**
     * Group/role CI4 Shield (auth_groups + auth_groups_users).
     */
    public function groups()
    {
        return $this->belongsToMany(Role::class, 'auth_groups_users', 'user_id', 'group_id');
    }

    /**
     * Alias untuk kode lama yang memakai $user->ID (kolom aslinya `id`).
     */
    protected function ID(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->attributes['id'] ?? null
        );
    }

    /**
     * Role tunggal untuk kompatibilitas view lama: Auth::user()->role->Name
     */
    protected function role(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->relationLoaded('role')) {
                    return $this->getRelation('role');
                }

                return $this->groups()->first();
            }
        );
    }

    /**
     * Perpustakaan yang bisa diakses user (dulu lewat relasi belongsToMany).
     */
    protected function locationLibraries(): Attribute
    {
        return Attribute::make(
            get: fn () => LocationLibrary::whereIn('ID', $this->accessibleLibraryIds())->get()
        );
    }

    protected function isAdmin(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->groups->contains(fn ($group) => $group->name === 'admin')
        );
    }
}
