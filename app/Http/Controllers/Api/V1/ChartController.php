<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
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

        $catalogs = DB::table('collections as c')
            ->join('catalogs as cat', 'c.Catalog_id', '=', 'cat.ID')
            ->selectRaw('cat.Location, COUNT(*) as total')
            ->whereMonth('c.CreateDate', $month)
            ->groupBy('cat.Location')
            ->pluck('total', 'cat.Location');

        $collections = DB::table('collections as c')
            ->join('catalogs as cat', 'c.Catalog_id', '=', 'cat.ID')
            ->selectRaw('cat.Location, COUNT(*) as total')
            ->whereMonth('c.CreateDate', $month)
            ->groupBy('cat.Location')
            ->pluck('total', 'cat.Location');

        // Gabungkan semua lokasi
        $locations = $catalogs->keys()->merge($collections->keys())->unique();

        // Siapkan data akhir
        $data = $locations->map(function ($location) use ($catalogs, $collections) {
            return [
                'location' => $location,
                'countCatalogs' => $catalogs[$location] ?? 0,
                'countCollections' => $collections[$location] ?? 0,
            ];
        });

        return response()->json($data);
    }
}
