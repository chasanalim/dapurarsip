<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use App\Models\SurveyActivity;
use App\Models\SurveyIncrement;
use App\Models\SurveyResponse;
use App\Models\SurveyUsage;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\DataTables;

class SurveyResponseController extends Controller
{
    public function index()
    {
        if (! request()->ajax()) {
            return view('pages.survey.responses.index');
        }

        $user = Auth::user();
        $locationLibraries = $user->locationLibraries ?? [];

        // Get all surveys with fill status
        $query = DB::table('surveys as s')
            ->select(
                's.id as survey_id',
                's.name as survey_name',
                's.description',
                's.periode',
                's.frequency_code',
                's.open_date',
                's.close_date',
                'f.name as form_name',
                'freq.Name as frequency',
                'sr.id as response_id',
                'sr.is_submitted',
                'sr.submitted_at',
                'sr.created_at as response_date',
                'sr.updated_at as last_updated'
            )
            ->leftJoin('forms as f', 's.form_id', '=', 'f.id')
            ->leftJoin('refferenceitems as freq', function ($join) {
                $join->on('s.frequency_code', '=', 'freq.Code')
                    ->where('freq.Refference_id', 151);
            })
            ->leftJoin('survey_responses as sr', function ($join) {
                $join->on('s.id', '=', 'sr.survey_id')
                    ->join('userloclibforcol as ull', 'sr.location_library_id', '=', 'ull.LocLib_id')
                    ->where('ull.User_id', '=', Auth::id());
            })
            ->where('s.is_active', 1)
            ->where('s.deleted_at', null);

        // Filter by status from tabs
        $status = request('status');
        if ($status === 'open') {
            // Open: survey masih terbuka (belum tutup) DAN belum terisi
            $query->where('s.open_date', '<=', now())
                ->where('s.close_date', '>=', now())
                ->whereNull('sr.id');
        } elseif ($status === 'closed') {
            // Closed: survey sudah tutup DAN belum terisi
            $query->where('s.close_date', '<', now())
                ->whereNull('sr.id');
        } elseif ($status === 'filled') {
            // Filled: sudah diisi (terlepas dari status survey)
            $query->where('sr.is_submitted', 1);
        }

        // Default sorting
        if ($status === 'filled') {
            $query->orderByRaw('COALESCE(sr.created_at, s.created_at) desc');
        } else {
            $query->orderBy('s.close_date', 'desc');
        }

        // dd($query->get());

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('survey_status', function ($response) {
                $openDate = Carbon::parse($response->open_date);
                $closeDate = Carbon::parse($response->close_date);
                $now = Carbon::now();

                if ($now->lt($openDate)) {
                    return '<span class="badge bg-secondary">Belum Dibuka</span>';
                } elseif ($now->gt($closeDate)) {
                    return '<span class="badge bg-danger">Ditutup</span>';
                } else {
                    return '<span class="badge bg-success">Terbuka</span>';
                }
            })
            ->addColumn('fill_status', function ($response) {
                if ($response->response_id) {
                    return '<span class="badge bg-success"><i class="ti ti-check me-1"></i>Terisi</span>';
                } else {
                    return '<span class="badge bg-warning"><i class="ti ti-alert-circle me-1"></i>Belum Terisi</span>';
                }
            })
            ->addColumn('action', function ($response) {
                return view('pages.survey.responses.partials.actions', compact('response'))->render();
            })
            ->editColumn('survey_name', function ($response) {
                $data = '<div>';
                $data .= '<strong>'.e($response->survey_name).'</strong>';
                if ($response->description) {
                    $data .= '<br/><small class="text-muted">'.e($response->description).'</small>';
                }
                $data .= '<br/><small class="text-muted"><i class="ti ti-calendar"></i> Periode: '.e($response->periode).'</small>';
                $data .= '<br/><small class="text-muted"><i class="ti ti-clock"></i> '.Carbon::parse($response->open_date)->format('d M Y').' - '.Carbon::parse($response->close_date)->format('d M Y').'</small>';
                $data .= '</div>';

                return $data;
            })
            ->editColumn('response_date', function ($response) {
                if ($response->response_date) {
                    return Carbon::parse($response->response_date)->format('d M Y H:i');
                }

                return '<span class="text-muted">-</span>';
            })
            ->editColumn('open_date', function ($response) {
                if ($response->open_date) {
                    return Carbon::parse($response->open_date)->format('d M Y');
                }

                return '<span class="text-muted">-</span>';
            })
            ->editColumn('close_date', function ($response) {
                if ($response->close_date) {
                    return Carbon::parse($response->close_date)->format('d M Y');
                }

                return '<span class="text-muted">-</span>';
            })
            ->rawColumns(['survey_name', 'survey_status', 'fill_status', 'action', 'response_date', 'open_date', 'close_date'])
            ->make(true);
    }

    public function create(Request $request)
    {
        $surveyId = $request->get('survey_id');

        if (! $surveyId) {
            return redirect()->route('survey.responses.index')
                ->with('error', 'Survey ID tidak ditemukan');
        }

        $survey = Survey::with('form')->findOrFail($surveyId);
        $user = Auth::user();

        // Check if already filled
        $existingResponse = SurveyResponse::where('survey_id', $surveyId)
            ->where('location_library_id', $user->location_library_id)
            ->first();

        if ($existingResponse) {
            return redirect()->route('survey.responses.edit', $existingResponse->id)
                ->with('info', 'Anda sudah mengisi survei ini. Silakan edit jika perlu.');
        }

        return view('pages.forms.list.'.$survey->form->path, [
            'survey' => $survey,
            'response' => null,
            'is_view_only' => false,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'survey_id' => 'required|exists:surveys,id',
            'location_library_id' => 'required|exists:location_library,ID',
            'is_submitted' => 'boolean',
            // Increment fields
            'penambahan_judul_tercetak' => 'nullable|integer|min:0',
            'penambahan_eksemplar_tercetak' => 'nullable|integer|min:0',
            'penambahan_judul_digital' => 'nullable|integer|min:0',
            'penambahan_eksemplar_digital' => 'nullable|integer|min:0',
            // Usage fields
            'judul_tercetak_dimanfaatkan' => 'nullable|integer|min:0',
            'eksemplar_tercetak_dimanfaatkan' => 'nullable|integer|min:0',
            'judul_digital_dimanfaatkan' => 'nullable|integer|min:0',
            'eksemplar_digital_dimanfaatkan' => 'nullable|integer|min:0',
            // Activity fields
            'jumlah_peserta_kegiatan' => 'nullable|integer|min:0',
            'jumlah_pemustaka_luring_daring' => 'nullable|integer|min:0',
            'jumlah_pemustaka_fasilitas_tik' => 'nullable|integer|min:0',
        ]);

        try {
            DB::beginTransaction();

            $user = Auth::user();
            // Selalu submit ketika menyimpan, tidak ada draft lagi
            $isSubmitted = true;

            // Create survey response
            $response = SurveyResponse::create([
                'survey_id' => $validated['survey_id'],
                'location_library_id' => $request->location_library_id,
                'is_submitted' => $isSubmitted,
                'submitted_at' => now(),
                'created_by' => $user->ID,
                'updated_by' => $user->ID,
            ]);

            // Create survey increment
            SurveyIncrement::create([
                'response_id' => $response->id,
                'penambahan_judul_tercetak' => $validated['penambahan_judul_tercetak'] ?? null,
                'penambahan_eksemplar_tercetak' => $validated['penambahan_eksemplar_tercetak'] ?? null,
                'penambahan_judul_digital' => $validated['penambahan_judul_digital'] ?? null,
                'penambahan_eksemplar_digital' => $validated['penambahan_eksemplar_digital'] ?? null,
                'created_by' => $user->ID,
                'updated_by' => $user->ID,
            ]);

            // Create survey usage
            SurveyUsage::create([
                'response_id' => $response->id,
                'judul_tercetak_dimanfaatkan' => $validated['judul_tercetak_dimanfaatkan'] ?? null,
                'eksemplar_tercetak_dimanfaatkan' => $validated['eksemplar_tercetak_dimanfaatkan'] ?? null,
                'judul_digital_dimanfaatkan' => $validated['judul_digital_dimanfaatkan'] ?? null,
                'eksemplar_digital_dimanfaatkan' => $validated['eksemplar_digital_dimanfaatkan'] ?? null,
                'created_by' => $user->ID,
                'updated_by' => $user->ID,
            ]);

            // Create survey activity
            SurveyActivity::create([
                'response_id' => $response->id,
                'jumlah_peserta_kegiatan' => $validated['jumlah_peserta_kegiatan'] ?? null,
                'jumlah_pemustaka_luring_daring' => $validated['jumlah_pemustaka_luring_daring'] ?? null,
                'jumlah_pemustaka_fasilitas_tik' => $validated['jumlah_pemustaka_fasilitas_tik'] ?? null,
                'created_by' => $user->ID,
                'updated_by' => $user->ID,
            ]);

            DB::commit();

            // Check if request is AJAX
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Survei berhasil dikirim!',
                    'data' => [
                        'response_id' => $response->id,
                    ],
                ]);
            }

            return redirect()->route('survey.responses.index')
                ->with('success', 'Survei berhasil dikirim!');
        } catch (\Exception $e) {
            Log::error('Error storing survey response: '.$e->getMessage());
            DB::rollBack();

            // Check if request is AJAX
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: '.$e->getMessage(),
                ], 500);
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: '.$e->getMessage());
        }
    }

    public function show($id)
    {
        $response = SurveyResponse::findOrFail($id);
        $form = $response->survey()->with('form')->first()->form;

        // Check authorization
        // $user = Auth::user();
        // if (($response->location_library_id !== $user->location_library_id) || $user->is_admin == 1) {
        //     abort(403, 'Anda tidak memiliki akses ke response ini');
        // }

        return view('pages.forms.list.'.$form->path, ['is_view_only' => true, 'survey' => $response->survey, 'location_library' => $response->locationLibrary()->first(), 'response' => $response]);
    }

    public function edit($id)
    {
        $response = SurveyResponse::with([
            'survey.form',
            'increment',
            'usage',
            'activity',
        ])->findOrFail($id);

        // Check authorization
        $user = Auth::user();
        if (($response->location_library_id !== $user->location_library_id) || $user->is_admin == 1) {
            abort(403, 'Anda tidak memiliki akses ke response ini');
        }

        // Survei yang sudah terisi tidak dapat diedit lagi
        return redirect()->route('survey.responses.show', $id)
            ->with('warning', 'Survei yang sudah terisi tidak dapat diedit');
    }

    public function update(Request $request, $id)
    {
        $response = SurveyResponse::findOrFail($id);

        // Check authorization
        $user = Auth::user();
        if ($response->location_library_id !== $user->location_library_id) {
            abort(403, 'Anda tidak memiliki akses ke response ini');
        }

        // Survei yang sudah terisi tidak dapat diedit lagi
        return redirect()->back()
            ->with('error', 'Survei yang sudah terisi tidak dapat diedit');
    }

    public function destroy($id)
    {
        try {
            $response = SurveyResponse::findOrFail($id);

            // Check authorization
            $user = Auth::user();
            if ($response->location_library_id !== $user->location_library_id) {
                abort(403, 'Anda tidak memiliki akses ke response ini');
            }

            // Survei yang sudah terisi tidak dapat dihapus
            return response()->json([
                'success' => false,
                'message' => 'Survei yang sudah terisi tidak dapat dihapus',
            ], 403);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: '.$e->getMessage(),
            ], 500);
        }
    }
}
