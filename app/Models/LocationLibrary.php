<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LocationLibrary extends Model
{
    protected $table = 'location_library';

    protected $primaryKey = 'ID';

    public $timestamps = false;

    protected $fillable = [
        'Code',
        'Name',
        'Address',
        'CreateBy',
        'CreateDate',
        'CreateTerminal',
        'UpdateBy',
        'UpdateDate',
        'UpdateTerminal',
        'KIILastUploadDate',
    ];

    public static function fetchDataByKeyword($keyword)
    {
        return self::where('Code', 'LIKE', '%'.$keyword.'%')
            ->orWhere('Name', 'LIKE', '%'.$keyword.'%')
            ->get();
    }

    public function collectionLoans(): HasMany
    {
        return $this->hasMany(CollectionLoan::class, 'LocationLibrary_id', 'ID');
    }

    public function locations(): HasMany
    {
        return $this->hasMany(Location::class, 'LocationLibrary_id', 'ID');
    }

    public function userLocLibForCols(): HasMany
    {
        return $this->hasMany(UserLocLibForCol::class, 'LocLib_id', 'ID');
    }

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'userloclibforcol',
            'LocLib_id',
            'User_id'
        );
    }
}
