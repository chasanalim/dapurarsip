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

    public static function getSummaryLoan($month = null, $year = null)
    {
        $query = self::join('collectionloanitems', 'collectionloanitems.Collection_id', '=', 'collections.ID')
            ->join('collectionloans', 'collectionloans.ID', '=', 'collectionloanitems.CollectionLoan_id')
            ->where('collectionloanitems.LoanStatus', 'Loan');

        if ($month) {
            $query->whereMonth('collectionloanitems.LoanDate', $month);
        }

        if ($year) {
            $query->whereYear('collectionloanitems.LoanDate', $year);
        }

        return $query->selectRaw('
                COUNT(DISTINCT collections.Catalog_id) AS total_judul,
                COUNT(collections.ID) AS total_eksemplar,
                COUNT(DISTINCT collectionloans.Member_id) AS total_anggota
            ')
            ->first();
    }

    public static function getSummaryReturn($month = null, $year = null)
    {
        $query = self::join('collectionloanitems', 'collectionloanitems.Collection_id', '=', 'collections.ID')
            ->join('collectionloans', 'collectionloans.ID', '=', 'collectionloanitems.CollectionLoan_id')
            ->where('collectionloanitems.LoanStatus', 'Return');

        if ($month) {
            $query->whereMonth('collectionloanitems.LoanDate', $month);
        }

        if ($year) {
            $query->whereYear('collectionloanitems.LoanDate', $year);
        }

        return $query->selectRaw('
                COUNT(DISTINCT collections.Catalog_id) AS total_judul,
                COUNT(collections.ID) AS total_eksemplar,
                COUNT(DISTINCT collectionloans.Member_id) AS total_anggota
            ')
            ->first();
    }
}
