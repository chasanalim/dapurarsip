<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Location extends Model
{
    use HasFactory;

    protected $table = 'locations';

    protected $primaryKey = 'ID';

    public $timestamps = false;

    protected $fillable = [
        'Code',
        'Name',
        'Description',
        'ISPUSTELING',
        'UrlLogo',
        'IsPrintBarcode',
        'IsGenerateVisitorNumber',
        'IsInformationSought',
        'IsVisitsDestination',
        'LocationLibrary_id',
        'CreateBy',
        'CreateDate',
        'CreateTerminal',
        'UpdateBy',
        'UpdateDate',
        'UpdateTerminal',
        'KIILastUploadDate',
    ];

    protected $casts = [
        'ISPUSTELING' => 'boolean',
        'IsPrintBarcode' => 'boolean',
        'IsGenerateVisitorNumber' => 'boolean',
        'IsInformationSought' => 'boolean',
        'IsVisitsDestination' => 'boolean',
    ];

    public function locationLibrary(): BelongsTo
    {
        return $this->belongsTo(LocationLibrary::class, 'LocationLibrary_id', 'ID');
    }
}
