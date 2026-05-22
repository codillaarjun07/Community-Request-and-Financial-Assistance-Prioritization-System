<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');
        $field = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (! Auth::attempt([$field => $credentials['login'], 'password' => $credentials['password']], $remember)) {
            throw ValidationException::withMessages([
                'login' => 'The provided credentials do not match our records.',
            ]);
        }

        $user = Auth::user()->load('role', 'beneficiaryApplication');

        if ($user->status !== 'Active') {
            Auth::logout();

            throw ValidationException::withMessages([
                'login' => 'This account is inactive.',
            ]);
        }

        if ($user->role?->name === 'Beneficiary' && $user->beneficiaryApplication?->status !== 'Approved') {
            Auth::logout();

            throw ValidationException::withMessages([
                'login' => 'Beneficiary access is available only after application approval.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->route($user->role?->name === 'Beneficiary' ? 'beneficiary.dashboard' : 'dashboard');
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
