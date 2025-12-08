<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class SurveyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!request()->ajax()) {
            $frequencies = DB::table('refferenceitems')
                ->where('Refference_id', 151)
                ->pluck('Name', 'Code');
            
            $forms = DB::table('forms')
                ->where('is_active', 1)
                ->get();
                
            return view('pages.survey.index', ['frequencies' => $frequencies, 'forms' => $forms]);
        }
        
        $surveys = DB::table('surveys as s')->select('s.id', 's.name', 's.description', 's.frequency_code', 'freq.Name as frequency', 's.periode as period', 's.open_date', 's.close_date', 's.is_active')
        ->join('refferenceitems as freq', function ($join) {
            $join->on('s.frequency_code', '=', 'freq.Code')
                 ->where('freq.Refference_id', 151);
        });

        return DataTables::of($surveys)
            ->addColumn('action', function ($survey) {
                return view('pages.survey.partials.actions', compact('survey'))->render();
            })
            ->editColumn('name', function ($survey) {
                $data = '<strong>' . e($survey->name) . '</strong>';
                $data .= $survey->description ? '<br/><small class="text-muted">' . e($survey->description) . '</small>' : '';
                return $data;
            })
            ->rawColumns(['name', 'action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $survey = Survey::findOrFail($id);

        return view('pages.forms.list.periodic', ['survey' => $survey]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
