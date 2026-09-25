<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Exception;

class GoogleAuthController extends Controller
{
    // Define the approved email address(es) allowed to access the system
    protected array $allowedEmails = [
        'mccssite@gmail.com',
        // Add additional allowed emails if needed
    ];

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // 1. Check if the logged-in email is in the allowed list
            if (!in_array($googleUser->getEmail(), $this->allowedEmails)) {
                return redirect()->route('login')->with('error', 'Unauthorized email account. Access denied.');
            }

            // 2. Find or create the local user instance
            $user = User::firstOrCreate(
                ['email' => $googleUser->getEmail()],
                [
                    'name' => $googleUser->getName(),
                    'password' => bcrypt(str()->random(24)), // Dummy password for OAuth users
                ]
            );

            // 3. Log the user into Laravel
            Auth::login($user);

            return redirect()->intended('/dashboard')->with('success', 'Welcome back!');

        } catch (Exception $e) {
            return redirect()->route('login')->with('error', 'Google authentication failed: ' . $e->getMessage());
        }
    }
}