<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use Illuminate\Http\Request;

class Dashboard2Controller extends Controller
{
    public function index()
    {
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

        return view('pages.dashboard.index2', compact('summaryDataLoan', 'summaryDataReturn'));
    }
}
