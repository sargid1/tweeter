<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Casts\Attribute;

class TweetUser extends Authenticatable
{
    use HasFactory, Notifiable;

    // 1. Custom table name
    protected $table = 'tweetusers';

    // 2. Custom primary key
    protected $primaryKey = 'user_id';

    // 3. Auto-incrementing integer key settings (default is true & 'int')
    public $incrementing = true;

    protected $keyType = 'int';

    // 4. Mass assignable columns
    protected $fillable = [
        'email',
        'password',
        'firstname',
        'lastname',
        'profile',
        'profile_picture',
        'google_id',
        'facebook_id',
        'openid',
        'user_type',
        'md5_sum',
    ];

    protected $appends = [
        'profile_url'
    ];

    // 5. Hide sensitive fields from JSON responses
    protected $hidden = [
        'password',
    ];

    // 6. Attribute casting
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'password'   => 'hashed',
        ];
    }
    // 7. Relationships (explicitly passing foreign key 'user_id' and local key 'user_id')
    public function posts(): HasMany
    {
        return $this->hasMany(TweetPost::class, 'user_id', 'user_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(TweetPostComment::class, 'user_id', 'user_id');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(TweetPostLike::class, 'user_id', 'user_id');
    }

    protected function profileUrl(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->profile) {
                return asset('images/defaultuser.jpg'); // Optional fallback
            }

            return Storage::url($this->profile);
        });
    }
}
