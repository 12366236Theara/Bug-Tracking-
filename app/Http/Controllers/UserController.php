<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * List all users.
     */
    public function index()
    {
        $users = User::with('role')->get();

        return view('users.index', compact('users'));
    }

    /**
     * Show the form to create a new user.
     */
    public function create()
    {
        $roles = Role::all();

        return view('users.create', compact('roles'));
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $request->validate([
            'role_id'   => 'required|exists:roles,role_id',
            'full_name' => 'required|string|max:100',
            'gender'    => 'nullable|in:Male,Female,Other',
            'phone'     => 'nullable|string|max:20',
            'email'     => 'required|email|unique:users,email',
            'username'  => 'required|string|max:50|unique:users,username',
            'password'  => 'required|string|min:6|confirmed',
            'status'    => 'required|in:Active,Inactive',
        ]);

        User::create([
            'role_id'    => $request->role_id,
            'full_name'  => $request->full_name,
            'gender'     => $request->gender,
            'phone'      => $request->phone,
            'email'      => $request->email,
            'username'   => $request->username,
            'password'   => Hash::make($request->password),
            'status'     => $request->status,
            'created_at' => now(),
        ]);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    /**
     * Show a single user's profile.
     */
    public function show($id)
    {
        $user = User::with('role')->findOrFail($id);

        return view('users.show', compact('user'));
    }

    /**
     * Show the edit form for a user.
     */
    public function edit($id)
    {
        $user  = User::findOrFail($id);
        $roles = Role::all();

        return view('users.edit', compact('user', 'roles'));
    }

    /**
     * Update an existing user.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'role_id'   => 'required|exists:roles,role_id',
            'full_name' => 'required|string|max:100',
            'gender'    => 'nullable|in:Male,Female,Other',
            'phone'     => 'nullable|string|max:20',
            'email'     => 'required|email|unique:users,email,' . $id . ',user_id',
            'username'  => 'required|string|max:50|unique:users,username,' . $id . ',user_id',
            'status'    => 'required|in:Active,Inactive',
        ]);

        $data = $request->only(['role_id', 'full_name', 'gender', 'phone', 'email', 'username', 'status']);

        // Only update password if provided
        if ($request->filled('password')) {
            $request->validate(['password' => 'min:6|confirmed']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    /**
     * Delete a user.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
