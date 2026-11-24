<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    // Ensure we have location_library record for admin check
    DB::table('location_library')->insertOrIgnore([
        'ID' => 3,
        'Code' => 'ADMIN',
        'Name' => 'Admin Location',
        'Address' => 'Admin Address',
    ]);

    DB::table('auth_groups')->insertOrIgnore([
        'id' => 1,
        'name' => 'admin',
        'description' => 'Admin Pusat',
    ]);
});

it('redirects non-authenticated users to login', function () {
    $this->get(route('dashboard.catalogs-acquisition'))
        ->assertRedirect(route('login'));
});

it('denies access to non-admin users', function () {
    // Create a non-admin user (tidak masuk group admin)
    DB::table('location_library')->insertOrIgnore([
        'ID' => 1,
        'Code' => 'LIB001',
        'Name' => 'Regular Library',
        'Address' => 'Address 1',
    ]);

    $user = User::factory()->create();
    $user->update(['location_ids' => '1']);

    $this->actingAs($user)
        ->get(route('dashboard.catalogs-acquisition'))
        ->assertForbidden();
});

it('allows access to admin users', function () {
    $user = User::factory()->create();
    $user->update(['location_ids' => '3']);

    DB::table('auth_groups_users')->insert([
        'group_id' => 1,
        'user_id' => $user->id,
    ]);

    $this->actingAs($user)
        ->get(route('dashboard.catalogs-acquisition'))
        ->assertSuccessful();
});

it('blocks access to all dashboard routes for non-admin', function () {
    $user = User::factory()->create();

    // Non-admin user
    DB::table('location_library')->insertOrIgnore([
        'ID' => 2,
        'Code' => 'LIB002',
        'Name' => 'Regular Library 2',
        'Address' => 'Address 2',
    ]);

    $user->update(['location_ids' => '2']);

    $this->actingAs($user)
        ->get(route('dashboard.index'))
        ->assertForbidden();

    $this->actingAs($user)
        ->get(route('dashboard.catalogs-sirculation'))
        ->assertForbidden();

    $this->actingAs($user)
        ->get(route('dashboard.guest-book'))
        ->assertForbidden();
});

it('allows admin to access all dashboard routes', function () {
    $user = User::factory()->create();

    $user->update(['location_ids' => '3']);

    DB::table('auth_groups_users')->insert([
        'group_id' => 1,
        'user_id' => $user->id,
    ]);

    $this->actingAs($user)
        ->get(route('dashboard.index'))
        ->assertRedirect(route('dashboard.catalogs-acquisition'));

    $this->actingAs($user)
        ->get(route('dashboard.catalogs-acquisition'))
        ->assertSuccessful();

    $this->actingAs($user)
        ->get(route('dashboard.catalogs-sirculation'))
        ->assertSuccessful();

    $this->actingAs($user)
        ->get(route('dashboard.guest-book'))
        ->assertSuccessful();
});
