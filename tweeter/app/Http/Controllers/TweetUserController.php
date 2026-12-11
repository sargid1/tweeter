<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\UserService;
use App\Http\Requests\CreateUserRequest;
use Illuminate\Support\Facades\Auth;

class TweetUserController extends Controller
{
    public function __construct(protected UserService $userService) {}

    public function createUser(CreateUserRequest $request)
    {
        $user = $this->userService->createOrUpdateUser($request->validated());

        // Log the newly registered user into the session
        Auth::login($user);

        if ($user) {
            return response()->json([
                'message' => 'Registration successful!',
                'user'    => $user,
                'email_auth' => Auth::user()->email,
                'code'    => 200
            ], 200);
        } else {
            return response()->json([
                'message' => 'Registration failed. Please try again.',
                'code'    => 500
            ], 500);
        }
    }

    public function showProfile(string $username)
    {
        $profileData = $this->userService->getProfile($username);

        return response()->json($profileData);
    }
    public function logoutUser(Request $request)
    {
        // 1. Log the user out of the application
        Auth::logout();

        // 2. Destroy all session data so old session IDs cannot be reused
        $request->session()->invalidate();

        // 3. Regenerate the CSRF token for security on future form/AJAX requests
        $request->session()->regenerateToken();

        // 4. Return JSON if using jQuery AJAX, otherwise redirect to login/home
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Logged out successfully.',
                'redirect' => '/login',
            ]);
        }

        return redirect('/login');
    }
}
