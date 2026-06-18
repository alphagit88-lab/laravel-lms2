<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureProfileComplete
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();

            if ($user->isStudent && (empty($user->name) || empty($user->user_metas?->medium) || empty($user->user_metas?->grade) || empty($user->user_metas?->birthday))) {
                return redirect()->route('my-profile')->with('error', 'Please complete your profile before proceeding.');
            }
        }

        return $next($request);
    }
}
