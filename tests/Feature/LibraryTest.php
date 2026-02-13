<?php

use App\Models\Location;
use App\Models\LocationLibrary;
use App\Models\User;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    // Setup test data
    DB::table('location_library')->insertOrIgnore([
        ['ID' => 1, 'Code' => 'LIB001', 'Name' => 'Perpustakaan Utama', 'Address' => 'Jl. Utama No. 1'],
        ['ID' => 2, 'Code' => 'LIB002', 'Name' => 'Perpustakaan Cabang', 'Address' => 'Jl. Cabang No. 2'],
    ]);

    DB::table('locations')->insertOrIgnore([
        [
            'ID' => 1,
            'Code' => 'LOC001',
            'Name' => 'Ruang Baca Utama',
            'Description' => 'Ruang baca utama perpustakaan',
            'LocationLibrary_id' => 1,
            'ISPUSTELING' => 0,
        ],
        [
            'ID' => 2,
            'Code' => 'LOC002',
            'Name' => 'Ruang Koleksi',
            'Description' => 'Ruang koleksi khusus',
            'LocationLibrary_id' => 1,
            'ISPUSTELING' => 1,
        ],
        [
            'ID' => 3,
            'Code' => 'LOC003',
            'Name' => 'Ruang Baca Cabang',
            'Description' => 'Ruang baca cabang',
            'LocationLibrary_id' => 2,
            'ISPUSTELING' => 0,
        ],
    ]);
});

it('displays library list page for authenticated users', function () {
    $user = User::factory()->create();

    // Associate user with libraries
    DB::table('userloclibforcol')->insert([
        ['User_id' => $user->ID, 'LocLib_id' => 1],
        ['User_id' => $user->ID, 'LocLib_id' => 2],
    ]);

    $this->actingAs($user)
        ->get(route('library.index'))
        ->assertSuccessful()
        ->assertViewIs('pages.library.index')
        ->assertViewHas('libraries');
});

it('shows all libraries with location count', function () {
    $user = User::factory()->create();

    // Associate user with libraries
    DB::table('userloclibforcol')->insert([
        ['User_id' => $user->ID, 'LocLib_id' => 1],
        ['User_id' => $user->ID, 'LocLib_id' => 2],
    ]);

    $response = $this->actingAs($user)->get(route('library.index'));

    $response->assertSuccessful();
    $libraries = $response->viewData('libraries');

    expect($libraries->count())->toBeGreaterThanOrEqual(2)
        ->and($libraries->first()->locations_count)->toBeInt();
});

it('only shows libraries associated with the user', function () {
    $user = User::factory()->create();

    // Associate user with only library 1
    DB::table('userloclibforcol')->insert([
        ['User_id' => $user->ID, 'LocLib_id' => 1],
    ]);

    $response = $this->actingAs($user)->get(route('library.index'));

    $response->assertSuccessful();
    $libraries = $response->viewData('libraries');

    expect($libraries->count())->toBe(1)
        ->and($libraries->first()->ID)->toBe(1)
        ->and($libraries->first()->Name)->toBe('Perpustakaan Utama');
});

it('displays library detail page with locations', function () {
    $user = User::factory()->create();

    // Associate user with library
    DB::table('userloclibforcol')->insert([
        ['User_id' => $user->ID, 'LocLib_id' => 1],
    ]);

    $this->actingAs($user)
        ->get(route('library.show', 1))
        ->assertSuccessful()
        ->assertViewIs('pages.library.show')
        ->assertViewHas('library')
        ->assertSee('Perpustakaan Utama')
        ->assertSee('Ruang Baca Utama')
        ->assertSee('Ruang Koleksi');
});

it('returns 404 when library not found', function () {
    $user = User::factory()->create();

    // Associate user with library
    DB::table('userloclibforcol')->insert([
        ['User_id' => $user->ID, 'LocLib_id' => 1],
    ]);

    $this->actingAs($user)
        ->get(route('library.show', 99999))
        ->assertNotFound();
});

it('returns 404 when user tries to access library they are not associated with', function () {
    $user = User::factory()->create();

    // Associate user with only library 1
    DB::table('userloclibforcol')->insert([
        ['User_id' => $user->ID, 'LocLib_id' => 1],
    ]);

    // Try to access library 2
    $this->actingAs($user)
        ->get(route('library.show', 2))
        ->assertNotFound();
});

it('requires authentication to access library list', function () {
    $this->get(route('library.index'))
        ->assertRedirect(route('login'));
});

it('requires authentication to access library detail', function () {
    $this->get(route('library.show', 1))
        ->assertRedirect(route('login'));
});

it('location library model has locations relationship', function () {
    $library = LocationLibrary::with('locations')->find(1);

    expect($library)->not->toBeNull()
        ->and($library->locations)->toBeInstanceOf(\Illuminate\Database\Eloquent\Collection::class)
        ->and($library->locations->count())->toBeGreaterThan(0);
});

it('location model belongs to location library', function () {
    $location = Location::with('locationLibrary')->find(1);

    expect($location)->not->toBeNull()
        ->and($location->locationLibrary)->toBeInstanceOf(LocationLibrary::class)
        ->and($location->locationLibrary->Name)->toBe('Perpustakaan Utama');
});
