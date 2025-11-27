<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    protected $fillable = [
        'name',
        'description',
        'form_id',
        'frequency_code',
        'periode',
        'open_date',
        'close_date',
        'is_active',
        'created_by',
        'updated_by',
    ];
}
