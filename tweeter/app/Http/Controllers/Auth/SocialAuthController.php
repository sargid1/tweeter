<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\TweetUser; // Your custom user model
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Services\UserService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SocialAuthController extends Controller
{
    public function __construct(protected UserService $userService) {}

    public static function middleware(): array
    {
        return [];
    }

    public function redirect(string $provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    public function callback(string $provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->user();

            $userinfo = $socialUser->user;

            $user = $this->userService->findOrCreateFromSocialites($userinfo, $provider);
            if (!$user) {
                return response()->json([
                    'message' => 'Login failed. Please try again.',
                    'code'    => 500,
                ], 500);
            }
    
            Auth::login($user);

            return response("
                <script>
                    if (window.opener) {
                        window.opener.location.href = '/dashboard';
                        window.close();
                    } else {
                        window.location.href = '/dashboard';
                    }
                </script>
            ");

        } catch (\Exception $e) {
            return redirect('/login')->withErrors(['msg' => ucfirst($provider) . ' login failed.']);
        }
    }
}
