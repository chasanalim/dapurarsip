<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LocationLibrary extends Model
{
    protected $table = 'location_library';
    protected $primaryKey = 'ID';

    public static function fetchDataByKeyword($keyword)
    {
        return self::where('Code', 'LIKE', '%' . $keyword . '%')
            ->orWhere('Name', 'LIKE', '%' . $keyword . '%')
            ->get();
    }

    public function collectionLoans()
    {
        return $this->hasMany(CollectionLoan::class, 'LocationLibrary_id', 'ID');
    }
}
