<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ];
    }

    /** Authentifie avec limitation des tentatives (par e-mail + IP). */
    public function authenticate(): void
    {
        $this->ensureNotRateLimited();

        $ok = Auth::attempt(
            [...$this->only('email', 'password'), 'is_active' => true],
            $this->boolean('remember')
        );

        if (! $ok) {
            RateLimiter::hit($this->throttleKey(), config('auth_limits.decay_seconds'));

            throw ValidationException::withMessages(['email' => __('Identifiants incorrects.')]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    protected function ensureNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), config('auth_limits.max_attempts'))) {
            return;
        }

        event(new Lockout($this));
        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => __('Trop de tentatives. Réessayez dans :minutes minute(s).', ['minutes' => ceil($seconds / 60)]),
        ]);
    }

    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
