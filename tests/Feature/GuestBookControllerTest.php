<?php

use App\Models\Location;
use App\Models\MemberGuesses;

test('member can register visit successfully', function () {
    $location = Location::first() ?? Location::factory()->create();
    $token = md5($location->ID.'_guestbook_'.config('app.key'));

    $response = $this->postJson(
        route('guestbook.store.member', [$location->ID, $token]),
        [
            'no_anggota' => '123456',
            'nama' => 'John Doe',
            'jenis_kelamin_id' => 1,
        ]
    );

    $response->assertSuccessful()
        ->assertJson([
            'success' => true,
            'message' => 'Data kunjungan berhasil disimpan',
        ]);

    $this->assertDatabaseHas('memberguesses', [
        'NoAnggota' => '123456',
        'Nama' => 'John Doe',
        'Location_Id' => $location->ID,
    ]);
});

test('member cannot register visit twice on the same day', function () {
    $location = Location::first() ?? Location::factory()->create();
    $token = md5($location->ID.'_guestbook_'.config('app.key'));

    // First visit
    MemberGuesses::create([
        'NoAnggota' => '123456',
        'Nama' => 'John Doe',
        'JenisKelamin_id' => 1,
        'Location_Id' => $location->ID,
        'LOCATIONLOANS_ID' => $location->LocationLibrary_id,
        'CreateDate' => now(),
        'CreateTerminal' => '127.0.0.1',
    ]);

    // Try to visit again
    $response = $this->postJson(
        route('guestbook.store.member', [$location->ID, $token]),
        [
            'no_anggota' => '123456',
            'nama' => 'John Doe',
            'jenis_kelamin_id' => 1,
        ]
    );

    $response->assertStatus(200)
        ->assertJson([
            'success' => false,
            'already_visited' => true,
            'message' => 'Anda sudah pernah berkunjung hari ini',
        ])
        ->assertJsonStructure([
            'success',
            'already_visited',
            'message',
            'visit_time',
        ]);
});

test('member can register visit on different days', function () {
    $location = Location::first() ?? Location::factory()->create();
    $token = md5($location->ID.'_guestbook_'.config('app.key'));

    // Visit from yesterday
    MemberGuesses::create([
        'NoAnggota' => '123456',
        'Nama' => 'John Doe',
        'JenisKelamin_id' => 1,
        'Location_Id' => $location->ID,
        'LOCATIONLOANS_ID' => $location->LocationLibrary_id,
        'CreateDate' => now()->subDay(),
        'CreateTerminal' => '127.0.0.1',
    ]);

    // Visit today should succeed
    $response = $this->postJson(
        route('guestbook.store.member', [$location->ID, $token]),
        [
            'no_anggota' => '123456',
            'nama' => 'John Doe',
            'jenis_kelamin_id' => 1,
        ]
    );

    $response->assertSuccessful()
        ->assertJson([
            'success' => true,
        ]);
});

test('different members can register visit on the same day', function () {
    $location = Location::first() ?? Location::factory()->create();
    $token = md5($location->ID.'_guestbook_'.config('app.key'));

    // First member
    $this->postJson(
        route('guestbook.store.member', [$location->ID, $token]),
        [
            'no_anggota' => '123456',
            'nama' => 'John Doe',
            'jenis_kelamin_id' => 1,
        ]
    )->assertSuccessful();

    // Second member should succeed
    $response = $this->postJson(
        route('guestbook.store.member', [$location->ID, $token]),
        [
            'no_anggota' => '789012',
            'nama' => 'Jane Doe',
            'jenis_kelamin_id' => 2,
        ]
    );

    $response->assertSuccessful()
        ->assertJson([
            'success' => true,
        ]);
});

test('invalid token is rejected', function () {
    $location = Location::first() ?? Location::factory()->create();
    $invalidToken = 'invalid-token';

    $response = $this->postJson(
        route('guestbook.store.member', [$location->ID, $invalidToken]),
        [
            'no_anggota' => '123456',
            'nama' => 'John Doe',
            'jenis_kelamin_id' => 1,
        ]
    );

    $response->assertForbidden()
        ->assertJson([
            'success' => false,
            'message' => 'Invalid access token',
        ]);
});
