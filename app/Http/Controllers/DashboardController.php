<?php

namespace App\Http\Controllers;

use App\Models\Catalog;
use App\Models\Collection;
use App\Models\Member;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function catalogsAcquisition()
    {
        $summary = (object) [
            'catalogs' => Catalog::getSummary(),
            'collections' => Collection::getSummary(),
            'members' => Member::getSummary(),
            // Add other summary data as needed
        ];
        $year_range = range(2014, date('Y'));
        $month_range = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];

        // dd($summary);

        return view('pages.dashboard.catalogs-acquisition', [
            'summary' => $summary,
            'year_range' => $year_range,
            'month_range' => $month_range,
        ]);
    }

    public function catalogsCirculation() {
        $summaryLoan = Collection::getSummaryLoan();
        $summaryReturn = Collection::getSummaryReturn();

        $summaryDataLoan = [
            'total_judul' => $summaryLoan->total_judul ?? 0,
            'total_eksemplar' => $summaryLoan->total_eksemplar ?? 0,
            'total_anggota' => $summaryLoan->total_anggota ?? 0,
        ];

        $summaryDataReturn = [
            'total_judul' => $summaryReturn->total_judul ?? 0,
            'total_eksemplar' => $summaryReturn->total_eksemplar ?? 0,
            'total_anggota' => $summaryReturn->total_anggota ?? 0,
        ];

        return view('pages.dashboard.catalogs-sirculation', compact('summaryDataLoan', 'summaryDataReturn'));
    }
}
