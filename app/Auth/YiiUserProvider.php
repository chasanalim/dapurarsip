<?php

namespace App\Auth;

use App\Models\User;
use App\Support\InlislitePassword;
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
        if (isset($credentials['username'])) {
            return User::where('username', $credentials['username'])->first();
        }

        // Dipakai antara lain oleh ConfirmablePasswordController.
        if (isset($credentials['email'])) {
            return User::where('email', $credentials['email'])->first();
        }

        return null;
    }

    public function validateCredentials(Authenticatable $user, array $credentials)
    {
        // password_hash di INLISLite berupa bcrypt(base64(sha384(password))).
        return InlislitePassword::check(
            (string) ($credentials['password'] ?? ''),
            (string) $user->password_hash
        );
    }

    public function rehashPasswordIfRequired(Authenticatable $user, array $credentials, bool $force = false)
    {
        if (! isset($credentials['password'])) {
            return;
        }

        $password = (string) $credentials['password'];

        // Jangan timpa hash INLISLite yang sudah kompatibel: INLISLite juga
        // harus tetap bisa membaca password yang sama.
        if (! $force && InlislitePassword::isInlisliteHash($password, $user->password_hash)) {
            return;
        }

        $user->password_hash = InlislitePassword::make($password);
        $user->save();
    }
}
