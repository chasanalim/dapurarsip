<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users'; // atau tabel anda

    protected $primaryKey = 'ID'; // GANTI dengan kolom PK sebenarnya

    public $incrementing = false; // jika PK bukan auto-increment

    protected $keyType = 'string'; // jika PK bukan integer

    protected $fillable = [
        'username',
        'password', // SHA1 dari Yii
        'email',
        'name',
        'Role_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $appends = ['is_admin'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_admin' => 'boolean',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'Role_id', 'ID');
    }

    public function userLocLibForCols()
    {
        return $this->hasMany(UserLocLibForCol::class, 'User_id', 'ID');
    }

    public function locationLibraries()
    {
        return $this->belongsToMany(
            LocationLibrary::class,
            'userloclibforcol',
            'User_id',
            'LocLib_id'
        );
    }

    protected function isAdmin(): Attribute
    {
        return Attribute::make(
            get: function () {
                return DB::table('userloclibforcol')
                    ->where('User_id', $this->ID)
                    ->where('LocLib_id', 3)
                    ->exists();
            }
        );
    }
}
