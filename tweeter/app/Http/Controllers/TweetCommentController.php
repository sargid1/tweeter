<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CommentService;
use App\Http\Requests\CreateCommentRequest;

class TweetCommentController extends Controller
{
    public function __construct(protected CommentService $commentService) {}

    // Like or Unlike
    public function createOrUpdateComment(CreateCommentRequest $request)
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

    public function deleteComment(Request $request)
    {
        $deleted = $this->commentService->deleteComment((int) $request['comment_id']);

        if (!$deleted) {
            return response()->json([
                'message' => 'Comment not found.',
                'code'    => 404,
            ], 404);
        }

        return response()->json([
            'message' => 'Comment deleted successfully.',
            'code'    => 200,
        ]);
    }
}
