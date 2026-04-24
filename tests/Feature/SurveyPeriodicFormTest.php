<?php

use App\Models\Form;
use App\Models\Survey;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

beforeEach(function () {
    if (! Schema::hasTable('users')) {
        Schema::create('users', function (Blueprint $table) {
            $table->string('ID')->primary();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->integer('Role_id')->nullable();
            $table->timestamps();
        });
    }

    if (! Schema::hasTable('refferenceitems')) {
        Schema::create('refferenceitems', function (Blueprint $table) {
            $table->id();
            $table->string('Code')->nullable();
            $table->string('Name')->nullable();
            $table->unsignedBigInteger('Refference_id')->nullable();
            $table->timestamps();
        });
    }

    if (! Schema::hasTable('userloclibforcol')) {
        Schema::create('userloclibforcol', function (Blueprint $table) {
            $table->id();
            $table->string('User_id');
            $table->unsignedBigInteger('LocLib_id');
            $table->timestamps();
        });
    }

    DB::table('refferenceitems')->updateOrInsert(
        ['Code' => 'MONTHLY', 'Refference_id' => 151],
        ['Name' => 'Bulanan']
    );
});

function makeAuthenticatedUser(): User
{
    $user = new User;
    $user->forceFill([
        'ID' => 'test-user-1',
        'Fullname' => 'Test User',
        'name' => 'Test User',
        'location_library_id' => 1,
    ]);
    $user->setRelation('role', (object) ['Name' => 'Petugas']);

    return $user;
}

function makeSurvey(): Survey
{
    $form = Form::create([
        'name' => 'Periodic Form',
        'path' => 'periodic',
        'description' => 'Periodic form',
        'is_active' => true,
        'created_by' => null,
        'updated_by' => null,
    ]);

    return Survey::create([
        'name' => 'Periodic Survey',
        'description' => 'Periodic survey',
        'form_id' => $form->id,
        'frequency_code' => 'MONTHLY',
        'periode' => '2026-04',
        'open_date' => now()->subDay(),
        'close_date' => now()->addDay(),
        'is_active' => true,
        'created_by' => null,
        'updated_by' => null,
    ]);
}

it('renders the survey periodic form without an existing response', function () {
    $user = makeAuthenticatedUser();
    $survey = makeSurvey();

    $this->actingAs($user)
        ->get(route('survey.show', $survey->id))
        ->assertSuccessful()
        ->assertSee($survey->name);
});

it('renders the survey response form without an existing response', function () {
    $user = makeAuthenticatedUser();
    $survey = makeSurvey();

    $this->actingAs($user)
        ->get(route('survey.responses.create', ['survey_id' => $survey->id]))
        ->assertSuccessful()
        ->assertSee($survey->name);
});
