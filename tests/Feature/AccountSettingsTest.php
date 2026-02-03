<?php

use App\Models\User;

it('displays account settings page for authenticated users', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('profile.settings'))
        ->assertSuccessful()
        ->assertViewIs('profile.settings')
        ->assertSee($user->Fullname)
        ->assertSee($user->username);
});

it('requires authentication to access account settings', function () {
    $this->get(route('profile.settings'))
        ->assertRedirect(route('login'));
});

it('updates password successfully with valid data', function () {
    $user = User::factory()->create([
        'password' => sha1('old-password'),
    ]);

    $this->actingAs($user)
        ->put(route('profile.password.update'), [
            'current_password' => 'old-password',
            'password' => 'new-password123',
            'password_confirmation' => 'new-password123',
        ])
        ->assertRedirect()
        ->assertSessionHas('success', 'Password berhasil diubah.');

    expect($user->fresh()->password)->toBe(sha1('new-password123'));
});

it('fails to update password with incorrect current password', function () {
    $user = User::factory()->create([
        'password' => sha1('old-password'),
    ]);

    $this->actingAs($user)
        ->put(route('profile.password.update'), [
            'current_password' => 'wrong-password',
            'password' => 'new-password123',
            'password_confirmation' => 'new-password123',
        ])
        ->assertSessionHasErrors('current_password');

    expect($user->fresh()->password)->toBe(sha1('old-password'));
});

it('fails to update password when confirmation does not match', function () {
    $user = User::factory()->create([
        'password' => sha1('old-password'),
    ]);

    $this->actingAs($user)
        ->put(route('profile.password.update'), [
            'current_password' => 'old-password',
            'password' => 'new-password123',
            'password_confirmation' => 'different-password',
        ])
        ->assertSessionHasErrors('password');

    expect($user->fresh()->password)->toBe(sha1('old-password'));
});

it('requires all password fields', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('profile.password.update'), [])
        ->assertSessionHasErrors(['current_password', 'password']);
});

it('requires minimum password length', function () {
    $user = User::factory()->create([
        'password' => sha1('old-password'),
    ]);

    $this->actingAs($user)
        ->put(route('profile.password.update'), [
            'current_password' => 'old-password',
            'password' => 'short',
            'password_confirmation' => 'short',
        ])
        ->assertSessionHasErrors('password');
});
