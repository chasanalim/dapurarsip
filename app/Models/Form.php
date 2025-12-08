<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Form extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'id',
        'name',
        'path',
        'description',
        'is_active',
    ];

    public function surveys(): HasMany
    {
        return $this->hasMany(Survey::class);
    }
}
