<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use App\Models\SurveyActivity;
use App\Models\SurveyIncrement;
use App\Models\SurveyResponse;
use App\Models\SurveyUsage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class SurveyResponseController extends Controller
{
    public function index()
    {
        if (! request()->ajax()) {
            return view('pages.survey.responses.index');
        }

        $user = Auth::user();
        $locationLibraryId = $user->location_library_id ?? null;

        // Get all surveys with fill status
        $query = DB::table('surveys as s')
            ->select(
                's.id as survey_id',
                's.name as survey_name',
                's.description',
                's.periode',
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
            ->leftJoin('survey_responses as sr', function ($join) use ($locationLibraryId) {
                $join->on('s.id', '=', 'sr.survey_id')
                    ->where('sr.location_library_id', '=', $locationLibraryId);
            })
            ->where('s.is_active', 1)
            ->where('s.deleted_at', null);

        // Default filter: only open surveys
        if (request('show_all') !== 'true') {
            $query->where('s.open_date', '<=', now())
                ->where('s.close_date', '>=', now());
        }

        // Filter by type
        if (request()->filled('type')) {
            $type = request('type');
            if ($type === 'filled') {
                $query->whereNotNull('sr.id');
            } elseif ($type === 'unfilled') {
                $query->whereNull('sr.id');
            } elseif ($type === 'submitted') {
                $query->where('sr.is_submitted', 1);
            } elseif ($type === 'draft') {
                $query->where('sr.is_submitted', 0);
            }
        }

        // Filter by date
        if (request()->filled('date')) {
            $query->whereDate('sr.created_at', request('date'));
        }

        $query->orderByRaw('COALESCE(sr.created_at, s.created_at) desc');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('survey_status', function ($response) {
                $openDate = \Carbon\Carbon::parse($response->open_date);
                $closeDate = \Carbon\Carbon::parse($response->close_date);
                $now = \Carbon\Carbon::now();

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
                    if ($response->is_submitted) {
                        return '<span class="badge bg-success"><i class="ti ti-check me-1"></i>Terkirim</span>';
                    } else {
                        return '<span class="badge bg-info"><i class="ti ti-clock me-1"></i>Draft</span>';
                    }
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
                $data .= '<br/><small class="text-muted"><i class="ti ti-clock"></i> '.\Carbon\Carbon::parse($response->open_date)->format('d M Y').' - '.\Carbon\Carbon::parse($response->close_date)->format('d M Y').'</small>';
                $data .= '</div>';

                return $data;
            })
            ->editColumn('response_date', function ($response) {
                if ($response->response_date) {
                    return \Carbon\Carbon::parse($response->response_date)->format('d M Y H:i');
                }

                return '<span class="text-muted">-</span>';
            })
            ->rawColumns(['survey_name', 'survey_status', 'fill_status', 'action', 'response_date'])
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

        return view('pages.survey.responses.create', compact('survey'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'survey_id' => 'required|exists:surveys,id',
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
            $isSubmitted = $request->boolean('is_submitted', false);

            // Create survey response
            $response = SurveyResponse::create([
                'survey_id' => $validated['survey_id'],
                'location_library_id' => $user->location_library_id,
                'is_submitted' => $isSubmitted,
                'submitted_at' => $isSubmitted ? now() : null,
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

            $message = $isSubmitted ? 'Survei berhasil dikirim!' : 'Draft survei berhasil disimpan!';

            return redirect()->route('survey.responses.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: '.$e->getMessage());
        }
    }

    public function show($id)
    {
        $response = SurveyResponse::with([
            'survey.form',
            'locationLibrary',
            'increment',
            'usage',
            'activity',
        ])->findOrFail($id);

        // Check authorization
        $user = Auth::user();
        if ($response->location_library_id !== $user->location_library_id) {
            abort(403, 'Anda tidak memiliki akses ke response ini');
        }

        return view('pages.survey.responses.show', compact('response'));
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
        if ($response->location_library_id !== $user->location_library_id) {
            abort(403, 'Anda tidak memiliki akses ke response ini');
        }

        // Check if submitted
        if ($response->is_submitted) {
            return redirect()->route('survey.responses.show', $id)
                ->with('warning', 'Survei yang sudah terkirim tidak dapat diedit');
        }

        return view('pages.survey.responses.edit', compact('response'));
    }

    public function update(Request $request, $id)
    {
        $response = SurveyResponse::findOrFail($id);

        // Check authorization
        $user = Auth::user();
        if ($response->location_library_id !== $user->location_library_id) {
            abort(403, 'Anda tidak memiliki akses ke response ini');
        }

        // Check if submitted
        if ($response->is_submitted) {
            return redirect()->back()
                ->with('error', 'Survei yang sudah terkirim tidak dapat diedit');
        }

        $validated = $request->validate([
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

            $isSubmitted = $request->boolean('is_submitted', false);

            // Update response
            $response->update([
                'is_submitted' => $isSubmitted,
                'submitted_at' => $isSubmitted ? now() : null,
                'updated_by' => $user->ID,
            ]);

            // Update increment
            $response->increment()->updateOrCreate(
                ['response_id' => $response->id],
                [
                    'penambahan_judul_tercetak' => $validated['penambahan_judul_tercetak'] ?? null,
                    'penambahan_eksemplar_tercetak' => $validated['penambahan_eksemplar_tercetak'] ?? null,
                    'penambahan_judul_digital' => $validated['penambahan_judul_digital'] ?? null,
                    'penambahan_eksemplar_digital' => $validated['penambahan_eksemplar_digital'] ?? null,
                    'updated_by' => $user->ID,
                ]
            );

            // Update usage
            $response->usage()->updateOrCreate(
                ['response_id' => $response->id],
                [
                    'judul_tercetak_dimanfaatkan' => $validated['judul_tercetak_dimanfaatkan'] ?? null,
                    'eksemplar_tercetak_dimanfaatkan' => $validated['eksemplar_tercetak_dimanfaatkan'] ?? null,
                    'judul_digital_dimanfaatkan' => $validated['judul_digital_dimanfaatkan'] ?? null,
                    'eksemplar_digital_dimanfaatkan' => $validated['eksemplar_digital_dimanfaatkan'] ?? null,
                    'updated_by' => $user->ID,
                ]
            );

            // Update activity
            $response->activity()->updateOrCreate(
                ['response_id' => $response->id],
                [
                    'jumlah_peserta_kegiatan' => $validated['jumlah_peserta_kegiatan'] ?? null,
                    'jumlah_pemustaka_luring_daring' => $validated['jumlah_pemustaka_luring_daring'] ?? null,
                    'jumlah_pemustaka_fasilitas_tik' => $validated['jumlah_pemustaka_fasilitas_tik'] ?? null,
                    'updated_by' => $user->ID,
                ]
            );

            DB::commit();

            $message = $isSubmitted ? 'Survei berhasil dikirim!' : 'Draft survei berhasil diperbarui!';

            return redirect()->route('survey.responses.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: '.$e->getMessage());
        }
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

            // Check if submitted
            if ($response->is_submitted) {
                return response()->json([
                    'success' => false,
                    'message' => 'Survei yang sudah terkirim tidak dapat dihapus',
                ], 403);
            }

            DB::beginTransaction();

            // Delete related data (cascading will handle this, but explicit is better)
            $response->increment()->delete();
            $response->usage()->delete();
            $response->activity()->delete();
            $response->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Draft survei berhasil dihapus',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: '.$e->getMessage(),
            ], 500);
        }
    }
}
