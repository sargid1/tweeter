<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class TweetPost extends Model
{
    use HasFactory, Notifiable;

    // 1. Custom table name
    protected $table = 'tweetpost';

    // 2. Custom primary key
    protected $primaryKey = 'post_id';

    // 3. Auto-incrementing integer key settings (default is true & 'int')
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'user_id',
        'post_text',
        'post_image',
        'status',
        'md5_sum',
    ];

    // 6. Attribute casting
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
    

    public function comments(): HasMany
    {
        return $this->hasMany(TweetPostComment::class, 'post_id', 'post_id');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(TweetPostLike::class, 'post_id', 'post_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(TweetUser::class, 'user_id', 'user_id');
    }
}
