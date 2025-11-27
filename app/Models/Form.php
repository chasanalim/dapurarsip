<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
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

    public function fields()
    {
        return $this->hasMany(FormField::class, 'form_id', 'id')
            ->orderBy('section_index')
            ->orderBy('order');
    }
}
