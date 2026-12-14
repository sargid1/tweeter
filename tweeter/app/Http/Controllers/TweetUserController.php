<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\UpdatePasswordUserRequest;
use App\Http\Requests\LoginRequest;
use App\Models\TweetUser;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TweetUserController extends Controller
{
    public function __construct(protected UserService $userService) {}

    public function loginUser(LoginRequest $login_request)
    {
        $user = $this->userService->loginUser($login_request->validated());

        if (! $user) {
            return response()->json([
                'message' => 'Invalid email or password.',
                'code' => 401,
            ], 401);
        }

        $login_request->session()->regenerate();

        return response()->json([
            'message' => 'Login successful!',
            'code' => 200,
            'user' => Auth::user(),
        ], 200);
    }

    public function showProfile(int $user_id): View
    {
        $user = TweetUser::findOrFail($user_id);

        return view('profile', ['user' => $user]);
    }

    public function createUser(CreateUserRequest $request)
    {
        $user = $this->userService->createUser($request->validated());

        if ($user) {
            // Log the newly registered user into the session
            Auth::login($user);

            return response()->json([
                'message' => 'Registration successful!',
                'user' => $user,
                'email_auth' => Auth::user()->email,
                'code' => 200,
            ], 200);
        } else {
            return response()->json([
                'message' => 'Registration failed. Please try again.',
                'code' => 500,
            ], 500);
        }
    }

    public function updateUser(UpdateUserRequest $request)
    {
        $user = $this->userService->updateUser($request->validated(), $request->file('profile'));

        if (!$user) {
            return response()->json([
                'message' => 'Failed to create tweet.',
                'code'    => 500
            ], 500);
        }
        
        return response()->json([
            'message' => 'User updated successfully!',
            'code'    => 200,
            'user'   => $user
        ], 200);
    }

    public function changePasswordUser(UpdatePasswordUserRequest $request)
    {
        $user = $this->userService->updatePasswordUser($request->validated());

        // if (!$user) {
        //     return response()->json([
        //         'message' => 'Failed to create tweet.',
        //         'code'    => 500
        //     ], 500);
        // }
        
        return response()->json([
            'message' => 'User updated successfully!',
            'code'    => 200,
            'user'   => $user
        ], 200);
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
                'redirect' => '/',
            ]);
        }

        return redirect('/');
    }
}
