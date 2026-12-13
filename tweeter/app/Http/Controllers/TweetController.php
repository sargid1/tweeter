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

    public function getAllTweets(Request $request)
    {   
        $tweets = $this->tweetService->getAllTweets($request->all());

        return response()->json([
            'message' => 'Tweets retrieved successfully!',
            'code'    => 200,
            'tweets'  => $tweets
        ], 200);
    }
    
    // Pag isahin getAllTweets and getUserTweets tomorrow
    public function getUserTweets(Request $request)
    {   
        $tweets = $this->tweetService->getUserTweets($request->all());

        return response()->json([
            'message' => 'Tweets retrieved successfully!',
            'code'    => 200,
            'tweets'  => $tweets
        ], 200);
    }

    public function createOrUpdateTweet(CreateTweetRequest $request)
    {
        $tweet = $this->tweetService->createOrUpdateTweet($request->validated(), $request->file('post_image'));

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

    public function hideOrDeleteTweet(Request $request)
    {
        $tweet = $this->tweetService->hideOrDeleteTweet($request->all());

        if (!$tweet) {
            return response()->json([
                'message' => 'Failed to hide/delete tweet.',
                'code'    => 500
            ], 500);
        }

        return response()->json([
            'message'       => 'Tweet hided/deleted successfully!',
            'code'          => 200,
            'affected_rows' => $tweet
        ], 200);
    }
}
