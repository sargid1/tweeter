<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CommentService;
use App\Http\Requests\CreateCommentRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\TweetPostComment;

class TweetCommentController extends Controller
{
    public function __construct(protected CommentService $commentService) {}

    // public function getPostDetailsComments(int $post_id): View
    // {
    //     $comment = $this->commentService->getPostComments($post_id);
    //     return view('post_details', ['comment' => $comment]);
    // }

    // Like or Unlike
    public function createOrUpdateComment(CreateCommentRequest $request)
    {
        // $validated = $request->validated();
        // if (!empty($validated['comment_id'])) {
        //     $isOwner = TweetPostComment::where('comment_id', $validated['comment_id'])
        //         ->where('user_id', Auth::id())
        //         ->where('status', 1)
        //         ->exists();
        //     abort_unless($isOwner, 404);
        // }

        $comment = $this->commentService->createOrUpdateComment($request->validated());

        if (!$comment) {
            return response()->json([
                'message' => 'Failed to create comment.',
                'code'    => 500
            ], 500);
        }

        return response()->json([
            'message' => 'Comment created successfully!',
            'code'    => 200,
            'comment' => $comment
        ], 200);
    }

    public function deleteComment(Request $request)
    {
        $deleted = $this->commentService->deleteComment((int) $request['comment_id']);

        if (!$deleted) {
            return response()->json([
                'message' => 'Comment not found.',
                'code' => 404,
            ], 404);
        }

        return response()->json([
            'message' => 'Comment deleted successfully.',
            'code' => 200,
        ]);
    }
}
