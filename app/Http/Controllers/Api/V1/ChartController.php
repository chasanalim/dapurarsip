<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChartController extends Controller
{
    public function catalogGrowthMonthly(Request $request)
    {
        $request->validate([
            'year' => 'nullable|integer|min:2000|max:' . date('Y'),
        ]);

        $year = $request->year ?? date('Y');
        $data = DB::table('catalogs')
            ->selectRaw('MONTH(CreateDate) as month, COUNT(*) as count')
            ->whereYear('CreateDate', $year)
            ->groupByRaw('MONTH(CreateDate)')
            ->get();

        return response()->json($data->pluck('count')->toArray());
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
    }

    public function catalogCollectionByLocation(Request $request)
    {
        $request->validate([
            'month' => 'nullable|integer|min:1|max:12',
        ]);

        $month = $request->month ?? date('m');
        $year = $request->year ?? date('Y');
        $date = Carbon::parse($year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-01')->endOfMonth()->toDateString();

        $data = DB::table('location_library as ll')
            ->join('collections as col', 'col.Location_Library_id', '=', 'll.ID')
            ->selectRaw('ll.Name, COUNT(col.ID) as total_collections, COUNT(DISTINCT col.Catalog_id) as total_catalogs')
            ->where('col.CreateDate', '<=', $date)
            ->groupBy('ll.ID')
            ->get();

        return response()->json($data);
    }
}
