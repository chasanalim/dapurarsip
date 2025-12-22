<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SurveyResponse extends Model
{
    protected $fillable = [
        'survey_id',
        'location_library_id',
        'is_submitted',
        'submitted_at',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'is_submitted' => 'boolean',
            'submitted_at' => 'datetime',
        ];
    }

    public function survey(): BelongsTo
    {
        return $this->belongsTo(Survey::class);
    }

    public function locationLibrary(): BelongsTo
    {
        return $this->belongsTo(LocationLibrary::class, 'location_library_id', 'ID');
    }

    public function incremental(): HasOne
    {
        return $this->hasOne(SurveyIncrement::class, 'response_id');
    }

    public function usage(): HasOne
    {
        return $this->hasOne(SurveyUsage::class, 'response_id');
    }

    public function activity(): HasOne
    {
        return $this->hasOne(SurveyActivity::class, 'response_id');
    }
}
