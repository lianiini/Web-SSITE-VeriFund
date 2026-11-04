<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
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

            // 1. Fetch the profile photo from Microsoft Graph API
            $avatarPath = null;
            try {
                $response = Http::withToken($msUser->token)
                    ->get('https://graph.microsoft.com/v1.0/me/photo/$value');

                if ($response->successful()) {
                    $filename = 'avatars/microsoft_' . $msUser->id . '.jpg';
                    Storage::disk('public')->put($filename, $response->body());
                    $avatarPath = $filename; 
                }
            } catch (\Exception $e) {
                // Fallback to Socialite's built-in avatar URL if Graph API photo fails
                $avatarPath = $msUser->getAvatar();
            }

            // 2. Find existing user by microsoft_id or email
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
                    'avatar' => $avatarPath,
                ]);
            } else {
                // If user exists (e.g., matched by email), ensure their microsoft_id and avatar are synced up
                $updateData = [];
                if (empty($user->microsoft_id)) {
                    $updateData['microsoft_id'] = $msUser->id;
                }
                if ($avatarPath) {
                    $updateData['avatar'] = $avatarPath;
                }
                
                if (!empty($updateData)) {
                    $user->update($updateData);
                }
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