<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;

class SocialLoginController extends Controller {
    public function googleRedirect() {
        return Socialite::driver('google')->redirect();
    }

    public function googleCallback() {
        $user = Socialite::driver('google')->user();
        // dd($user);

        $findUser = User::where('google_id', $user->id)->first();

        if ($findUser) {
            auth()->login($findUser);
        } else {
            $newUser = User::create([
                'first_name' => $user->name,
                'email'      => $user->email,
                'google_id'  => $user->id,
            ]);

            auth()->login($newUser);
        }
        return redirect()->route('profile.show');
    }

    public function facebookRedirect() {
        return Socialite::driver('facebook')->redirect();
    }

    public function facebookCallback() {
        $user = Socialite::driver('facebook')->user();
        // dd($user);

        $findUser = User::where('facebook_id', $user->id)->first();

        if ($findUser) {
            auth()->login($findUser);
        } else {
            $newUser = User::create([
                'first_name'  => $user->name,
                'email'       => $user->email,
                'facebook_id' => $user->id,
            ]);

            auth()->login($newUser);
        }
        return redirect()->route('profile.show');
    }
}
