<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class MicrosoftAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('azure')->redirect();
    }

    public function callback()
    {
        try {
            $microsoftUser = Socialite::driver('azure')->user();
            $user = User::firstOrCreate(
                ['email' => $microsoftUser->getEmail()],
                [
                    'name' => $microsoftUser->getName(),
                    'password' => bcrypt(str_random(16)), // Dummy password since they use Microsoft
                    'is_approved' => false, // Default: requires admin approval
                ]
            );

            // Check if the admin has approved this school account
            if (!$user->is_approved) {
                return redirect()->route('login')->with('error', 'Your school account is pending admin approval.');
            }

            // Log the user in
            Auth::login($user);

            return redirect()->intended('/dashboard');

        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return redirect()->route('login')->with('error', '...');
            return redirect()->route('login')->with('error', 'Failed to authenticate with Microsoft. Please try again.');
        }
    }
}