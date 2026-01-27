<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserLocLibForCol extends Model
{
    protected $table = 'userloclibforcol';

    public function user()
    {
        return $this->belongsTo(User::class, 'User_id', 'ID');
    }

    public function locationLibrary()
    {
        return $this->belongsTo(LocationLibrary::class, 'LocLib_id', 'ID');
    }
}
