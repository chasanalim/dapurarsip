<?php

namespace App\Http\Controllers;

use App\Models\Catalog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $catalog = Catalog::first();
        return response()->json($catalog);
    }
}
