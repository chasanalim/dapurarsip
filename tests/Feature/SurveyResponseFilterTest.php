<?php

use App\Models\Survey;
use App\Models\SurveyResponse;
use App\Models\User;
use Illuminate\Support\Facades\DB;

it('shows only unfilled surveys in open tab', function () {
    // Setup location_library
    DB::table('location_library')->insertOrIgnore([
        'ID' => 1,
        'Code' => 'TEST001',
        'Name' => 'Test Library',
        'Address' => 'Test Address',
    ]);

    $user = User::factory()->create([
        'location_library_id' => 1,
    ]);

    // Create an open survey (not filled)
    $openSurvey = Survey::factory()->create([
        'is_active' => 1,
        'open_date' => now()->subDays(5),
        'close_date' => now()->addDays(25),
    ]);

    // Create another open survey (filled)
    $filledSurvey = Survey::factory()->create([
        'is_active' => 1,
        'open_date' => now()->subDays(5),
        'close_date' => now()->addDays(25),
    ]);

    // Create response for the filled survey
    SurveyResponse::create([
        'survey_id' => $filledSurvey->id,
        'location_library_id' => 1,
        'is_submitted' => true,
        'submitted_at' => now(),
        'created_by' => $user->ID,
        'updated_by' => $user->ID,
    ]);

    // Request open tab
    $response = $this->actingAs($user)
        ->getJson(route('survey.responses.index', ['status' => 'open']));

    $response->assertSuccessful();

    $data = $response->json('data');

    // Only unfilled open survey should be shown
    expect($data)->toHaveCount(1);
    expect($data[0]['survey_id'])->toBe($openSurvey->id);
});

it('shows only filled surveys in filled tab', function () {
    DB::table('location_library')->insertOrIgnore([
        'ID' => 1,
        'Code' => 'TEST001',
        'Name' => 'Test Library',
        'Address' => 'Test Address',
    ]);

    $user = User::factory()->create([
        'location_library_id' => 1,
    ]);

    // Create an open survey (not filled)
    $openSurvey = Survey::factory()->create([
        'is_active' => 1,
        'open_date' => now()->subDays(5),
        'close_date' => now()->addDays(25),
    ]);

    // Create another open survey (filled)
    $filledSurvey = Survey::factory()->create([
        'is_active' => 1,
        'open_date' => now()->subDays(5),
        'close_date' => now()->addDays(25),
    ]);

    // Create response for the filled survey
    SurveyResponse::create([
        'survey_id' => $filledSurvey->id,
        'location_library_id' => 1,
        'is_submitted' => true,
        'submitted_at' => now(),
        'created_by' => $user->ID,
        'updated_by' => $user->ID,
    ]);

    // Request filled tab
    $response = $this->actingAs($user)
        ->getJson(route('survey.responses.index', ['status' => 'filled']));

    $response->assertSuccessful();

    $data = $response->json('data');

    // Only filled survey should be shown
    expect($data)->toHaveCount(1);
    expect($data[0]['survey_id'])->toBe($filledSurvey->id);
});

it('shows only unfilled closed surveys in closed tab', function () {
    DB::table('location_library')->insertOrIgnore([
        'ID' => 1,
        'Code' => 'TEST001',
        'Name' => 'Test Library',
        'Address' => 'Test Address',
    ]);

    $user = User::factory()->create([
        'location_library_id' => 1,
    ]);

    // Create a closed survey (not filled)
    $closedSurvey = Survey::factory()->create([
        'is_active' => 1,
        'open_date' => now()->subDays(30),
        'close_date' => now()->subDays(5),
    ]);

    // Create another closed survey (filled)
    $filledClosedSurvey = Survey::factory()->create([
        'is_active' => 1,
        'open_date' => now()->subDays(30),
        'close_date' => now()->subDays(5),
    ]);

    // Create response for the filled closed survey
    SurveyResponse::create([
        'survey_id' => $filledClosedSurvey->id,
        'location_library_id' => 1,
        'is_submitted' => true,
        'submitted_at' => now(),
        'created_by' => $user->ID,
        'updated_by' => $user->ID,
    ]);

    // Request closed tab
    $response = $this->actingAs($user)
        ->getJson(route('survey.responses.index', ['status' => 'closed']));

    $response->assertSuccessful();

    $data = $response->json('data');

    // Only unfilled closed survey should be shown
    expect($data)->toHaveCount(1);
    expect($data[0]['survey_id'])->toBe($closedSurvey->id);
});
