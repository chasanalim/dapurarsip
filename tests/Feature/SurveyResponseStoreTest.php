<?php

use App\Models\Survey;
use App\Models\SurveyResponse;
use App\Models\User;
use Illuminate\Support\Facades\DB;

it('stores survey response with all related data successfully via ajax', function () {
    // Create a user with location_library_id
    // First, ensure we have a location_library record
    DB::table('location_library')->insertOrIgnore([
        'ID' => 1,
        'Code' => 'TEST001',
        'Name' => 'Test Library',
        'Address' => 'Test Address',
    ]);

    $user = User::factory()->create([
        'location_library_id' => 1,
    ]);

    // Create a survey
    $survey = Survey::factory()->create([
        'is_active' => 1,
    ]);

    // Login as user
    $this->actingAs($user);

    // Prepare survey data
    $data = [
        'survey_id' => $survey->id,
        'location_library_id' => 1,
        'is_submitted' => 1,
        // Activity data
        'jumlah_peserta_kegiatan' => 100,
        'jumlah_pemustaka_luring_daring' => 200,
        'jumlah_pemustaka_fasilitas_tik' => 50,
        // Increment data
        'penambahan_judul_tercetak' => 10,
        'penambahan_eksemplar_tercetak' => 20,
        'penambahan_judul_digital' => 5,
        'penambahan_eksemplar_digital' => 15,
        // Usage data
        'judul_tercetak_dimanfaatkan' => 8,
        'eksemplar_tercetak_dimanfaatkan' => 18,
        'judul_digital_dimanfaatkan' => 4,
        'eksemplar_digital_dimanfaatkan' => 12,
    ];

    // Send AJAX request
    $response = $this->postJson(route('survey.responses.store'), $data);

    // Assert response is successful
    $response->assertSuccessful()
        ->assertJson([
            'success' => true,
            'message' => 'Survei berhasil dikirim!',
        ]);

    // Assert survey_responses record is created
    $this->assertDatabaseHas('survey_responses', [
        'survey_id' => $survey->id,
        'location_library_id' => 1,
        'is_submitted' => 1,
        'created_by' => $user->ID,
    ]);

    $surveyResponse = SurveyResponse::where('survey_id', $survey->id)->first();

    // Assert survey_activities record is created
    $this->assertDatabaseHas('survey_activities', [
        'response_id' => $surveyResponse->id,
        'jumlah_peserta_kegiatan' => 100,
        'jumlah_pemustaka_luring_daring' => 200,
        'jumlah_pemustaka_fasilitas_tik' => 50,
        'created_by' => $user->ID,
    ]);

    // Assert survey_increments record is created
    $this->assertDatabaseHas('survey_increments', [
        'response_id' => $surveyResponse->id,
        'penambahan_judul_tercetak' => 10,
        'penambahan_eksemplar_tercetak' => 20,
        'penambahan_judul_digital' => 5,
        'penambahan_eksemplar_digital' => 15,
        'created_by' => $user->ID,
    ]);

    // Assert survey_usages record is created
    $this->assertDatabaseHas('survey_usages', [
        'response_id' => $surveyResponse->id,
        'judul_tercetak_dimanfaatkan' => 8,
        'eksemplar_tercetak_dimanfaatkan' => 18,
        'judul_digital_dimanfaatkan' => 4,
        'eksemplar_digital_dimanfaatkan' => 12,
        'created_by' => $user->ID,
    ]);
});

it('returns validation error when required fields are missing', function () {
    DB::table('location_library')->insertOrIgnore([
        'ID' => 1,
        'Code' => 'TEST001',
        'Name' => 'Test Library',
        'Address' => 'Test Address',
    ]);

    $user = User::factory()->create([
        'location_library_id' => 1,
    ]);

    $this->actingAs($user);

    // Send request without required fields
    $response = $this->postJson(route('survey.responses.store'), []);

    // Assert validation failed
    $response->assertStatus(422)
        ->assertJsonValidationErrors(['survey_id', 'location_library_id']);
});

it('handles database errors gracefully via ajax', function () {
    DB::table('location_library')->insertOrIgnore([
        'ID' => 1,
        'Code' => 'TEST001',
        'Name' => 'Test Library',
        'Address' => 'Test Address',
    ]);

    $user = User::factory()->create([
        'location_library_id' => 1,
    ]);

    $this->actingAs($user);

    // Use invalid survey_id to trigger error
    $data = [
        'survey_id' => 99999,
        'location_library_id' => 1,
    ];

    $response = $this->postJson(route('survey.responses.store'), $data);

    // Assert error response
    $response->assertStatus(422);
});
