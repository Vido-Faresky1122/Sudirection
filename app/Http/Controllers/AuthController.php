<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function loginView()
    {
        $title = 'Login - Sudirection';

        return view('auth.login', [
            'title' => $title
        ]);
    }

    public function registerView()
    {
        $title = 'Register - Sudirection';

        return view('auth.register', [
            'title' => $title
        ]);
    }

    public function registerPost(RegisterRequest $request)
    {
        $validatedCredentials = $request->validated();

        User::create($validatedCredentials);

        return redirect()->route('landing');
    }

    public function loginPost(LoginRequest $request)
    {
        $validatedCredentials = $request->validated();

        if (Auth::attempt($validatedCredentials)) {
            $request->session()->regenerate();

            return redirect()->route('landing');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.view');
    }

    public function edit()
    {
        $title = 'Edit Profile - Sudirection';

        return view('profile.edit', [
            'title' => $title,
        ]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validatedCredentials = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if (!empty($validatedCredentials['password'])) {
            $validatedCredentials['password'] = Hash::make($validatedCredentials['password']);
        } else {
            unset($validatedCredentials['password']);
        }

        $user->update($validatedCredentials);

        $redirectRoute = $user->role === 'admin' ? 'profile.admin' : 'profile.users.index';

        return redirect()->route($redirectRoute, ['id' => $user->id])
            ->with('success', 'Profile updated successfully.');
    }
}
