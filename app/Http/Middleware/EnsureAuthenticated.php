<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Http\Request;

class EnsureAuthenticated extends Authenticate
{
    public function handle($request, Closure $next, ...$guards)
    {
        if ($request instanceof Request) {
            RestoreEphemeralUser::restoreIfPresent($request);
        }

        return parent::handle($request, $next, ...$guards);
    }

    protected function redirectTo(Request $request): ?string
    {
        return $request->expectsJson() ? null : '/masuk';
    }
}
