<?php

namespace App\Auth;

use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;

class YiiUserProvider implements UserProvider
{
    public function retrieveById($identifier)
    {
        return User::find($identifier);
    }

    public function retrieveByToken($identifier, $token)
    {
        return User::where('id', $identifier)
            ->where('remember_token', $token)
            ->first();
    }

    public function updateRememberToken(Authenticatable $user, $token)
    {
        $user->setRememberToken($token);
        $user->save();
    }

    public function retrieveByCredentials(array $credentials)
    {
        if (! isset($credentials['username'])) {
            return null;
        }

        return User::where('username', $credentials['username'])->first();
    }

    public function validateCredentials(Authenticatable $user, array $credentials)
    {
        // password_hash di tabel users berupa bcrypt CI4 ($2y$10$...)
        return password_verify(
            (string) ($credentials['password'] ?? ''),
            (string) $user->password_hash
        );
    }

    public function rehashPasswordIfRequired(Authenticatable $user, array $credentials, bool $force = false)
    {
        if (! isset($credentials['password'])) {
            return;
        }

        $rounds = (int) config('hashing.bcrypt.rounds', 12);

        if ($force || password_needs_rehash($user->password_hash, PASSWORD_BCRYPT, ['cost' => $rounds])) {
            $user->password_hash = bcrypt($credentials['password']);
            $user->save();
        }
    }
}
