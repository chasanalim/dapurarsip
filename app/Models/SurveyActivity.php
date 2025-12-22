<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurveyActivity extends Model
{
    protected $fillable = [
        'response_id',
        'jumlah_peserta_kegiatan',
        'jumlah_pemustaka_luring_daring',
        'jumlah_pemustaka_fasilitas_tik',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_peserta_kegiatan' => 'integer',
            'jumlah_pemustaka_luring_daring' => 'integer',
            'jumlah_pemustaka_fasilitas_tik' => 'integer',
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
