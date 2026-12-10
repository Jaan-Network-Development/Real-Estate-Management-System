<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Support\Audit;
use App\Support\Totp;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    private const TOKEN_DAYS = 30;

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'code' => ['nullable', 'string', 'max:20'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $key = Str::transliterate(Str::lower($data['email']).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            event(new Lockout($request));
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'email' => trans('auth.throttle', ['seconds' => $seconds, 'minutes' => ceil($seconds / 60)]),
            ]);
        }

        $user = User::query()->where('email', $data['email'])->first();

        if (! $user || ! $user->is_active || ! Hash::check($data['password'], $user->password)) {
            RateLimiter::hit($key);
            Audit::log('auth.failed', context: ['email' => mb_substr($data['email'], 0, 255), 'client' => 'api'], actor: $user);

            throw ValidationException::withMessages(['email' => trans('auth.failed')]);
        }

        if ($user->isSuperAdmin() || $user->agency === null || $user->agency->isSuspended()) {
            return response()->json(['message' => 'This account cannot use the mobile app.'], 403);
        }

        if ($user->hasMfaEnabled()) {
            $code = Str::lower(trim((string) ($data['code'] ?? '')));

            if ($code === '') {
                return response()->json(['message' => 'Enter your authentication code.', 'mfa_required' => true], 428);
            }

            if ($this->verifyMfaCode($user, $code) === null) {
                RateLimiter::hit($key);
                Audit::log('auth.mfa_failed', context: ['client' => 'api'], actor: $user);

                throw ValidationException::withMessages(['code' => 'That code is not valid.']);
            }
        } elseif ($user->requiresMfa()) {
            return response()->json(['message' => 'Set up multi-factor authentication on the web portal before using the mobile app.'], 403);
        }

        RateLimiter::clear($key);
        Audit::log('auth.login', context: ['client' => 'api'], actor: $user);

        $token = $user->createToken($data['device_name'] ?? 'mobile', ['*'], now()->addDays(self::TOKEN_DAYS));

        return response()->json([
            'token' => $token->plainTextToken,
            'user' => new UserResource($user->load('agency')),
        ]);
    }

    public function me(Request $request): UserResource
    {
        return new UserResource($request->user()->load('agency'));
    }

    public function logout(Request $request): JsonResponse
    {
        Audit::log('auth.logout', context: ['client' => 'api']);
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Signed out.']);
    }

    /**
     * Accepts an authenticator code or a one-time recovery code, like the web challenge.
     */
    private function verifyMfaCode(User $user, string $code): ?string
    {
        return DB::transaction(function () use ($user, $code): ?string {
            $locked = User::query()->lockForUpdate()->findOrFail($user->id);

            $step = Totp::verify($locked->mfa_secret, $code, $locked->mfa_last_used_step);

            if ($step !== null) {
                $locked->forceFill(['mfa_last_used_step' => $step])->saveQuietly();

                return 'totp';
            }

            $codes = $locked->mfa_recovery_codes ?? [];

            foreach ($codes as $index => $hash) {
                if (strlen($code) === 12 && Hash::check($code, $hash)) {
                    unset($codes[$index]);
                    $locked->forceFill(['mfa_recovery_codes' => array_values($codes)])->saveQuietly();

                    return 'recovery_code';
                }
            }

            return null;
        });
    }
}
