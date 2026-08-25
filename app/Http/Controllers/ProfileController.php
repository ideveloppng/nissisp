<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Show the Change Password form.
     */
    public function edit()
    {
        return view('profile.security');
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(Request $request)
    {
        // 1. Strict Validation Rules
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required',
                'confirmed', // Checks matching password_confirmation field
                'min:8',     // At least 8 chars
                'regex:/[a-z]/', // At least one lowercase
                'regex:/[A-Z]/', // At least one uppercase
                'regex:/[0-9]/', // At least one digit
                'regex:/[@$!%*#?&]/', // At least one special char
            ],
        ], [
            'password.regex' => 'Password must contain at least one uppercase, one lowercase, one number, and one special character.',
        ]);

        // 2. Update Database
        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password updated successfully. Please use your new secure password for next login.');
    }
}
