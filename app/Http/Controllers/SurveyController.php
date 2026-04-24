<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSurveyRequest;
use App\Http\Requests\UpdateSurveyRequest;
use App\Models\Survey;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class SurveyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (! request()->ajax()) {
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
            })
            ->where('s.deleted_at', null)
            ->orderBy('s.created_at', 'desc');

        return DataTables::of($surveys)
            ->addIndexColumn()
            ->addColumn('action', function ($survey) {
                return view('pages.survey.partials.actions', compact('survey'))->render();
            })
            ->editColumn('name', function ($survey) {
                $data = '<strong>'.e($survey->name).'</strong>';
                $data .= $survey->description ? '<br/><small class="text-muted">'.e($survey->description).'</small>' : '';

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
    public function store(StoreSurveyRequest $request)
    {
        try {
            // Parse date range
            $dateRange = explode(' - ', $request->date_range);
            $openDate = Carbon::createFromFormat('m/d/Y', trim($dateRange[0]))->format('Y-m-d');
            $closeDate = Carbon::createFromFormat('m/d/Y', trim($dateRange[1]))->format('Y-m-d');

            // Build period based on frequency
            $period = $this->buildPeriod($request);

            // Create survey
            $survey = Survey::create([
                'name' => $request->name,
                'description' => $request->description,
                'form_id' => $request->form_id,
                'frequency_code' => $request->frequency_code,
                'periode' => $period,
                'open_date' => $openDate,
                'close_date' => $closeDate,
                'is_active' => 1,
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Survei berhasil ditambahkan',
                'data' => $survey,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menambahkan survei',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Build period string based on frequency and selected period fields.
     */
    protected function buildPeriod(StoreSurveyRequest|UpdateSurveyRequest $request): string
    {
        $year = $request->period_year;

        return match ($request->frequency_code) {
            'MONTHLY' => $year.'-'.str_pad($request->period_month, 2, '0', STR_PAD_LEFT),
            'QUARTERLY' => $request->period_quarter,
            'SEMESTER' => $year.'-S'.$request->period_semester,
            'YEARLY' => (string) $year,
            default => $year,
        };
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $survey = Survey::findOrFail($id);

        return view('pages.forms.list.periodic', [
            'survey' => $survey,
            'response' => null,
            'is_view_only' => false,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $survey = Survey::findOrFail($id);

            $frequencies = DB::table('refferenceitems')
                ->where('Refference_id', 151)
                ->pluck('Name', 'Code');

            $forms = DB::table('forms')
                ->where('is_active', 1)
                ->get();

            // Parse period to get individual components
            $periodData = $this->parsePeriod($survey->periode, $survey->frequency_code);

            return response()->json([
                'success' => true,
                'data' => [
                    'survey' => $survey,
                    'frequencies' => $frequencies,
                    'forms' => $forms,
                    'period' => $periodData,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data survei',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSurveyRequest $request, string $id)
    {
        try {
            $survey = Survey::findOrFail($id);

            // Parse date range
            $dateRange = explode(' - ', $request->date_range);
            $openDate = Carbon::createFromFormat('m/d/Y', trim($dateRange[0]))->format('Y-m-d');
            $closeDate = Carbon::createFromFormat('m/d/Y', trim($dateRange[1]))->format('Y-m-d');

            // Build period based on frequency
            $period = $this->buildPeriod($request);

            // Update survey
            $survey->update([
                'name' => $request->name,
                'description' => $request->description,
                'form_id' => $request->form_id,
                'frequency_code' => $request->frequency_code,
                'periode' => $period,
                'open_date' => $openDate,
                'close_date' => $closeDate,
                'updated_by' => Auth::id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Survei berhasil diperbarui',
                'data' => $survey,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui survei',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $survey = Survey::findOrFail($id);
            $survey->delete(); // Soft delete

            return response()->json([
                'success' => true,
                'message' => 'Survei berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus survei',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Parse period string to get individual components.
     */
    protected function parsePeriod(string $period, string $frequencyCode): array
    {
        $result = [
            'year' => null,
            'month' => null,
            'quarter' => null,
            'semester' => null,
        ];

        switch ($frequencyCode) {
            case 'MONTHLY':
                // Format: YYYY-MM
                [$year, $month] = explode('-', $period);
                $result['year'] = (int) $year;
                $result['month'] = (int) $month;
                break;
            case 'QUARTERLY':
                // Format: YYYY-Q1, YYYY-Q2, etc.
                $result['quarter'] = $period;
                if (preg_match('/(\d{4})-Q(\d)/', $period, $matches)) {
                    $result['year'] = (int) $matches[1];
                }
                break;
            case 'SEMESTER':
                // Format: YYYY-S1 or YYYY-S2
                [$year, $semester] = explode('-S', $period);
                $result['year'] = (int) $year;
                $result['semester'] = (int) $semester;
                break;
            case 'YEARLY':
                // Format: YYYY
                $result['year'] = (int) $period;
                break;
        }

        return $result;
    }

    /**
     * Display the responses for a specific survey.
     */
    public function responses(string $id)
    {
        $survey = Survey::findOrFail($id);

        if (! request()->ajax()) {
            return view('pages.survey.responses', ['survey' => $survey]);
        }

        $locationLibraries = DB::table('location_library as ll')
            ->select(
                'll.ID',
                'll.Code',
                'll.Name',
                DB::raw('COALESCE(sr.is_submitted, 0) as is_submitted'),
                'sr.submitted_at',
                'sr.id as response_id'
            )
            ->leftJoin('survey_responses as sr', function ($join) use ($id) {
                $join->on('ll.ID', '=', 'sr.location_library_id')
                    ->where('sr.survey_id', '=', $id);
            })
            ->orderBy('ll.Name');

        return DataTables::of($locationLibraries)
            ->addIndexColumn()
            ->editColumn('is_submitted', function ($library) {
                if ($library->is_submitted) {
                    return '<span class="badge bg-success">Sudah Mengisi</span>';
                }

                return '<span class="badge bg-secondary">Belum Mengisi</span>';
            })
            ->editColumn('submitted_at', function ($library) {
                if ($library->submitted_at) {
                    return Carbon::parse($library->submitted_at)->format('d/m/Y H:i');
                }

                return '-';
            })
            ->addColumn('action', function ($library) {
                if ($library->response_id) {
                    return '<a href="'.route('survey.responses.show', $library->response_id).'" class="btn btn-sm btn-info" title="Lihat Isi Survei"><i class="ti ti-eye"></i></a>';
                }

                return '<span class="text-muted">-</span>';
            })
            ->rawColumns(['is_submitted', 'action'])
            ->make(true);
    }
}
