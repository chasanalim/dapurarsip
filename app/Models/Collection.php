<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Collection extends Model
{
    protected $primaryKey = 'ID';

    public static function getSummary()
    {
        $total = self::count();
        $total_last_year = self::whereYear('CreateDate', '<=', now()->subYear()->year)->count();

        $increase_count = $total - $total_last_year;
        $increase_percentage =  round(($increase_count / $total_last_year) * 100, 1);

        return (object) [
            'total' => $total,
            'total_last_year' => $total_last_year,
            'increase_count' => $increase_count,
            'increase_percentage' => $increase_percentage,
        ];
    }
}
