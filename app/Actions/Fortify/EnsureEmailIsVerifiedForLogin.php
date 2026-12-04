<?php

namespace App\Actions\Fortify;

use Closure;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Fortify;

class EnsureEmailIsVerifiedForLogin
{
    /**
     * Prevent unverified users from authenticating.
     */
    public function handle(Request $request, Closure $next): mixed
    {
        $user = $request->user();

        if ($user instanceof MustVerifyEmail && ! $user->hasVerifiedEmail()) {
            Auth::guard(config('fortify.guard'))->logout();

            throw ValidationException::withMessages([
                Fortify::username() => __('You must verify your email address before logging in.'),
            ]);
        }

        return $next($request);
    }
}
