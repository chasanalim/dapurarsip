<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollectionLoanItem extends Model
{
    protected $primaryKey = 'ID';

    protected $table = 'collectionloanitems';

    public function loan()
    {
        return $this->belongsTo(CollectionLoan::class, 'CollectionLoan_id', 'ID');
    }
}
