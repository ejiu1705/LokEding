<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\UserResource;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:80'],
        ]);

        $identifier = strtolower(trim((string) $credentials['email']));
        $resolvedEmail = $this->resolveEmail($identifier);

        $user = $resolvedEmail
            ? User::with(['roles', 'mahasiswa.programStudi'])->where('email', $resolvedEmail)->first()
            : null;

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Kredensial API tidak valid.'],
            ]);
        }

        $expirationMinutes = (int) config('sanctum.expiration', 10080);
        $expiresAt = $expirationMinutes > 0 ? now()->addMinutes($expirationMinutes) : null;
        $token = $user->createToken($credentials['device_name'] ?? 'lokeding-api-client', ['*'], $expiresAt)->plainTextToken;

        return response()->json([
            'message' => 'Autentikasi API berhasil.',
            'token_type' => 'Bearer',
            'token' => $token,
            'expires_at' => $expiresAt?->toIso8601String(),
            'user' => new UserResource($user),
        ], 200);
    }

    private function resolveEmail(string $identifier): ?string
    {
        if (str_contains($identifier, '@')) {
            return $identifier;
        }

        $cleanCode = preg_replace('/\s+/', '', $identifier) ?? '';
        if ($cleanCode === '') {
            return null;
        }

        $mhsEmail = Mahasiswa::where('nim', $cleanCode)->with('user:id,email')->first()?->user?->email;
        if ($mhsEmail) {
            return $mhsEmail;
        }

        return Dosen::where('nidn', $cleanCode)->with('user:id,email')->first()?->user?->email;
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load(['roles', 'mahasiswa.programStudi']);

        return response()->json([
            'data' => new UserResource($user),
        ], 200);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Token API berhasil dicabut.',
        ], 200);
    }
}
