<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\CollectionLoanItem;
use App\Models\LocationLibrary;
use App\Models\MemberGuesses;


class ChartController extends Controller
{
    public function catalogGrowthMonthly(Request $request)
    {
        $request->validate([
            'year' => 'nullable|integer|min:2000|max:' . date('Y'),
        ]);

        $year = $request->year ?? date('Y');

        // 1️⃣ Ambil jumlah katalog sampai AKHIR tahun sebelumnya
        $baseTotal = DB::table('catalogs')
            ->whereYear('CreateDate', '<', $year)
            ->count();

        // 2️⃣ Ambil data pertambahan per bulan di tahun berjalan

        $monthlyRows = DB::table('catalogs')
            ->selectRaw('MONTH(CreateDate) AS month_num, DATE_FORMAT(CreateDate, "%b") AS month, COUNT(*) as monthly_count')
            ->whereYear('CreateDate', $year)
            ->groupBy('month_num', 'month')
            ->get();

        // 3️⃣ Bangun data kumulatif Jan–Des
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        $totals = [];
        $growth = [];

        $runningTotal = $baseTotal;
        $prevTotal = $baseTotal;

        $monthlyMap = $monthlyRows->keyBy('month_num');

        foreach (range(1, 12) as $m) {
            $monthlyAdd = $monthlyMap[$m]->monthly_count ?? 0;
            $runningTotal += $monthlyAdd;

            $totals[] = $runningTotal;
            $growth[] = $monthlyAdd;

            $prevTotal = $runningTotal;
        }

        return response()->json([
            'months' => $months,
            'totals' => $totals,
            'growth' => $growth
        ]);
    }

    public function collectionGrowthMonthly(Request $request)
    {
        $request->validate([
            'year' => 'nullable|integer|min:2000|max:' . date('Y'),
        ]);

        $year = $request->year ?? date('Y');
        $data = DB::table('collections')
            ->selectRaw('MONTH(CreateDate) as month, COUNT(*) as count')
            ->whereYear('CreateDate', $year)
            ->groupByRaw('MONTH(CreateDate)')
            ->get();

        return response()->json($data->pluck('count')->toArray());
    }

    public function catalogsCollectionsGrowthMonthly(Request $request)
    {
        $request->validate([
            'year' => 'nullable|integer|min:2000|max:' . date('Y'),
        ]);

        $year = $request->year ?? date('Y');
        $type = $request->type ?? 'cetak';

        switch ($type) {
            case 'digital':
                return response()->json([
                    'months' => ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12'],
                    'catalogCounts' => [23, 45, 12, 67, 34, 89, 90, 34, 23, 56, 78, 12],
                    'collectionCounts' => [42, 64, 23, 78, 45, 92, 88, 45, 34, 67, 89, 23],
                ]);

                break;
            case 'cetak':
                $catalogs = DB::table('catalogs')
                    ->selectRaw('MONTH(CreateDate) as month, COUNT(*) as total')
                    ->whereYear('CreateDate', $year)
                    ->groupBy('month')
                    ->pluck('total', 'month');

                $collections = DB::table('collections')
                    ->selectRaw('MONTH(CreateDate) as month, COUNT(*) as total')
                    ->whereYear('CreateDate', $year)
                    ->groupBy('month')
                    ->pluck('total', 'month');

                // Normalisasi: bulan 1–12 pasti ada, jika kosong → 0
                $data = collect(range(1, 12))->map(function ($month) use ($catalogs, $collections) {
                    return [
                        'month' => $month,
                        'countCatalogs' => $catalogs[$month] ?? 0,
                        'countCollections' => $collections[$month] ?? 0
                    ];
                });

                return response()->json([
                    'months' => $data->pluck('month'),
                    'catalogCounts' => $data->pluck('countCatalogs'),
                    'collectionCounts' => $data->pluck('countCollections'),
                ]);

                break;
            default:
                abort(400, 'Invalid type parameter');

                break;
        }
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

    public function visitTrend(Request $request)
    {
        $year = $request->year ?? date('Y');

        // Inisialisasi array 12 bulan
        $anggota = array_fill(0, 12, 0);
        $nonanggota = array_fill(0, 12, 0);
        $rombongan = array_fill(0, 12, 0); // placeholder rombongan (belum ada data)

        // Ambil data kunjungan berdasarkan tahun
        $data = MemberGuesses::selectRaw("
                MONTH(CreateDate) AS month,
                NoAnggota,
                COUNT(*) AS total
            ")
            ->whereYear('CreateDate', $year)
            ->groupBy('month', 'NoAnggota')
            ->get();

        foreach ($data as $row) {
            $index = $row->month - 1;

            if ($row->NoAnggota) {
                // Jika NO ANGGOTA TIDAK NULL → Anggota
                $anggota[$index] += $row->total;
            } else {
                // Jika NULL → Non-Anggota
                $nonanggota[$index] += $row->total;
            }
        }

        return response()->json([
            'anggota'      => $anggota,
            'nonanggota'   => $nonanggota,
            'rombongan'    => $rombongan, // 0 semua (sementara)
            'year'         => $year
        ]);
    }


}
