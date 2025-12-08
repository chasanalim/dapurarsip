<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\CollectionLoanItem;
use App\Models\LocationLibrary;
use App\Models\MemberGuesses;
use App\Models\GroupGuesses;


class ChartController extends Controller
{
    public function catalogGrowthMonthly(Request $request)
    {
        $request->validate([
            'year' => 'nullable|integer|min:2000|max:' . date('Y'),
        ]);

        $year = $request->year ?? date('Y');
        $type = $request->type ?? 'cetak';

        if ($type === 'digital') {
            return response()->json([
                'months' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                'totals' => [12500, 13250, 14100, 14950, 15800, 16650, 17600, 18650, 19500, 20400, 21250, 22100],
                'growth' => [750, 750, 850, 850, 850, 850, 950, 1050, 850, 900, 850, 850],
                'allTotal' => 22100
            ]);
        }

        $baseTotal = DB::table('catalogs')
            ->whereYear('CreateDate', '<', $year)
            ->count();

        $monthlyRows = DB::table('catalogs')
            ->selectRaw('MONTH(CreateDate) AS month_num, DATE_FORMAT(CreateDate, "%b") AS month, COUNT(*) as monthly_count')
            ->whereYear('CreateDate', $year)
            ->groupBy('month_num', 'month')
            ->get();

        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $totals = $growth = [];
        $runningTotal = $baseTotal;
        $monthlyMap = $monthlyRows->keyBy('month_num');

        foreach (range(1, 12) as $m) {
            $monthlyAdd = $monthlyMap[$m]->monthly_count ?? 0;
            $runningTotal += $monthlyAdd;

            $totals[] = $runningTotal;
            $growth[] = $monthlyAdd;
        }

        return response()->json([
            'months' => $months,
            'totals' => $totals,
            'growth' => $growth,
            'allTotal' => $runningTotal
        ]);
    }

    public function collectionGrowthMonthly(Request $request)
    {
        $request->validate([
            'year' => 'nullable|integer|min:2000|max:' . date('Y'),
        ]);

        $year = $request->year ?? date('Y');
        $type = $request->type ?? 'cetak';

        if ($type === 'digital') {
            return response()->json([
                'months' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                'totals' => [85000, 87200, 89500, 91800, 94000, 96300, 98800, 101500, 103800, 106200, 108500, 110800],
                'growth' => [2200, 2200, 2300, 2300, 2200, 2300, 2500, 2700, 2300, 2400, 2300, 2300],
                'allTotal' => 110800
            ]);
        }

        $baseTotal = DB::table('collections')
            ->whereYear('CreateDate', '<', $year)
            ->count();

        $monthlyRows = DB::table('collections')
            ->selectRaw('MONTH(CreateDate) AS month_num, DATE_FORMAT(CreateDate, "%b") AS month, COUNT(*) as monthly_count')
            ->whereYear('CreateDate', $year)
            ->groupBy('month_num', 'month')
            ->get();

        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $totals = $growth = [];
        $runningTotal = $baseTotal;
        $monthlyMap = $monthlyRows->keyBy('month_num');

        foreach (range(1, 12) as $m) {
            $monthlyAdd = $monthlyMap[$m]->monthly_count ?? 0;
            $runningTotal += $monthlyAdd;

            $totals[] = $runningTotal;
            $growth[] = $monthlyAdd;
        }

        return response()->json([
            'months' => $months,
            'totals' => $totals,
            'growth' => $growth,
            'allTotal' => $runningTotal
        ]);
    }

    public function catalogCollectionByLocation(Request $request)
    {
        $request->validate([
            'month' => 'nullable|integer|min:1|max:12',
        ]);

        $month = $request->month ?? date('m');
        $year = $request->year ?? date('Y');
        $date = Carbon::parse($year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-01')->endOfMonth()->toDateString();
        $type = $request->type ?? 'cetak';

        switch ($type) {
            case 'digital':
                return response()->json([
                    [
                        'ID' => 1,
                        'Name' => 'Perpustakaan Umum Kota Kediri',
                        'total_collections' => 1200,
                        'total_catalogs' => 800
                    ],
                    [
                        'ID' => 2,
                        'Name' => 'Perpustakaan Keliling',
                        'total_collections' => 950,
                        'total_catalogs' => 600
                    ],
                    [
                        'ID' => 3,
                        'Name' => 'Pojok Baca Masyarakat',
                        'total_collections' => 700,
                        'total_catalogs' => 500
                    ],
                    [
                        'ID' => 4,
                        'Name' => 'Taman Baca Masyarakat Pakelan',
                        'total_collections' => 300,
                        'total_catalogs' => 250
                    ],
                    [
                        'ID' => 5,
                        'Name' => 'Taman Baca Masyarakat Semampir',
                        'total_collections' => 150,
                        'total_catalogs' => 100
                    ],
                ]);

                break;
            case 'cetak':
                // Query to get total collections and catalogs by location library up to the specified date
                // $data = DB::table('location_library as ll')
                //     ->join('collections as col', 'col.Location_Library_id', '=', 'll.ID')
                //     ->selectRaw('ll.ID, ll.Name, COUNT(col.ID) as total_collections, COUNT(DISTINCT col.Catalog_id) as total_catalogs')
                //     ->where('col.CreateDate', '<=', $date)
                //     ->groupBy('ll.ID')
                //     ->get();

                // return response()->json($data);

                // For demonstration, returning static data
                return response()->json([
                    [
                        'ID' => 1,
                        'Name' => 'Perpustakaan Umum Kota Kediri',
                        'total_collections' => 1500,
                        'total_catalogs' => 1000
                    ],
                    [
                        'ID' => 2,
                        'Name' => 'Perpustakaan Keliling',
                        'total_collections' => 1100,
                        'total_catalogs' => 750
                    ],
                    [
                        'ID' => 3,
                        'Name' => 'Pojok Baca Masyarakat',
                        'total_collections' => 800,
                        'total_catalogs' => 600
                    ],
                    [
                        'ID' => 4,
                        'Name' => 'Taman Baca Masyarakat Pakelan',
                        'total_collections' => 400,
                        'total_catalogs' => 300
                    ],
                    [
                        'ID' => 5,
                        'Name' => 'Taman Baca Masyarakat Semampir',
                        'total_collections' => 200,
                        'total_catalogs' => 150
                    ],
                ]);

                break;

            default:
                abort(400, 'Invalid type parameter');

                break;
        }
    }

    // PEMANFAATAN KATALOG CETAK DAN DIGITAL
    public function cetakLoanGrowthMonthly(Request $request)
    {
        $year = $request->input('year', date('Y'));

        $dateColumn = 'collectionloanitems.LoanDate';
        $returnDateColumn = 'collectionloanitems.ActualReturn';

        // ===================== DIPINJAM =====================

        // Jumlah katalog dipinjam
        $catalogLoan = CollectionLoanItem::join('collections', 'collections.ID', '=', 'collectionloanitems.Collection_id')
            // ->where('collectionloanitems.LoanStatus', 'Loan')
            ->whereYear($dateColumn, $year)
            ->selectRaw('MONTH(' . $dateColumn . ') as month, COUNT(DISTINCT collections.Catalog_id) as count')
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        // Jumlah eksemplar dipinjam
        $collectionLoan = CollectionLoanItem::join('collections', 'collections.ID', '=', 'collectionloanitems.Collection_id')
            // ->where('collectionloanitems.LoanStatus', 'Loan')
            ->whereYear($dateColumn, $year)
            ->selectRaw('MONTH(' . $dateColumn . ') as month, COUNT(collections.ID) as count')
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();


        // ===================== DIKEMBALIKAN =====================

        // Jumlah katalog dikembalikan
        $catalogReturn = CollectionLoanItem::join('collections', 'collections.ID', '=', 'collectionloanitems.Collection_id')
            // ->where('collectionloanitems.LoanStatus', 'Return')
            ->whereYear($returnDateColumn, $year)
            ->selectRaw('MONTH(' . $returnDateColumn . ') as month, COUNT(DISTINCT collections.Catalog_id) as count')
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        // Jumlah eksemplar dikembalikan
        $collectionReturn = CollectionLoanItem::join('collections', 'collections.ID', '=', 'collectionloanitems.Collection_id')
            // ->where('collectionloanitems.LoanStatus', 'Return')
            ->whereYear($returnDateColumn, $year)
            ->selectRaw('MONTH(' . $returnDateColumn . ') as month, COUNT(collections.ID) as count')
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $result = [
            'catalogLoan'      => [],
            'collectionLoan'   => [],
            'catalogReturn'    => [],
            'collectionReturn' => [],
        ];

        for ($m = 1; $m <= 12; $m++) {
            $result['catalogLoan'][]      = $catalogLoan[$m] ?? 0;
            $result['collectionLoan'][]   = $collectionLoan[$m] ?? 0;
            $result['catalogReturn'][]    = $catalogReturn[$m] ?? 0;
            $result['collectionReturn'][] = $collectionReturn[$m] ?? 0;
        }

        return response()->json($result);
    }

    // TREN KUNJUNGAN PERPUSTAKAAN
    public function loanCatalogCollectionByLocation(Request $request)
    {
        $month = $request->month ?? date('n');
        $year = $request->year ?? date('Y');

        $rows = DB::table('location_library AS l')
            ->leftJoin('collectionloans AS cl', 'cl.LocationLibrary_id', '=', 'l.ID')
            ->leftJoin('collectionloanitems AS cli', function ($join) use ($year, $month) {
                $join->on('cli.CollectionLoan_id', '=', 'cl.ID')
                    ->whereYear('cli.LoanDate', $year)
                    ->whereMonth('cli.LoanDate', $month);
            })
            ->leftJoin('collections AS c', 'c.ID', '=', 'cli.Collection_id')
            ->select(
                'l.ID',
                'l.Name',
                DB::raw('COUNT(DISTINCT c.Catalog_id) AS total_catalogs'),
                DB::raw('COUNT(c.ID) AS total_collections')
            )
            ->groupBy('l.ID', 'l.Name')
            ->havingRaw('COUNT(DISTINCT c.Catalog_id) > 0 OR COUNT(c.ID) > 0') // ⬅ filter hasil kosong
            ->get();

        return response()->json($rows);
    }

    // Tren Kunjungan Perpustakaan
    public function visitTrend(Request $request)
    {
        $year = $request->year ?? date('Y');

        // Inisialisasi 12 bulan
        $anggota = array_fill(0, 12, 0);
        $nonanggota = array_fill(0, 12, 0);
        $rombongan = array_fill(0, 12, 0);

        $dataMember = MemberGuesses::selectRaw("
                MONTH(CreateDate) AS month,
                NoAnggota,
                COUNT(*) AS total
            ")
            ->whereYear('CreateDate', $year)
            ->groupBy('month', 'NoAnggota')
            ->get();

        foreach ($dataMember as $row) {
            $index = $row->month - 1;

            if ($row->NoAnggota) {
                // Anggota
                $anggota[$index] += $row->total;
            } else {
                // Non Anggota
                $nonanggota[$index] += $row->total;
            }
        }

        $dataGroup = GroupGuesses::selectRaw("
                MONTH(CreateDate) AS month,
                COUNT(*) AS total
            ")
            ->whereYear('CreateDate', $year)
            ->groupBy('month')
            ->get();

        foreach ($dataGroup as $row) {
            $index = $row->month - 1;
            $rombongan[$index] += $row->total;
        }

        return response()->json([
            'anggota'      => $anggota,
            'nonanggota'   => $nonanggota,
            'rombongan'    => $rombongan,
            'year'         => $year
        ]);
    }

    // Distribusi Pengunjung Anggota, Non Anggota, Rombongan
    public function visitorDistribution(Request $request)
    {
        $year = $request->year ?? date('Y');

        $query = MemberGuesses::whereYear('CreateDate', $year)->get();

        // Anggota
        $anggota = (clone $query)->whereNotNull('NoAnggota')->count();

        // Non Anggota
        $nonanggota = (clone $query)->whereNull('NoAnggota')->count();

        // Rombongan
        $rombongan = GroupGuesses::whereYear('CreateDate', $year)->count();

        return response()->json([
            'anggota' => $anggota,
            'nonanggota' => $nonanggota,
            'rombongan' => $rombongan
        ]);
    }
}
