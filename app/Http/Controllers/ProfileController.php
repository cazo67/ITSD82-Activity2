<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // View profile page
    public function show()
    {
        return view('profile');
    }

    // Update name/email + optional password
    public function update(Request $request)
    {
        $user = $request->user();

        // Validate name & email
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            // Optional password update fields
            'current_password' => ['nullable'],
            'new_password' => ['nullable', 'min:8'],
        ]);

        // Update name + email
        $user->name = $validated['name'];
        $user->email = $validated['email'];

        /**
         * Optional password update rule:
         * - If user types new_password, require current_password to match.
         */
        if ($request->filled('new_password')) {
            $request->validate([
                'current_password' => ['required'],
            ]);

            if (!Hash::check($request->current_password, $user->password)) {
                return back()
                    ->withErrors(['current_password' => 'Current password is incorrect.'])
                    ->withInput();
            }

            $user->password = $request->new_password; 
            // ✅ your User model casts password => 'hashed', so this will auto-hash
        }

        $user->save();

        return back()->with('success', 'Profile updated successfully!');
    }
}
