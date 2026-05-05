<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function show()
    {
        return view('profile.show', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:100'],
        ]);

        $user->update($data);
        ActivityLog::record('updated_profile', $user->name);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function changePassword(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'current_password.current_password' => 'The current password you entered is incorrect.',
        ]);

        $user->update(['password' => Hash::make($request->password)]);
        Auth::logoutOtherDevices($request->password);

        ActivityLog::record('changed_password');

        return back()->with('password_success', 'Password changed successfully. Other sessions have been signed out.');
    }
}
