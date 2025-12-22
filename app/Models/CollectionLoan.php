<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollectionLoan extends Model
{
    protected $primaryKey = 'ID';

    protected $table = 'collectionloans';

    public function items()
    {
        return $this->hasMany(CollectionLoanItem::class, 'CollectionLoan_id', 'ID');
    }

    public function location()
    {
        return $this->belongsTo(LocationLibrary::class, 'LocationLibrary_id', 'ID');
    }
}
