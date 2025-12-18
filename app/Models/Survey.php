<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Survey extends Model
{
    use SoftDeletes;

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

    protected $dates = ['deleted_at'];

    public function form()
    {
        return $this->belongsTo(Form::class);
    }

    public function frequency(): HasOne
    {
        return $this->hasOne(RefferenceItem::class, 'Code', 'frequency_code')->where('Refference_id', 151);
    }
}
