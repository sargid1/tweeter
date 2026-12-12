<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TweetService;
use App\Http\Requests\CreateTweetRequest;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;

class TweetController extends Controller
{
    public function __construct(protected TweetService $tweetService) {}

    public function getAllTweets()
    {
        $tweets = $this->tweetService->getAllTweets();

        return response()->json([
            'message' => 'Tweets retrieved successfully!',
            'code'    => 200,
            'tweets'  => $tweets
        ], 200);
    }

    public function createTweet(CreateTweetRequest $request)
    {
        $tweet = $this->tweetService->createTweet($request->validated(), $request->file('post_image'));

        if (!$tweet) {
            return response()->json([
                'message' => 'Failed to create tweet.',
                'code'    => 500
            ], 500);
        }

        return response()->json([
            'message' => 'Tweet created successfully!',
            'code'    => 200,
            'tweet'   => $tweet
        ], 200);
    }
}
