<?php

namespace App\Services;

use App\Models\TweetUser;
use Illuminate\Support\Facades\DB;
use illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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
        'firstname',
        'lastname',
    ];

    public function loginUser(array $credentials): bool
    {
        return Auth::attempt($credentials);
    }

    public function updateUser(array $userData, ?UploadedFile $image = null): TweetUser
    {
        try {
            return DB::transaction(function () use ($userData, $image) {
                
                $imagePath = null;
                $isImageRemoved = 0;
                if (!empty($userData['remove-profile-picture'])) {
                    $isImageRemoved = (int) $userData['remove-profile-picture'];
                }

                $this->md5_sum = $this->buildMd5sum($userData, $this->md5_fields);
                $this->user_id = Auth::id();

                $createorUpdateData = [
                        'firstname' => $userData['firstname'] ?? null,
                        'lastname' => $userData['lastname'] ?? null,
                        'md5_sum' => $this->md5_sum
                ];
                
                // If theres image from form input then save
                if ($image) {
                    // Saves to storage/app/public/users/filename.jpg
                    // Returns "users/filename.jpg"
                    $imagePath = $image->store('users', 'public');
                    $createorUpdateData['profile'] = $imagePath;

                // If removed image during update then set it to null if not dont update post_image
                } else if (!empty($isImageRemoved) && $isImageRemoved === 1) {
                    $createorUpdateData['profile'] = $imagePath;
                }

                $user_id = TweetUser::updateOrCreate(
                    [
                        'user_id' => $this->user_id,
                        
                    ], $createorUpdateData
                )->user_id;
                return TweetUser::find($user_id);
            });
        } catch (Throwable $e) {
            // Handle the exception (e.g., log the error, throw a custom exception, etc.)
            throw $e;
        }
    }
    
    public function updatePasswordUser(array $userData): TweetUser
    {
        try {
            return DB::transaction(function () use ($userData) {
                $this->user_id = Auth::id();

                $newPasswordData = [
                    'password' => $userData['new_password']
                ];

                $user_id = TweetUser::updateOrCreate(
                    [
                        'user_id' => $this->user_id,
                        
                    ], $newPasswordData
                )->user_id;
                return TweetUser::find($user_id);
            });
        } catch (Throwable $e) {
            // Handle the exception (e.g., log the error, throw a custom exception, etc.)
            throw $e;
        }
    }
    
    public function createUser(array $userData): TweetUser
    {
        try {
            return DB::transaction(function () use ($userData) {
                
                $this->md5_sum = $this->buildMd5sum($userData, $this->md5_fields);

                $user_id = TweetUser::create(
                    [
                        'email'     => strtolower($userData['email']),
                        'password'  => $userData['password'] ? Hash::make($userData['password']) : null,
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
    
    public function findOrCreateFromSocialites(array $userData, $provider = 'google')
    {
        $email = strtolower($userData['email']);
        $user  = TweetUser::where('email', $email)->first();

        
        $userData['user_type'] = 3;
        if ($provider === 'google') {
            $userData['user_type'] = 2;
            $userData['openid'] = $userData['id'];
            $userData['firstname'] = $userData['given_name'] ?? null;
            $userData['lastname'] =  $userData['family_name'] ?? null;
        }
        $this->md5_sum = $this->buildMd5sum($userData, $this->md5_fields);

        // 1. Existing user: ONLY link openid if empty. Never touch firstname, lastname, password, or profile.
        if ($user) {
            if (empty($user->openid)) {
                if ($provider === 'google') {
                    $user->update([
                        'openid' => $userData['id'],
                    ]);
                }
            }

            return $user;
        } else {
            try {
                return DB::transaction(function () use ($userData) {
                    $this->md5_sum = $this->buildMd5sum($userData, $this->md5_fields);
                    $profile = $this->downloadSocialAvatar($userData['picture']);
                    $user_id = TweetUser::create(
                        [
                            'email'     => strtolower($userData['email']),
                            'password'  => Str::random(32),
                            'firstname' => $userData['firstname'] ?? null,
                            'lastname'  => $userData['lastname'] ?? null,
                            'profile'   => $profile ?? null,
                            'openid'    => $userData['openid'] ?? null,
                            'user_type' => $userData['user_type'],
                            'md5_sum'   => $this->md5_sum,
                        ]
                    )->user_id;
                    return TweetUser::find($user_id);
                });
            } catch (Throwable $e) {
                // Handle the exception (e.g., log the error, throw a custom exception, etc.)
                throw $e;
            }
        }
        
    }
    
    public function getUserProfile()
    {
        return TweetUser::find($this->user_id);
    }

    protected function downloadSocialAvatar(?string $avatarUrl): ?string
    {
        if (! $avatarUrl) {
            return null;
        }

        try {
            $response = Http::timeout(5)->get($avatarUrl);

            if ($response->successful()) {
                $filename = 'users/' . Str::uuid() . '.jpg';
                Storage::disk('public')->put($filename, $response->body());

                return $filename; // Save this path in your DB (e.g., "avatars/uuid.jpg")
            }
            return null;
        } catch (\Throwable $e) {
            // Silently fall back to null/default avatar if Google blocks or times out
        }
        return null;
    }
    
}
