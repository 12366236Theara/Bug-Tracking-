<?php

namespace App\Http\Controllers\Autho;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        // Validate
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Attempt login
        if (Auth::attempt($credentials)) {

            // Prevent session fixation attack
            $request->session()->regenerate();

            $user = Auth::user()->load('role');
            $request->session()->put('user', $user);

            return redirect()->route('dashboard')
                ->with('success', 'Login successful');
        }

        return back()
            ->withInput()
            ->with('error', 'Invalid email or password');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->forget('user');

        $request->session()->regenerateToken();

        return redirect('/login')
            ->with('success', 'Logout successful');
    }
}