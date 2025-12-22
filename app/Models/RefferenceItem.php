<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RefferenceItem extends Model
{
    protected $table = 'refferenceitems';

    protected $primaryKey = 'RefferenceItemsID';

    protected $fillable = [
        'Refference_id',
        'Code',
        'Name',
    ];
}
