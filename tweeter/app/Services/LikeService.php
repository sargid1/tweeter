<?php

namespace App\Services;

use App\Models\TweetPostLike;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Throwable;

class LikeService extends BaseService
{

    protected int $post_id;
    protected int $user_id;
    protected int $status;
    protected string $md5_sum;

    // Fields that prone to updates
    private array $md5_fields = [
        'post_id',
        'status'
    ];

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function likeOrUnlikeTweet(array $request): int 
    {
        $this->md5_sum = $this->buildMd5sum($request, $this->md5_fields);
        $this->user_id = Auth::id();

        $createorUpdateData = [
                'user_id' => $this->user_id,
                'post_id' => $request['post_id'],
                'status' => $request['status'],
                'md5_sum' => $this->md5_sum
        ];

        $like_id = TweetPostLike::updateOrCreate(
            [
                'post_id' => $request['post_id'],
                'user_id' => $this->user_id,
            ], $createorUpdateData
        )->like_id;

        return $like_id;
    }
}
