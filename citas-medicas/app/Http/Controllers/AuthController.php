<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect()->route('dashboard');
            }

            if ($user->role === 'medico') {
                return redirect()->route('medico.dashboard');
            }

            if ($user->role === 'paciente') {
                return redirect()->route('paciente.dashboard');
            }

            Auth::logout();
            return back()->withErrors(['email' => 'Rol de usuario no válido.']);
        }

        return back()->withErrors(['email' => 'Las credenciales no coinciden.'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
