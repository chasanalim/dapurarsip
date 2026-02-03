<?php

use App\Models\Survey;
use App\Models\SurveyResponse;
use App\Models\User;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    // Ensure we have location_library records for testing
    DB::table('location_library')->insertOrIgnore([
        ['ID' => 1, 'Code' => 'LIB001', 'Name' => 'Library One', 'Address' => 'Address 1'],
        ['ID' => 2, 'Code' => 'LIB002', 'Name' => 'Library Two', 'Address' => 'Address 2'],
        ['ID' => 3, 'Code' => 'LIB003', 'Name' => 'Library Three', 'Address' => 'Address 3'],
    ]);
});

it('displays responses page for a survey', function () {
    $user = User::factory()->create();
    $survey = Survey::factory()->create(['is_active' => 1]);

    $this->actingAs($user)
        ->get(route('survey.responses', $survey->id))
        ->assertSuccessful()
        ->assertViewIs('pages.survey.responses')
        ->assertViewHas('survey', function ($viewSurvey) use ($survey) {
            return $viewSurvey->id === $survey->id;
        });
});

it('returns datatable data for survey responses', function () {
    $user = User::factory()->create();
    $survey = Survey::factory()->create(['is_active' => 1]);

    // Create a response for one library
    SurveyResponse::create([
        'survey_id' => $survey->id,
        'location_library_id' => 1,
        'is_submitted' => true,
        'submitted_at' => now(),
        'created_by' => $user->ID,
        'updated_by' => $user->ID,
    ]);

    $this->actingAs($user)
        ->get(route('survey.responses', $survey->id), ['HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'])
        ->assertSuccessful()
        ->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data' => [
                '*' => [
                    'ID',
                    'Code',
                    'Name',
                    'is_submitted',
                    'submitted_at',
                ],
            ],
        ]);
});

it('shows correct submission status in datatable', function () {
    $user = User::factory()->create();
    $survey = Survey::factory()->create(['is_active' => 1]);

    // Create a response for Library One
    SurveyResponse::create([
        'survey_id' => $survey->id,
        'location_library_id' => 1,
        'is_submitted' => true,
        'submitted_at' => now(),
        'created_by' => $user->ID,
        'updated_by' => $user->ID,
    ]);

    $response = $this->actingAs($user)
        ->get(route('survey.responses', $survey->id), ['HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'])
        ->assertSuccessful()
        ->json();

    // Check that we have data
    expect($response['data'])->not->toBeEmpty();

    // Find Library One in the results
    $libraryOne = collect($response['data'])->firstWhere('ID', 1);
    expect($libraryOne)->not->toBeNull();
    expect($libraryOne['is_submitted'])->toContain('Sudah Mengisi');

    // Find Library Two (should not have submitted)
    $libraryTwo = collect($response['data'])->firstWhere('ID', 2);
    expect($libraryTwo)->not->toBeNull();
    expect($libraryTwo['is_submitted'])->toContain('Belum Mengisi');
});

it('requires authentication to view responses', function () {
    $survey = Survey::factory()->create(['is_active' => 1]);

    $this->get(route('survey.responses', $survey->id))
        ->assertRedirect(route('login'));
});

it('returns 404 for non-existent survey', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('survey.responses', 999))
        ->assertNotFound();
});
