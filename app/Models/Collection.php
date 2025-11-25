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

    public static function getSummaryLoan()
    {
        $thisYear = self::join('collectionloanitems', 'collectionloanitems.Collection_id', '=', 'collections.ID')
            ->join('collectionloans', 'collectionloans.ID', '=', 'collectionloanitems.CollectionLoan_id')
            // ->where('collectionloanitems.LoanStatus', 'Loan')
            ->selectRaw('
                COUNT(DISTINCT collections.Catalog_id) AS total_judul,
                COUNT(collections.ID) AS total_eksemplar,
                COUNT(DISTINCT collectionloans.Member_id) AS total_anggota
            ')->first();

        $lastYear = self::join('collectionloanitems', 'collectionloanitems.Collection_id', '=', 'collections.ID')
            ->join('collectionloans', 'collectionloans.ID', '=', 'collectionloanitems.CollectionLoan_id')
            // ->where('collectionloanitems.LoanStatus', 'Loan')
            ->whereYear('collectionloanitems.CreateDate', '<=', now()->subYear()->year)
            ->selectRaw('
                COUNT(DISTINCT collections.Catalog_id) AS total_judul,
                COUNT(collections.ID) AS total_eksemplar,
                COUNT(DISTINCT collectionloans.Member_id) AS total_anggota
            ')->first();

        $increase_judul = ($thisYear->total_judul ?? 0) - ($lastYear->total_judul ?? 0);
        $increase_eksemplar = ($thisYear->total_eksemplar ?? 0) - ($lastYear->total_eksemplar ?? 0);
        $increase_anggota = ($thisYear->total_anggota ?? 0) - ($lastYear->total_anggota ?? 0);

        return (object) [
            'total_judul' => $thisYear->total_judul ?? 0,
            'total_eksemplar' => $thisYear->total_eksemplar ?? 0,
            'total_anggota' => $thisYear->total_anggota ?? 0,
            'increase_judul' => $increase_judul,
            'increase_eksemplar' => $increase_eksemplar,
            'increase_anggota' => $increase_anggota,
            'increase_judul_percentage' => $lastYear->total_judul > 0
                ? round(($increase_judul / $lastYear->total_judul) * 100, 1)
                : 0,
            'increase_eksemplar_percentage' => $lastYear->total_eksemplar > 0
                ? round(($increase_eksemplar / $lastYear->total_eksemplar) * 100, 1)
                : 0,
            'increase_anggota_percentage' => $lastYear->total_anggota > 0
                ? round(($increase_anggota / $lastYear->total_anggota) * 100, 1)
                : 0,
        ];
    }

    public static function getSummaryReturn()
    {
        $thisYear = self::join('collectionloanitems', 'collectionloanitems.Collection_id', '=', 'collections.ID')
            ->join('collectionloans', 'collectionloans.ID', '=', 'collectionloanitems.CollectionLoan_id')
            // ->where('collectionloanitems.LoanStatus', 'Return')
            ->selectRaw('
                COUNT(DISTINCT collections.Catalog_id) AS total_judul,
                COUNT(collections.ID) AS total_eksemplar,
                COUNT(DISTINCT collectionloans.Member_id) AS total_anggota
            ')->first();

        $lastYear = self::join('collectionloanitems', 'collectionloanitems.Collection_id', '=', 'collections.ID')
            ->join('collectionloans', 'collectionloans.ID', '=', 'collectionloanitems.CollectionLoan_id')
            // ->where('collectionloanitems.LoanStatus', 'Return')
            ->whereYear('collectionloanitems.CreateDate', '<=', now()->subYear()->year)
            ->selectRaw('
                COUNT(DISTINCT collections.Catalog_id) AS total_judul,
                COUNT(collections.ID) AS total_eksemplar,
                COUNT(DISTINCT collectionloans.Member_id) AS total_anggota
            ')->first();

        $increase_judul = ($thisYear->total_judul ?? 0) - ($lastYear->total_judul ?? 0);
        $increase_eksemplar = ($thisYear->total_eksemplar ?? 0) - ($lastYear->total_eksemplar ?? 0);
        $increase_anggota = ($thisYear->total_anggota ?? 0) - ($lastYear->total_anggota ?? 0);

        return (object) [
            'total_judul' => $thisYear->total_judul ?? 0,
            'total_eksemplar' => $thisYear->total_eksemplar ?? 0,
            'total_anggota' => $thisYear->total_anggota ?? 0,
            'increase_judul' => $increase_judul,
            'increase_eksemplar' => $increase_eksemplar,
            'increase_anggota' => $increase_anggota,
            'increase_judul_percentage' => $lastYear->total_judul > 0
                ? round(($increase_judul / $lastYear->total_judul) * 100, 1)
                : 0,
            'increase_eksemplar_percentage' => $lastYear->total_eksemplar > 0
                ? round(($increase_eksemplar / $lastYear->total_eksemplar) * 100, 1)
                : 0,
            'increase_anggota_percentage' => $lastYear->total_anggota > 0
                ? round(($increase_anggota / $lastYear->total_anggota) * 100, 1)
                : 0,
        ];
    }

}
