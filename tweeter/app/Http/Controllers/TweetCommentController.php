<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CommentService;
use App\Http\Requests\CreateCommentRequest;
use Illuminate\View\View;

class TweetCommentController extends Controller
{
    public function __construct(protected CommentService $commentService) {}

    // public function getPostDetailsComments(int $post_id): View
    // {
    //     $comment = $this->commentService->getPostComments($post_id);
    //     return view('post_details', ['comment' => $comment]);
    // }

    // Like or Unlike
    public function createComment(CreateCommentRequest $request)
    {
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
}
