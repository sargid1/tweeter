<?php

namespace App\Services;

use App\Models\TweetPostComment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Throwable;

class CommentService extends BaseService
{

    protected ?int $comment_id = null;
    protected ?int $post_id = null;
    protected ?int $user_id = null;
    protected int $status;
    protected string $md5_sum;

    // Fields that prone to updates
    private array $md5_fields = [
        'user_id',
        'post_id',
        'comment_text',
        'status'
    ];

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    
    // public function getPostComments(int $post_id): Collection
    // {
    //     $authUserId = Auth::id();
    //     return TweetPost::with([
    //         'user', // Post author (userInfo)
    //         'comments' => function ($query) {
    //             $query->where('status', 1)
    //                   ->orderBy('created_at', 'desc');
    //         },
    //         'comments.user', // Each comment's author
    //     ])
    //     ->withCount('likes')
    //     ->when($authUserId, function ($query) use ($authUserId) {
    //         $query->withExists([
    //             'likes as is_liked' => fn ($q) => $q->where('user_id', $authUserId),
    //         ]);
    //     })
    //     ->where('status', 1)
    //     ->findOrFail($post_id);
    // }

    public function createOrUpdateComment(array $request): TweetPostComment
    {
        try {
            return DB::transaction(function () use ($request) {
                $request['post_id'] = isset($request['post_id']) ? (int) $request['post_id'] : null;
                $request['user_id'] = Auth::id();
                $request['status'] = 1;
                $this->comment_id = isset($request['comment_id']) ? (int) $request['comment_id'] : null;

                $this->md5_sum = $this->buildMd5sum($request, $this->md5_fields);

                $createorUpdateData = [
                        'user_id' => $request['user_id'],
                        'post_id' => $request['post_id'],
                        'comment_text' => $request['comment_text'] ?? null,
                        'status' => $request['status'] ?? 1,
                        'md5_sum' => $this->md5_sum
                ];

                $comment_id = TweetPostComment::updateOrCreate(
                    [
                        'comment_id' => $this->comment_id,
                        
                    ], $createorUpdateData
                )->comment_id;

                $comment_id = TweetPostComment::find($comment_id);
                $comment_id['posted'] = 'Just now';
                $comment_id['user'] = $this->getAuthDetails();
                $comment_id['post_id'] = $request['post_id'];
                $comment_id['can_delete'] = true;

                return $comment_id;
            });
        } catch (Throwable $e) {
            // Log the error or handle it as needed
            throw new \Exception('Failed to create comment: ' . $e->getMessage());
        }
    }

    public function deleteComment(int $commentId): bool
    {
        return TweetPostComment::where('comment_id', $commentId)
            ->where('user_id', Auth::id())
            ->where('status', 1)
            ->update(['status' => 0]) > 0;
    }
}
