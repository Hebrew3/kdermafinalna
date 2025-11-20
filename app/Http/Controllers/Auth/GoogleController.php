<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    /**
     * Redirect to Google OAuth provider.
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle Google OAuth callback.
     */
    public function handleGoogleCallback()
    {
        try {
            // Check if we have the required configuration
            if (!config('services.google.client_id') || !config('services.google.client_secret')) {
                \Log::error('Google OAuth configuration missing');
                return redirect()->route('login')->with('error', 'Google authentication is not properly configured.');
            }

            $googleUser = Socialite::driver('google')->user();
            
            \Log::info('Google user data received', [
                'id' => $googleUser->id,
                'email' => $googleUser->email,
                'name' => $googleUser->name
            ]);
            
            // Check if user already exists with this Google ID
            $user = User::where('google_id', $googleUser->id)->first();
            
            if ($user) {
                // User exists with Google ID, log them in
                Auth::login($user);
                \Log::info('Existing Google user logged in', ['user_id' => $user->id]);
                return $this->redirectBasedOnRole($user);
            }
            
            // Check if user exists with this email
            $existingUser = User::where('email', $googleUser->email)->first();
            
            if ($existingUser) {
                // User exists with email, link Google account
                $existingUser->update([
                    'google_id' => $googleUser->id,
                    'avatar' => $googleUser->avatar,
                    // Don't overwrite existing profile_picture unless they don't have one
                    'profile_picture' => $existingUser->profile_picture ?: null,
                ]);
                
                Auth::login($existingUser);
                \Log::info('Existing user linked with Google', ['user_id' => $existingUser->id]);
                return $this->redirectBasedOnRole($existingUser);
            }
            
            // Create new user
            $newUser = User::create([
                'first_name' => $googleUser->name ? explode(' ', $googleUser->name)[0] : 'User',
                'last_name' => $googleUser->name && count(explode(' ', $googleUser->name)) > 1 
                    ? implode(' ', array_slice(explode(' ', $googleUser->name), 1)) 
                    : '',
                'email' => $googleUser->email,
                'google_id' => $googleUser->id,
                'avatar' => $googleUser->avatar,
                'password' => Hash::make(Str::random(24)), // Random password since they'll use Google
                'role' => 'client', // Default role for Google sign-ups
                'gender' => null, // Will be filled later by user
                'mobile_number' => null, // Will be filled later by user
                'address' => null, // Will be filled later by user
                'birth_date' => null, // Will be filled later by user
                'email_verified_at' => now(), // Google emails are pre-verified
            ]);
            
            Auth::login($newUser);
            \Log::info('New Google user created and logged in', ['user_id' => $newUser->id]);
            return $this->redirectBasedOnRole($newUser);
            
        } catch (\Laravel\Socialite\Two\InvalidStateException $e) {
            \Log::error('Google OAuth Invalid State Exception', ['error' => $e->getMessage()]);
            return redirect()->route('login')->with('error', 'Authentication session expired. Please try again.');
        } catch (\Exception $e) {
            \Log::error('Google OAuth Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('login')->with('error', 'Google authentication failed: ' . $e->getMessage());
        }
    }

    /**
     * Redirect user based on their role after successful authentication.
     */
    private function redirectBasedOnRole($user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('success', 'Welcome back, ' . $user->first_name . '!');
        } elseif ($user->isStaffMember()) {
            return redirect()->route('staff.dashboard')->with('success', 'Welcome back, ' . $user->first_name . '!');
        } else {
            // Client role - redirect to landing page
            return redirect()->route('index.landing')->with('success', 'Welcome, ' . $user->first_name . '!');
        }
    }
}
