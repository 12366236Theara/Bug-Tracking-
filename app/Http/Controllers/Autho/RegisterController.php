<?php

namespace App\Http\Controllers\Autho;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // ✅ was missing
use App\Models\User;

class RegisterController extends Controller
{
    public function index()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'username'  => 'required|string|max:100|unique:users,username',
            'email'     => 'required|email|unique:users,email',
            'phone'     => 'nullable|string|max:20',
            'gender'    => 'required|in:male,female,other',
            'password'  => 'required|string|min:8|confirmed',
        ]);

        $validated['role_id'] = 2;
                $validated['status']  = 'active';
                $validated['password'] = Hash::make($validated['password']);

                User::create($validated);

                return redirect()->route('login')
                    ->with('success', 'Account created! Please sign in.');
    }
}