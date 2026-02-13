<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    // Setup test data
    DB::table('location_library')->insertOrIgnore([
        ['ID' => 1, 'Code' => 'LIB001', 'Name' => 'Perpustakaan Utama', 'Address' => 'Jl. Utama No. 1'],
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
    ]);

    DB::table('jenis_kelamin')->insertOrIgnore([
        ['ID' => 1, 'Name' => 'Laki-laki'],
        ['ID' => 2, 'Name' => 'Perempuan'],
    ]);

    DB::table('master_pekerjaan')->insertOrIgnore([
        ['id' => 1, 'nama' => 'Mahasiswa'],
    ]);

    DB::table('master_pendidikan')->insertOrIgnore([
        ['id' => 1, 'nama' => 'SMA'],
    ]);
});

it('generates valid token for location', function () {
    $user = User::factory()->create();

    // Associate user with library
    DB::table('userloclibforcol')->insert([
        ['User_id' => $user->ID, 'LocLib_id' => 1],
    ]);

    $response = $this->actingAs($user)
        ->get('/library/location/1/guestbook/generate-token');

    $response->assertSuccessful()
        ->assertJsonStructure(['success', 'token', 'url']);
});

it('displays guest book form with valid token', function () {
    $locationId = 1;
    $token = md5($locationId.'_guestbook_'.config('app.key'));

    $response = $this->get(route('guestbook.show', [$locationId, $token]));

    $response->assertSuccessful()
        ->assertViewIs('pages.guestbook.form')
        ->assertViewHas('location')
        ->assertSee('Buku Tamu Pengunjung');
});

it('rejects invalid token', function () {
    $this->get(route('guestbook.show', [1, 'invalid-token']))
        ->assertForbidden();
});

it('stores guest book entry with valid data', function () {
    $locationId = 1;
    $token = md5($locationId.'_guestbook_'.config('app.key'));

    $data = [
        'nama' => 'John Doe',
        'no_anggota' => '12345',
        'jenis_kelamin_id' => 1,
        'profesi_id' => 1,
        'pendidikan_id' => 1,
        'alamat' => 'Jl. Test No. 123',
    ];

    $response = $this->post(route('guestbook.store', [$locationId, $token]), $data);

    $response->assertRedirect()
        ->assertSessionHas('success');

    $this->assertDatabaseHas('memberguesses', [
        'Nama' => 'John Doe',
        'NoAnggota' => '12345',
        'Location_Id' => $locationId,
        'Alamat' => 'Jl. Test No. 123',
    ]);
});

it('validates required fields', function () {
    $locationId = 1;
    $token = md5($locationId.'_guestbook_'.config('app.key'));

    $response = $this->post(route('guestbook.store', [$locationId, $token]), []);

    $response->assertSessionHasErrors(['nama', 'jenis_kelamin_id', 'profesi_id', 'pendidikan_id']);
});

it('generates NoPengunjung for non-member visitors', function () {
    $locationId = 1;
    $token = md5($locationId.'_guestbook_'.config('app.key'));

    $data = [
        'nama' => 'Jane Doe',
        'jenis_kelamin_id' => 2,
        'profesi_id' => 1,
        'pendidikan_id' => 1,
        'alamat' => 'Jl. Non-Member No. 456',
    ];

    $response = $this->post(route('guestbook.store', [$locationId, $token]), $data);

    $response->assertRedirect();

    // Verify NoPengunjung was generated
    $yearMonth = now()->format('Ym');
    $expectedPrefix = "GST{$yearMonth}NW{$locationId}";

    $this->assertDatabaseHas('memberguesses', [
        'Nama' => 'Jane Doe',
        'NoAnggota' => null,
        'Location_Id' => $locationId,
        'Alamat' => 'Jl. Non-Member No. 456',
        'NoPengunjung' => $expectedPrefix,
    ]);
});

it('prevents unauthorized users from generating token', function () {
    $user = User::factory()->create();

    // User not associated with library
    $response = $this->actingAs($user)
        ->get('/library/location/1/guestbook/generate-token');

    $response->assertForbidden();
});

it('requires authentication to generate token', function () {
    $this->get('/library/location/1/guestbook/generate-token')
        ->assertRedirect(route('login'));
});
