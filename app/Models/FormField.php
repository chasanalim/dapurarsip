<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormField extends Model
{
    public $incrementing = false;

    protected $primaryKey = ['form_id', 'field_key'];

    protected $fillable = [
        'form_id',
        'field_key',
        'label',
        'type',
        'options',
        'order',
        'section_index',
        'column_span',
        'is_required',
    ];

    protected $casts = [
        'options' => 'array',
        'is_required' => 'boolean',
    ];

    public function form()
    {
        return $this->belongsTo(Form::class);
    }
}
