<?php

namespace App\Services;

use App\Models\TweetUser;
use App\Models\TweetPost;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Throwable;

class UserService extends BaseService
{
    
    protected int $user_id;
    protected string $email;
    protected string $password;
    protected string $firstname;
    protected string $lastname;
    protected string $profile;
    protected string $openid;
    protected string $user_type;
    protected string $md5_sum;

    

    // Fields that prone to updates
    private array $md5_fields = [
        'password',
        'firstname',
        'lastname',
        'profile'
    ];

    public function loginUser(array $credentials): bool
    {
        return Auth::attempt($credentials);
    }
    
    public function createOrUpdateUser(array $userData): TweetUser
    {
        try {
            return DB::transaction(function () use ($userData) {
                $this->md5_sum = $this->buildMd5sum($userData, $this->md5_fields);
                $user_id = TweetUser::updateOrCreate(
                    [
                        'email' => strtolower($userData['email']),
                        'user_id' => $userData['user_id'] ?? null,
                        'md5_sum' => $this->md5_sum,
                    ],
                    [
                        'email' => strtolower($userData['email']),
                        'password' => Hash::make($userData['password']),
                        'firstname' => $userData['firstname'] ?? null,
                        'lastname'  => $userData['lastname'] ?? null,
                        'profile'      => $userData['bio'] ?? null,
                        'openid'      => $userData['openid'] ?? null,
                        'user_type'   => $userData['user_type'] ?? 1,
                        'md5_sum'     => $this->md5_sum,
                    ]
                )->user_id;

                return TweetUser::find($user_id);
            });
        } catch (Throwable $e) {
            // Handle the exception (e.g., log the error, throw a custom exception, etc.)
            throw $e;
        }
    }
    
    public function getUserProfile()
    {
        return TweetUser::find($this->user_id);
    }
    
}
