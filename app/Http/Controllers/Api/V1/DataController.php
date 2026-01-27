<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\LocationLibrary;
use Illuminate\Http\Request;

class DataController extends Controller
{
    public function locationLibraries(Request $request)
    {

        $locationLibraries = LocationLibrary::fetchDataByKeyword($request->input('keyword'));

        return response()->json($locationLibraries);
    }

    public function authUsers(Request $request)
    {
        $users = auth()->user();

        return response()->json($users);
    }
}
