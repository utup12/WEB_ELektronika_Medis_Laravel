<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restores a newly registered/logged-in user on ephemeral SQLite deployments
 * (such as multi-instance Vercel containers without an external database) using
 * the encrypted, HMAC-signed session cookie.
 */
class RestoreEphemeralUser
{
    public function handle(Request $request, Closure $next): Response
    {
        self::restoreIfPresent($request);

        return $next($request);
    }

    public static function restoreIfPresent(Request $request): void
    {
        if (config('database.default') !== 'sqlite' || ! $request->hasSession()) {
            return;
        }

        /** @var mixed $ephemeral */
        $ephemeral = $request->session()->get('ephemeral_user');

        if (! is_array($ephemeral) || empty($ephemeral['email']) || empty($ephemeral['name']) || empty($ephemeral['password'])) {
            return;
        }

        $currentUser = Auth::user();

        if ($currentUser === null || $currentUser->email !== $ephemeral['email']) {
            $role = ($ephemeral['role'] ?? 'student') === 'lecturer' ? 'lecturer' : 'student';

            $user = User::query()->firstOrCreate(
                ['email' => (string) $ephemeral['email']],
                [
                    'name' => (string) $ephemeral['name'],
                    'password' => (string) $ephemeral['password'],
                    'role' => $role,
                ],
            );

            Auth::login($user);
        }
    }
}
