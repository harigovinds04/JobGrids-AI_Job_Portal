<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $targetRole = $roles[0] ?? null;
        $guard = match ($targetRole) {
            'admin' => 'admin',
            'employee' => 'employee',
            'employer' => 'employer',
            default => 'web',
        };

        // 1. Resolve user: check role-specific guard first, then fallback to web guard
        $user = null;
        if (Auth::guard($guard)->check()) {
            Auth::shouldUse($guard);
            $user = Auth::guard($guard)->user();
        } elseif (Auth::guard('web')->check()) {
            $webUser = Auth::guard('web')->user();
            if (empty($roles) || in_array($webUser->role, $roles, true)) {
                Auth::shouldUse($guard);
                Auth::guard($guard)->login($webUser);
                $user = $webUser;
            }
        }

        // If not authenticated for the required role
        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            $roleLabel = match ($targetRole) {
                'admin' => 'an administrator',
                'employer' => 'an employer',
                'employee' => 'a job seeker (employee)',
                default => 'an authorized user',
            };

            return redirect()->route('home')->with('error', "Please log in as {$roleLabel} to access this page.");
        }

        // 2. Status check - only 'active' can proceed
        if (!$user->isActive()) {
            $status = strtolower($user->status ?? '');
            Auth::guard($guard)->logout();

            if ($user->isEmployee() && $status === 'inactive') {
                return redirect()->route('verify.page')
                    ->with('email', $user->email)
                    ->with('error', 'Please verify your email with the OTP sent to you before logging in.');
            }

            if ($user->isEmployer() && $status === 'pending') {
                return redirect()->route('home')
                    ->with('warning', 'Your account is awaiting admin approval.');
            }

            if ($user->isEmployer() && $status === 'rejected') {
                return redirect()->route('home')
                    ->with('error', 'Your registration was rejected. Please contact admin.');
            }

            return redirect()->route('home')
                ->with('error', 'Your account is currently inactive. Please contact administrator.');
        }

        // 3. Role check
        if (!empty($roles) && !in_array($user->role, $roles, true)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized role access.'], 403);
            }
            return redirect()->route('home')->with('error', 'Unauthorized access for your account role.');
        }

        return $next($request);
    }
}
