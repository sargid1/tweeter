<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\TweetPost;

class TweetPostComment extends Model
{
    // 1. Custom table name
    protected $table = 'tweetpost_comments';

    // 2. Custom primary key
    protected $primaryKey = 'comment_id';

    // 3. Auto-incrementing integer key settings (default is true & 'int')
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'post_id',
        'user_id',
        'comment_text',
        'comment_img',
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(TweetUser::class, 'user_id', 'user_id');
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(TweetPost::class, 'post_id', 'post_id');
    }
}