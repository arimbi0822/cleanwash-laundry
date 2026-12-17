<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required',
        ]);

        $loginInput = trim($request->input('email'));
        $user = User::where('email', $loginInput)
            ->orWhere('name', $loginInput)
            ->orWhere('role', strtolower($loginInput))
            ->first();

        if ($user && Auth::attempt(['email' => $user->email, 'password' => $request->input('password')], $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Kombinasi username dan password tidak cocok.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Fitur Switch Peran Cepat (Sangat memudahkan pengujian use case bagi dosen/evaluator)
     */
    public function switchRole(Request $request)
    {
        $role = $request->input('role');
        $user = User::where('role', $role)->first();

        if ($user) {
            Auth::login($user);
            $request->session()->regenerate();

            if ($user->role === 'kurir') {
                return redirect()->route('pengantaran.kurir');
            }
            if ($user->role === 'produksi') {
                return redirect()->route('proses.index');
            }

            return redirect()->back();
        }

        return redirect()->back()->with('error', 'Akun dengan role tersebut tidak ditemukan.');
    }
}
