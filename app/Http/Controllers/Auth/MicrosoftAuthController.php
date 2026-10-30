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
            $msUser = Socialite::driver('azure')->user();
            $user = User::where('microsoft_id', $msUser->id)
                        ->orWhere('email', $msUser->getEmail())
                        ->first();

            if (!$user) {
                // If they don't exist, automatically register them as a PENDING officer
                $user = User::create([
                    'name' => $msUser->getName(),
                    'email' => $msUser->getEmail(),
                    'microsoft_id' => $msUser->id,
                    'role' => 'officer',
                    'status' => 'pending', // Hits your approval queue automatically!
                ]);
            }

            if ($user->status === 'pending') {
                return redirect('/')->with('error', 'Your account is currently awaiting admin approval.');
            }

            if ($user->status === 'rejected') {
                return redirect('/')->with('error', 'Your account access has been rejected.');
            }

            Auth::login($user);
            return redirect('/dashboard');

        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Microsoft Login Error: ' . $e->getMessage());
        }
    }
}