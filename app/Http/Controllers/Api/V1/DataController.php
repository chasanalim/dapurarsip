<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\LocationLibrary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DataController extends Controller
{
    public function locationLibraries(Request $request)
    {

        $locationLibraries = LocationLibrary::fetchDataByKeyword($request->input('keyword'));

        return response()->json($locationLibraries);
    }

    public function surveysLocationLibrariesAvail(Request $request)
    {
        $user = $request->user();

        $locationLibraries = DB::table('userloclibforcol as ulc')
            ->join('location_library as ll', 'ulc.LocLib_id', '=', 'll.ID')
            ->select('ll.ID', 'll.Code', 'll.Name')
            ->where('ulc.User_id', $user->ID);

        if ($request->has('survey_id')) {
            $surveyId = $request->input('survey_id');
            
            $locationLibraries->whereNotExists(function ($query) use ($surveyId) {
                $query->select(DB::raw(1))
                      ->from('survey_responses as sr')
                      ->whereColumn('sr.location_library_id', 'll.ID')
                      ->where('sr.survey_id', $surveyId);
            });
        }

        if ($request->has('keyword')) {
            $keyword = $request->input('keyword');
            $locationLibraries->where(function ($query) use ($keyword) {
                $query->where('ll.Code', 'like', "%$keyword%")
                      ->orWhere('ll.Name', 'like', "%$keyword%");
            });
        }

        return response()->json($locationLibraries->get());
    }

    public function authUsers(Request $request)
    {
        return response()->json($request->user());
    }
}
