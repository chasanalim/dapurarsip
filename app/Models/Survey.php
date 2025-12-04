<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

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

    public function form()
    {
        return $this->belongsTo(Form::class);
    }

    public function frequency(): HasOne
    {
        return $this->hasOne(RefferenceItem::class, 'Code', 'frequency_code')->where('Refference_id', 151);
    }
}
