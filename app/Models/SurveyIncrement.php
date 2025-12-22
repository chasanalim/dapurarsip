<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurveyIncrement extends Model
{
    protected $fillable = [
        'response_id',
        'penambahan_judul_tercetak',
        'penambahan_eksemplar_tercetak',
        'penambahan_judul_digital',
        'penambahan_eksemplar_digital',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'penambahan_judul_tercetak' => 'integer',
            'penambahan_eksemplar_tercetak' => 'integer',
            'penambahan_judul_digital' => 'integer',
            'penambahan_eksemplar_digital' => 'integer',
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
