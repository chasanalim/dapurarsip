<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        // // $user = \App\Models\User::where('username', $this->username)->first();

        // $this->ensureIsNotRateLimited();

        // $user = \App\Models\User::where('username', $this->username)-> first();

        // if (! $user || $user->password !== sha1($this->password)) {
        //     RateLimiter::hit($this->throttleKey());

        //     throw ValidationException::withMessages([
        //         'username' => 'Username atau password salah.',
        //     ]);
        // }

        // \Illuminate\Support\Facades\Auth::login($user);

        // RateLimiter::clear($this->throttleKey());

        $user = \App\Models\User::where('username', $this->username)->first();

        Log::info('Attempting login for user: '.$user);

        if (! $user || ! Hash::check($this->password, $user->password_hash)) {
            Log::warning('Failed login attempt for username: '.$this->username);
            throw ValidationException::withMessages([
                'username' => 'Username atau password salah.',
            ]);
        }

        Auth::login($user);
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'username' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return strtolower($this->username).'|'.$this->ip();
    }
}
