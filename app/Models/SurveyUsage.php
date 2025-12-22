<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurveyUsage extends Model
{
    protected $fillable = [
        'response_id',
        'judul_tercetak_dimanfaatkan',
        'eksemplar_tercetak_dimanfaatkan',
        'judul_digital_dimanfaatkan',
        'eksemplar_digital_dimanfaatkan',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'judul_tercetak_dimanfaatkan' => 'integer',
            'eksemplar_tercetak_dimanfaatkan' => 'integer',
            'judul_digital_dimanfaatkan' => 'integer',
            'eksemplar_digital_dimanfaatkan' => 'integer',
        ];
    }

    public function response(): BelongsTo
    {
        return $this->belongsTo(SurveyResponse::class, 'response_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'ID');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'ID');
    }
}
