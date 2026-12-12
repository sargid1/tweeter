<?php

namespace App\Services;

use App\Models\TweetUser;
use App\Models\TweetPost;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use illuminate\Http\UploadedFile;
use Illuminate\Database\Eloquent\Collection;
use Throwable;

class TweetService extends BaseService
{

    protected int $post_id;
    protected int $user_id;
    protected string $post_text;
    protected string $post_image;
    protected int $status;
    protected string $md5_sum;

    // Fields that prone to updates
    private array $md5_fields = [
        'post_text',
        'post_image',
        'status'
    ];
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function getAllTweets(int $limit = 5, int $offset = 0): Collection
    {
        return TweetPost::orderBy('created_at', 'desc')
            ->offset($offset)
            ->limit($limit)
            ->get();
    }

    public function getUserTweets(int $user_id, int $limit = 5, int $offset = 0): Collection
    {
        return TweetPost::where('user_id', $user_id)
            ->orderBy('created_at', 'desc')
            ->offset($offset)
            ->limit($limit)
            ->get();
    }

    public function createTweet(array $tweetData, ?UploadedFile $image = null): TweetPost
    {
        try {
            return DB::transaction(function () use ($tweetData, $image) {
                $imagePath = null;
                if ($image) {
                    // Saves to storage/app/public/tweets/filename.jpg
                    // Returns "tweets/filename.jpg"
                    $imagePath = $image->store('tweets', 'public');
                }

                $tweetData['post_image'] = $imagePath ?? null;

                $this->md5_sum = $this->buildMd5sum($tweetData, $this->md5_fields);
                $this->user_id = Auth::id();


                $post_id = TweetPost::updateOrCreate(
                    [
                        'post_id' => $tweetData['post_id'] ?? null,
                        'user_id' => $this->user_id,
                        'md5_sum' => $this->md5_sum,
                        
                    ],
                    [
                        'user_id' => $this->user_id,
                        'post_text' => $tweetData['post_text'] ?? null,
                        'post_image' => $tweetData['post_image'] ?? null,
                        'status' => $tweetData['status'] ?? 1,
                        'md5_sum' => $this->md5_sum
                    ]
                )->post_id;
                
                return TweetPost::find($post_id);
            });
        } catch (Throwable $e) {
            // Log the error or handle it as needed
            throw new \Exception('Failed to create tweet: ' . $e->getMessage());
        }
    }
}
