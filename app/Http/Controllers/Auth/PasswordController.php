<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    public function updatePassword(Request $request)
    {
        $rules = [
            'password' => ['required', 'confirmed', Password::defaults()],
        ];

        // Only require current_password if the user already has a real one
        if (! is_null($request->user()->password)) {
            $rules['current_password'] = ['required', 'current_password'];
        }

        $request->validate($rules);

        $request->user()->update([
            'password' => Hash::make($request->password),
            'has_password' => true, // mark as having a real password now
        ]);

        return back()->with('status', 'password-updated');
    }
}
