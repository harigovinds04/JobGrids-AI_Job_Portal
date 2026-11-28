<?php

namespace App\Http\Controllers;

use App\Models\Login;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request) 
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'nullable|string',
            'login_password' => 'nullable|string',
        ]);

        $password = $request->input('password') ?? $request->input('login_password');

        if (empty($password)) {
            return back()->withErrors([
                'password' => 'The password field is required.',
            ])->withInput($request->only('email'));
        }

        $login = Login::where('email', $request->email)->first();

        if (!$login || !Hash::check($password, $login->password)) {
            return back()->withErrors([
                'email' => 'Invalid email or password.',
            ])->withInput($request->only('email'));
        }

        $user = $login;

        // 1. Status checks
        if ($user->isEmployee() && $user->status === 'inactive') {
            return redirect()->route('verify.page')
                ->with('email', $user->email)
                ->with('error', 'Please verify your email with the OTP sent to you.');
        }

        if ($user->isEmployer() && $user->status === 'pending') {
            return back()->withErrors([
                'email' => 'Your account is awaiting admin approval.',
            ])->withInput($request->only('email'));
        }

        if ($user->isEmployer() && $user->status === 'rejected') {
            return back()->withErrors([
                'email' => 'Your registration was rejected. Please contact admin.',
            ])->withInput($request->only('email'));
        }

        if (!$user->isActive()) {
            return back()->withErrors([
                'email' => 'Your account is currently inactive. Please contact administrator.',
            ])->withInput($request->only('email'));
        }

        // 2. Log into role-specific guard AND web guard
        $roleGuard = match ($user->role) {
            'admin' => 'admin',
            'employee' => 'employee',
            'employer' => 'employer',
            default => 'web',
        };

        Auth::guard($roleGuard)->login($user, $request->boolean('remember'));
        Auth::guard('web')->login($user, $request->boolean('remember'));
        Auth::shouldUse($roleGuard);

        // 3. Regenerate session ID (preserves session data for other active guards)
        $request->session()->regenerate();

        // 4. Role-based redirect
        if ($user->isAdmin()) {
            return redirect()->route('adminHome')->with('success', 'Admin login successful!');
        }

        if ($user->isEmployee()) {
            session()->flash('just_logged_in', true);
            return redirect()->route('employee.profile')->with('success', 'Employee login successful!');
        }

        if ($user->isEmployer()) {
            return redirect()->route('employer.profile')->with('success', 'Employer login successful!');
        }

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        $role = $user?->role;

        if ($role && in_array($role, ['admin', 'employee', 'employer'])) {
            Auth::guard($role)->logout();
            if (Auth::guard('web')->check() && Auth::guard('web')->user()?->role === $role) {
                Auth::guard('web')->logout();
            }
        } else {
            Auth::guard('web')->logout();
            Auth::guard('admin')->logout();
            Auth::guard('employee')->logout();
            Auth::guard('employer')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('home')->with('success', 'You have been logged out.');
    }
}