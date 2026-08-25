<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Group; // <--- CRITICAL IMPORT
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Str;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        // 1. Fetch Groups for the Dropdown
        $groups = Group::all();

        // 2. Pass them to the view
        return view('auth.register', compact('groups'));
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validate Input
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'service_number' => ['required', 'string', 'max:255', 'unique:'.User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['required', 'string', 'max:20'],
            'group_id' => ['required', 'exists:groups,id'], // Ensure valid group selected
        ]);

        // 2. Auto-Generate Secure Passcode
        $passcode = Str::random(8) . rand(0,9) . '@' . strtoupper(Str::random(1));
        $passcode = str_shuffle($passcode);

        // 3. Create User
        $user = User::create([
            'name' => $request->name,
            'service_number' => $request->service_number,
            'email' => $request->email,
            'phone' => $request->phone,
            'group_id' => $request->group_id,
            'role' => 'member',
            'password' => Hash::make($passcode),
        ]);

        event(new Registered($user));

        // 4. Redirect to Login with the Passcode
        return redirect()->route('login')->with('registration_success', [
            'service_number' => $user->service_number,
            'passcode' => $passcode
        ]);
    }
}
