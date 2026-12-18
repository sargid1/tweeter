<?php

namespace App\Services;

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
        'status'
    ];

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    // Get all tweets if user_id is passed on Request data do get user tweets instead
    public function getAllTweets(array $tweetSettings): Collection
    {
        $authId = Auth::id();

        return TweetPost::with('user:user_id,email,firstname,lastname,profile')
            ->withCount(['likes as likes' => function ($query) {
                $query->where('status', 1);
            },
            'comments as total_comments' => function ($query) {
                $query->where('status', 1);
            },])
            ->withExists(['likes as is_liked' => function ($query) use ($authId) {
                $query->where('user_id', $authId)
                    ->where('status', 1);
            }])
            ->where('status', 1)
            ->when(!empty($tweetSettings['user_id']), function ($query) use ($tweetSettings) {
                $query->where('user_id', $tweetSettings['user_id']);
            })
            ->orderBy('created_at', 'desc')
            ->offset($tweetSettings['offset'])
            ->limit($tweetSettings['limit'])
            ->get()
            ->map(function ($tweet) use ($authId) {
                $tweet->can_delete = ($tweet->user_id === $authId);
                return $tweet;
            });
    }
    
    public function getPostDetailsComments(int $post_id): TweetPost
    {
        $authUserId = Auth::id();
        return TweetPost::with([
            'user', // Post author (userInfo)
            'comments' => function ($query) {
                $query->where('status', 1)
                    ->orderBy('created_at', 'desc');
            },
            'comments.user', // Each comment's author
            ])
            ->withCount([
                'likes as likes_count' => fn ($q) => $q->where('status', 1),
                'comments as total_comments' => fn ($q) => $q->where('status', 1),
            ])
            ->withExists([
                'likes as is_liked' => fn ($q) => $q->where('user_id', $authUserId)
                    ->where('status', 1),
            ])
            ->where('status', 1)
            ->findOrFail($post_id);
    }

    public function createOrUpdateTweet(array $tweetData, ?UploadedFile $image = null): TweetPost
    {
        try {
            return DB::transaction(function () use ($tweetData, $image) {
                $imagePath = null;
                $isImageRemoved = isset($tweetData['remove_image']) ? (int) $tweetData['remove_image'] : null;
                $post_id = isset($tweetData['post_id']) ? (int) $tweetData['post_id'] : null;

                $this->md5_sum = $this->buildMd5sum($tweetData, $this->md5_fields);
                $this->user_id = Auth::id();

                $createorUpdateData = [
                        'user_id'   => $this->user_id,
                        'post_text' => $tweetData['post_text'] ?? null,
                        'status'    => $tweetData['status'] ?? 1,
                        'md5_sum'   => $this->md5_sum
                ];
                
                // If theres image from form input then save
                if ($image) {
                    // Saves to storage/app/public/tweets/filename.jpg
                    // Returns "tweets/filename.jpg"
                    $imagePath = $image->store('tweets', 'public');
                    $createorUpdateData['post_image'] = $imagePath;

                // If removed image during update then set it to null if not dont update post_image
                } else if (!empty($isImageRemoved) && $isImageRemoved === 1) {
                    $createorUpdateData['post_image'] = $imagePath;
                }

                $post_id = TweetPost::updateOrCreate(
                    [
                        'post_id' => $post_id,
                        
                    ], $createorUpdateData
                )->post_id;

                $tweet = TweetPost::find($post_id);
                $tweet['posted'] = 'Just now';
                $tweet['user'] = $this->getAuthDetails();
                $tweet['post_id'] = $post_id;
                $tweet['can_delete'] = true;

                return $tweet;
            });
        } catch (Throwable $e) {
            // Log the error or handle it as needed
            throw new \Exception('Failed to create tweet: ' . $e->getMessage());
        }
    }

    public function hideOrDeleteTweet(array $request): int 
    {
        $this->md5_sum = $this->buildMd5sum($request, $this->md5_fields);
        $updatedRows = TweetPost::where('post_id', $request['post_id'])
            ->update([
                'status'    => $request['status'] ?? 1,
                'md5_sum'   => $this->md5_sum
            ]);
        return $updatedRows;
    }
}
