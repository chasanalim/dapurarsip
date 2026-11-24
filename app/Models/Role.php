<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    // Role sekarang disimpan CI4 Shield di tabel auth_groups
    protected $table = 'auth_groups';

    protected $primaryKey = 'id';

    public $timestamps = false;

    /**
     * View lama memakai $role->Name, sedangkan kolom Shield adalah `name`.
     */
    protected function Name(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->attributes['name'] ?? null
        );
    }
}
