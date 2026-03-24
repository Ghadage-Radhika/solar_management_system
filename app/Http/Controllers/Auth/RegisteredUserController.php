<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validate the form input
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:admin,accountant,user'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Create the user with hashed password
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        // Fire registered event (optional, for email verification)
        event(new Registered($user));

        // Log in the new user
        Auth::login($user);

        // Redirect based on role with success flash message
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard')
                             ->with('success', 'Registered successfully! Welcome Admin.');
        }

        if ($user->role === 'accountant') {
            return redirect()->route('accountant.dashboard')
                             ->with('success', 'Registered successfully! Welcome Accountant.');
        }

        // Default: regular user
        return redirect()->route('user.dashboard')
                         ->with('success', 'Registered successfully! Welcome User.');
    }
}
