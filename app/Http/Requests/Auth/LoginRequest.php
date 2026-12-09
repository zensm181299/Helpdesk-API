<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Memastikan request tidak melebihi batas percobaan (Rate Limiting).
     * Maksimal 5x percobaan gagal per IP dan Email.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void 
    {
        if(! RateLimiter::tooManyAttemps($this->throttlekey(),5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttlekey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds/60),
            ]),
        ]);
    }

    /**
     * Mendapatkan key unik untuk rate limiter.
     */
    public function throttleKey(): string 
    {
        return Str::transliterate(Str::lower($this->input('email')). '|' . $this->ip());
    }
}
