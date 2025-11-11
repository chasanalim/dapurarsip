<?php

namespace App\Http\Controllers;

use App\Models\Catalog;
use App\Models\Collection;
use App\Models\Member;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $summary = (object) [
            'catalogs' => Catalog::getSummary(),
            'collections' => Collection::getSummary(),
            'members' => Member::getSummary(),
            // Add other summary data as needed
        ];
        $year_range = range(2014, date('Y'));

        // dd($summary);

        return view('pages.dashboard.index', [
            'summary' => $summary,
            'year_range' => $year_range,
        ]);
    }
}
