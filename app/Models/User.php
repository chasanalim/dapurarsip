<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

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

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            // HAPUS password => hashed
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
}
