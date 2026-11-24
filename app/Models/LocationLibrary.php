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

    /**
     * Filter hanya perpustakaan yang bisa diakses user.
     * Menggantikan whereHas('userLocLibForCols').
     */
    public function scopeAccessibleBy($query, User $user)
    {
        return $query->whereIn($this->getTable().'.ID', $user->accessibleLibraryIds());
    }

    /**
     * User yang memiliki akses ke perpustakaan ini (dari users.location_ids).
     */
    public function allowedUsers()
    {
        return User::whereRaw('FIND_IN_SET(?, location_ids)', [$this->ID])->get();
    }
}
