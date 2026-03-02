<?php

namespace App\Http\Controllers;

use App\Helpers\DateHelper;
use App\Models\Catalog;
use App\Models\Collection;
use App\Models\GuestSummary;
use App\Models\Member;
use App\Models\Location;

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

    public function catalogsCirculation()
    {
        $year_range = DateHelper::yearList();
        $month_range = DateHelper::monthList();

        $summaryLoan = Collection::getSummaryLoan();
        $summaryReturn = Collection::getSummaryReturn();

        return view('pages.dashboard.catalogs-sirculation', [
            'summaryLoan' => $summaryLoan,
            'summaryReturn' => $summaryReturn,
            'year_range' => $year_range,
            'month_range' => $month_range,
        ]);
    }

    public function guestBook()
    {
        $year_range = DateHelper::yearList();
        $month_range = DateHelper::monthList();

        $dailyGuest = GuestSummary::daily();
        $monthlyGuest = GuestSummary::monthly();
        $yearlyGuest = GuestSummary::yearly();

        $locations = Location::all();

        return view('pages.dashboard.guest-book', [
            'year_range' => $year_range,
            'month_range' => $month_range,
            'dailyGuest' => $dailyGuest,
            'monthlyGuest' => $monthlyGuest,
            'yearlyGuest' => $yearlyGuest,
            'locations' => $locations
        ]);
    }
}
