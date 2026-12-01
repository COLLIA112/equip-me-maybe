<?php

namespace App\Http\Controllers\Api;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use JsonException;

class AuthTokenController extends Controller
{
    /** POST /api/login : only security auditors may obtain a checkpoint token. */
    public function store(Request $request): JsonResponse
    {
        if ($request->isJson()) {
            try {
                json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);
            } catch (JsonException) {
                return response()->json(['message' => 'Malformed JSON body.'], 400);
            }
        }

        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $token = DB::transaction(function () use ($data) {
            $matches = User::whereRaw('LOWER(email) = ?', [Str::lower($data['email'])])
                ->limit(2)->lockForUpdate()->get();
            $user = $matches->count() === 1 ? $matches->first() : null;

            if (! $user || ! Hash::check($data['password'], $user->password) || ! $user->hasRole(Role::SecurityAuditor)) {
                throw ValidationException::withMessages(['email' => 'These credentials do not match an auditor account.']);
            }

            return $user->createToken($data['device_name'] ?? 'checkpoint-device', ['checkpoint:verify']);
        });

        // Sanctum enforces the configured lifetime from the persisted creation time.
        $minutes = (int) config('sanctum.expiration');
        $expiresAt = $minutes ? $token->accessToken->created_at->copy()->addMinutes($minutes) : null;

        return response()->json([
            'token' => $token->plainTextToken,
            'abilities' => ['checkpoint:verify'],
            'expires_at' => $expiresAt?->toIso8601String(),
        ]);
    }

    /** DELETE /api/logout : revoke the current token. */
    public function destroy(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Token revoked.']);
    }
}
