<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\LikeService;

class TweetLikeController extends Controller
{
    public function __construct(protected LikeService $likeService) {}

    // Like or Unlike
    public function likeOrUnlikeTweet(Request $request)
    {
        $like = $this->likeService->likeOrUnlikeTweet($request->all());

        if (!$like) {
            return response()->json([
                'message' => 'Failed to like/unlike tweet.',
                'code'    => 500
            ], 500);
        }

        return response()->json([
            'message'       => 'Tweet liked/unliked successfully!',
            'code'          => 200,
            'affected_rows' => $like
        ], 200);
    }
}
