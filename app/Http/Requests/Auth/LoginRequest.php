<?php

namespace App\Http\Requests\Auth;

use App\Models\Dosen;
use App\Models\Mahasiswa;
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

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim((string) $this->input('email'))),
        ]);
    }

    /**
     * Mendukung masuk menggunakan Email Kampus, NIM Mahasiswa, maupun NIDN Dosen.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required' => 'Email kampus, NIM, atau NIDN wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ];
    }

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $identifier = (string) $this->input('email');
        $resolvedEmail = $this->resolveEmailFromIdentifier($identifier);

        if (! $resolvedEmail || ! Auth::attempt([
            'email' => $resolvedEmail,
            'password' => (string) $this->input('password'),
        ], $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey(), 60);

            throw ValidationException::withMessages([
                'email' => 'Email / NIM / NIDN atau kata sandi tidak sesuai dengan data civitas Institut Teknologi Bangkalan.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    private function resolveEmailFromIdentifier(string $identifier): ?string
    {
        if (str_contains($identifier, '@')) {
            return $identifier;
        }

        $cleanCode = preg_replace('/\s+/', '', $identifier) ?? '';
        if ($cleanCode === '') {
            return null;
        }

        $mhsEmail = Mahasiswa::query()
            ->where('nim', $cleanCode)
            ->with('user:id,email')
            ->first()
            ?->user
            ?->email;

        if ($mhsEmail) {
            return $mhsEmail;
        }

        return Dosen::query()
            ->where('nidn', $cleanCode)
            ->with('user:id,email')
            ->first()
            ?->user
            ?->email;
    }

    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => "Terlalu banyak percobaan masuk. Coba kembali dalam {$seconds} detik.",
        ]);
    }

    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower((string) $this->input('email')).'|'.$this->ip());
    }
}
