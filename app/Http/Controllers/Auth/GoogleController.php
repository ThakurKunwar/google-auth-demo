<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\OauthProvider;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser =  Socialite::driver('google')->user();
        } catch (Throwable $e) {
            return redirect()->route('login')
                ->withErrors(['google' => 'Unable to authenticate with google. Please try again']);
        }

        $link = OauthProvider::where('provider', 'google')
            ->where('provider_user_id', $googleUser->getId())
            ->first();

        if ($link) {
            $user = $link->user;

            //keep email in sync in case it changed on googles side
            if ($user->email !== $googleUser->getEmail()) {
                $user->update(['email' => $googleUser->getEmail()]);
            }

            //keep avatar in sync too
            if ($link->avatar !== $googleUser->getAvatar()) {
                $user->update(['avatar' => $googleUser->getAvatar()]);
            }
        } else {
            //no link yet check if a user alreqdy exist by email
            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                //brand new user -no password at all
                $user =  User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'password' => null,
                    'email_verified_at' => now(),
                ]);
            }

            //either way (existing or  not just created user),create the link
            OauthProvider::create([
                'user_id' => $user->id,
                'provider' => 'google',
                'provider_user_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
            ]);
        }

        Auth::login($user, remember: true);

        return redirect()->intended('/dashboard');
    }

    /**
     * // 1. Try to find by google_id first — this is the permanent, unique identifier
$user = User::where('google_id', $googleUser->getId())->first();

if ($user) {
    // Found by google_id — this is a returning Google-login user.
    // Their email might have changed since last login — sync it.
    if ($user->email !== $googleUser->getEmail()) {
        $user->update(['email' => $googleUser->getEmail()]);
    }
} else {
    // Not found by google_id — check if they exist by email instead
    // (e.g. they originally signed up with email/password, this is their first Google login)
    $user = User::where('email', $googleUser->getEmail())->first();

    if ($user) {
        // Found by email, but google_id wasn't set — link this Google account to it
        $user->update(['google_id' => $googleUser->getId()]);
    } else {
        // No match by either — brand new user
        $user = User::create([
            'name' => $googleUser->getName(),
            'email' => $googleUser->getEmail(),
            'google_id' => $googleUser->getId(),
            'avatar' => $googleUser->getAvatar(),
            'password' => bcrypt(Str::random(24)),
            'email_verified_at' => now(),
        ]);
    }
}

Auth::login($user, remember: false);
     */
}
